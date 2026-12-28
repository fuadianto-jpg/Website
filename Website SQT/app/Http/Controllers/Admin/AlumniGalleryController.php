<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Batch;

class AlumniGalleryController extends Controller
{
    private const FILE = 'website-content/alumni-gallery.json';

    public static function entries(): array
    {
        $disk = Storage::disk('local');
        $items = $disk->exists(self::FILE) ? json_decode($disk->get(self::FILE), true) : [];
        return is_array($items) ? array_values($items) : [];
    }

    public function index()
    {
        return view('admin.alumni-gallery', ['entries' => self::entries(), 'batches' => Batch::orderByDesc('start_date')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateEntry($request, true);
        $path = $request->file('photo')->store('website-content/alumni', 'local');
        $items = self::entries();
        array_unshift($items, array_merge(['id' => (string) Str::uuid(), 'photo' => $path], $this->details($data)));
        $this->save($items);
        return back()->with('success', 'Alumni photo added.')->with('active_tab', 'content');
    }

    public function update(Request $request, string $id)
    {
        $items = self::entries();
        $index = collect($items)->search(fn ($item) => ($item['id'] ?? '') === $id);
        abort_if($index === false, 404);
        $data = $this->validateEntry($request, false);
        $old = $items[$index]['photo'];
        $path = $request->hasFile('photo') ? $request->file('photo')->store('website-content/alumni', 'local') : $old;
        $items[$index] = array_merge($items[$index], ['photo' => $path], $this->details($data));
        $this->save($items);
        if ($path !== $old) Storage::disk('local')->delete($old);
        return back()->with('success', 'Alumni photo updated.')->with('active_tab', 'content');
    }

    public function destroy(string $id)
    {
        $items = self::entries();
        $index = collect($items)->search(fn ($item) => ($item['id'] ?? '') === $id);
        abort_if($index === false, 404);
        $path = $items[$index]['photo'];
        array_splice($items, $index, 1);
        $this->save($items);
        Storage::disk('local')->delete($path);
        return back()->with('success', 'Alumni photo removed.')->with('active_tab', 'content');
    }

    private function validateEntry(Request $request, bool $required): array
    {
        return $request->validate(['photo' => [$required ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'], 'batch_id' => 'nullable|integer|exists:batches,id', 'method' => 'required|string|max:100', 'batch' => 'required|string|max:100', 'year' => 'required|integer|min:1900|max:2100', 'period_start' => 'nullable|date|required_with:period_end', 'period_end' => 'nullable|date|required_with:period_start|after_or_equal:period_start']);
    }

    private function details(array $data): array
    {
        return ['batch_id' => $data['batch_id'] ?? null, 'method' => $data['method'], 'batch' => $data['batch'], 'year' => (int) $data['year'], 'period_start' => $data['period_start'] ?? null, 'period_end' => $data['period_end'] ?? null];
    }

    private function save(array $items): void
    {
        if (! Storage::disk('local')->put(self::FILE, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))) {
            abort(500, 'Unable to save the alumni gallery.');
        }
    }
}
