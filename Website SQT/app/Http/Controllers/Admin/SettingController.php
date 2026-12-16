<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $years = \App\Models\Batch::pluck('start_date')
            ->map(fn($date) => \Carbon\Carbon::parse($date)->year)
            ->unique()
            ->sortDesc()
            ->values();

        // List existing backup files
        $backupFiles = collect(File::glob(storage_path('app/backup_certindt_*.zip')))
            ->map(function ($path) {
                return [
                    'name' => basename($path),
                    'size' => round(filesize($path) / 1024 / 1024, 2),
                    'created_at' => date('d M Y H:i', filemtime($path)),
                ];
            })
            ->sortByDesc('created_at')
            ->values();

        return view('admin.settings.index', compact('years', 'backupFiles'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'app_name' => 'required|string|max:50',
            'app_logo' => 'nullable|image|mimes:png,jpg,jpeg,svg,webp|max:2048',
        ]);

        $settingsPath = storage_path('app/settings.json');
        File::ensureDirectoryExists(dirname($settingsPath));
        
        $currentSettings = [];
        if (File::exists($settingsPath)) {
            $currentSettings = json_decode(File::get($settingsPath), true) ?: [];
        }

        $currentSettings['app_name'] = $request->app_name;

        if ($request->hasFile('app_logo')) {
            if (!empty($currentSettings['app_logo'])) {
                Storage::disk('public')->delete($currentSettings['app_logo']);
            }
            $path = $request->file('app_logo')->store('logo', 'public');
            $currentSettings['app_logo'] = $path;
        }

        File::put($settingsPath, json_encode($currentSettings, JSON_PRETTY_PRINT));

        return redirect()->route('admin.settings.index')->with('success', 'Settings updated successfully.');
    }

    public function downloadBackup(Request $request)
    {
        $year = $request->query('year', 'all');
        $sqlContent = $this->generateSqlDump();
        
        $zip = new \ZipArchive();
        $zipName = 'backup_certindt_' . ($year === 'all' ? 'all_years' : $year) . '_' . date('Ymd_His') . '.zip';
        $zipPath = storage_path('app/' . $zipName);
        
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true) {
            // Add database dump
            $zip->addFromString('database.sql', $sqlContent);
            
            // Add uploaded files from storage/app/public/
            $publicPath = storage_path('app/public');
            if (File::exists($publicPath)) {
                $files = new \RecursiveIteratorIterator(
                    new \RecursiveDirectoryIterator($publicPath),
                    \RecursiveIteratorIterator::LEAVES_ONLY
                );
                
                foreach ($files as $name => $file) {
                    if (!$file->isDir()) {
                        $filePath = $file->getRealPath();
                        $relativePath = substr($filePath, strlen($publicPath) + 1);
                        $relativePath = str_replace('\\', '/', $relativePath);
                        
                        // Filter by year if requested
                        if ($year !== 'all') {
                            $mTime = filemtime($filePath);
                            $fileYear = date('Y', $mTime);
                            if ($fileYear != $year) {
                                continue;
                            }
                        }
                        
                        $zip->addFile($filePath, 'public/' . $relativePath);
                    }
                }
            }
            
            $zip->close();
        }
        if (File::exists($zipPath)) {
            return redirect()->route('admin.settings.index')
                ->with('success', 'Backup berhasil dibuat: ' . $zipName . '. Klik link di bawah untuk mendownload.');
        }
        
        return back()->with('error', 'Gagal membuat file backup.');
    }

    public function downloadBackupFile(Request $request, string $filename)
    {
        // Sanitize filename - only allow backup files
        if (!preg_match('/^backup_certindt_[\w\-]+\.zip$/', $filename)) {
            abort(404);
        }
        
        $zipPath = storage_path('app/' . $filename);
        
        if (!File::exists($zipPath)) {
            abort(404, 'File backup tidak ditemukan.');
        }

        return response()->file($zipPath, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => filesize($zipPath),
        ]);
    }

    public function deleteBackupFile(Request $request, string $filename)
    {
        if (!preg_match('/^backup_certindt_[\w\-]+\.zip$/', $filename)) {
            abort(404);
        }
        $zipPath = storage_path('app/' . $filename);
        if (File::exists($zipPath)) {
            File::delete($zipPath);
        }
        return redirect()->route('admin.settings.index')->with('success', 'File backup berhasil dihapus.');
    }

    public function restoreBackup(Request $request)
    {
        $request->validate([
            'backup_file' => 'required|file|max:51200', // 50MB max, let ZipArchive validate the file format
        ]);

        $file = $request->file('backup_file');
        $zip = new \ZipArchive();
        
        if ($zip->open($file->getRealPath()) === true) {
            // 1. Extract and execute SQL
            $sqlIndex = $zip->locateName('database.sql');
            if ($sqlIndex !== false) {
                $sqlContent = $zip->getFromIndex($sqlIndex);
                
                // DEBUG: Simpan file sql untuk diinspeksi
                \Illuminate\Support\Facades\File::put(storage_path('app/last_restore_debug.sql'), $sqlContent);
                
                $driver = config('database.default');
                if ($driver === 'sqlite') {
                    \DB::unprepared("PRAGMA foreign_keys=OFF;");
                }
                
                \DB::beginTransaction();
                try {
                    if ($driver === 'mysql') {
                        \DB::unprepared("SET FOREIGN_KEY_CHECKS=0;");
                    }
                    
                    \DB::unprepared($sqlContent);
                    
                    if ($driver === 'mysql') {
                        \DB::unprepared("SET FOREIGN_KEY_CHECKS=1;");
                    }
                    \DB::commit();
                } catch (\Exception $e) {
                    \DB::rollBack();
                    if ($driver === 'sqlite') {
                        \DB::unprepared("PRAGMA foreign_keys=ON;");
                    }
                    $zip->close();
                    return back()->with('error', 'Gagal memulihkan database: ' . $e->getMessage());
                }
                
                if ($driver === 'sqlite') {
                    \DB::unprepared("PRAGMA foreign_keys=ON;");
                }
            } else {
                $zip->close();
                return back()->with('error', 'File backup tidak valid (database.sql tidak ditemukan).');
            }
            
            // 2. Extract public files
            $publicPath = storage_path('app/public');
            
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $filename = $zip->getNameIndex($i);
                
                if (str_starts_with($filename, 'public/')) {
                    $relativePath = substr($filename, 7); // strip 'public/'
                    if (empty($relativePath)) {
                        continue;
                    }
                    
                    $destPath = $publicPath . '/' . $relativePath;
                    File::ensureDirectoryExists(dirname($destPath));
                    
                    if (!str_ends_with($filename, '/')) {
                        File::put($destPath, $zip->getFromIndex($i));
                    }
                }
            }
            
            $zip->close();
            return redirect()->route('admin.settings.index')->with('success', 'Data berhasil dipulihkan dari backup.');
        }
        
        return back()->with('error', 'Gagal membuka file backup ZIP.');
    }

    private function generateSqlDump()
    {
        $tables = [];
        $dbName = config('database.connections.mysql.database');
        $driver = config('database.default');
        
        if ($driver === 'sqlite') {
            $result = \DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
            foreach ($result as $row) {
                $tables[] = $row->name;
            }
        } else {
            $result = \DB::select('SHOW TABLES');
            $key = "Tables_in_" . $dbName;
            foreach ($result as $row) {
                $tables[] = $row->$key ?? current((array)$row);
            }
        }

        $sql = "-- CertiNDT Database Dump\n";
        $sql .= "-- Generated at " . date('Y-m-d H:i:s') . "\n\n";
        
        if ($driver === 'mysql') {
            $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";
        }

        foreach ($tables as $table) {
            if ($driver === 'sqlite') {
                $createObj = \DB::select("SELECT sql FROM sqlite_master WHERE type='table' AND name=?", [$table]);
                $createSql = $createObj[0]->sql;
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                $sql .= $createSql . ";\n\n";
            } else {
                $createObj = \DB::select("SHOW CREATE TABLE `$table`");
                $createSql = $createObj[0]->{'Create Table'} ?? $createObj[0]->{'create table'} ?? '';
                $sql .= "DROP TABLE IF EXISTS `$table`;\n";
                $sql .= $createSql . ";\n\n";
            }

            $rows = \DB::table($table)->get();
            foreach ($rows as $row) {
                $rowArray = (array)$row;
                $keys = array_keys($rowArray);
                $escapedKeys = array_map(fn($k) => "`$k`", $keys);
                
                $values = [];
                foreach ($rowArray as $value) {
                    if ($value === null) {
                        $values[] = 'NULL';
                    } elseif (is_int($value) || is_float($value)) {
                        $values[] = $value;
                    } else {
                        // Cast to string and escape single quotes
                        $values[] = "'" . str_replace("'", "''", (string)$value) . "'";
                    }
                }
                
                $sql .= "INSERT INTO `$table` (" . implode(', ', $escapedKeys) . ") VALUES (" . implode(', ', $values) . ");\n";
            }
            $sql .= "\n";
        }

        if ($driver === 'mysql') {
            $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
        }

        return $sql;
    }
}
