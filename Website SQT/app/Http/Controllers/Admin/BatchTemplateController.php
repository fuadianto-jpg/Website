<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BatchTemplate;
use Illuminate\Http\Request;

class BatchTemplateController extends Controller
{
    public function index()
    {
        return response()->json(BatchTemplate::orderBy('name')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:batch_templates,name',
        ], [
            'name.required' => 'Nama template wajib diisi.',
            'name.unique' => 'Nama template sudah digunakan.',
        ]);

        $template = BatchTemplate::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil ditambahkan.',
            'template' => $template,
        ]);
    }

    public function update(Request $request, BatchTemplate $batchTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:batch_templates,name,' . $batchTemplate->id,
        ], [
            'name.required' => 'Nama template wajib diisi.',
            'name.unique' => 'Nama template sudah digunakan.',
        ]);

        $batchTemplate->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil diperbarui.',
            'template' => $batchTemplate,
        ]);
    }

    public function destroy(BatchTemplate $batchTemplate)
    {
        $batchTemplate->delete();

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil dihapus.',
        ]);
    }
}
