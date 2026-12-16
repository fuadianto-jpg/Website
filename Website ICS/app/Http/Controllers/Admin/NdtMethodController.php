<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NdtMethodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $methods = \App\Models\NdtMethod::orderBy('name')->paginate(10);
        return view('admin.ndt_methods.index', compact('methods'));
    }

    public function create()
    {
        return view('admin.ndt_methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:ndt_methods',
            'code' => 'required|string|max:10',
        ]);

        \App\Models\NdtMethod::create($request->all());

        return redirect()->route('admin.ndt_methods.index')->with('success', 'Metode NDT berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $method = \App\Models\NdtMethod::findOrFail($id);
        return view('admin.ndt_methods.edit', compact('method'));
    }

    public function update(Request $request, string $id)
    {
        $method = \App\Models\NdtMethod::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:ndt_methods,name,' . $method->id,
            'code' => 'required|string|max:10',
        ]);

        $method->update($request->all());

        return redirect()->route('admin.ndt_methods.index')->with('success', 'Metode NDT berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $method = \App\Models\NdtMethod::findOrFail($id);
        $method->delete();

        return redirect()->route('admin.ndt_methods.index')->with('success', 'Metode NDT berhasil dihapus.');
    }
}
