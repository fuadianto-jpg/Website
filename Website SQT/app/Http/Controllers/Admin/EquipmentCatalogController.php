<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EquipmentCatalogController extends Controller
{
    private function authorizeAccess(): void
    {
        abort_unless(auth()->user()->hasAnyRole(['Superadmin', 'Admin Website']), 403);
    }

    public function index()
    {
        $this->authorizeAccess();
        return view('admin.equipment-catalog', ['categories' => equipment_catalog()]);
    }

    public function store(Request $request)
    {
        return $this->save($request);
    }

    public function update(Request $request, string $code)
    {
        return $this->save($request, $code);
    }

    private function save(Request $request, ?string $code = null)
    {
        $this->authorizeAccess();
        $categories = equipment_catalog();
        $data = $request->validate([
            'name' => 'required|string|max:160',
            'type' => 'required|string|max:120',
            'description' => 'required|string|max:1000',
            'price' => 'nullable|string|max:80',
            'stock' => 'nullable|integer|min:0',
            'category' => ['required', 'string', \Illuminate\Validation\Rule::in(array_keys($categories))],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        $old = null;
        $oldCategory = null;
        $oldIndex = null;
        if ($code !== null) {
            foreach ($categories as $categorySlug => &$category) {
                foreach ($category['products'] as $index => $product) {
                    if (($product['code'] ?? '') === $code) {
                        $old = $product;
                        $oldCategory = $categorySlug;
                        $oldIndex = $index;
                        array_splice($category['products'], $index, 1);
                        break 2;
                    }
                }
            }
            unset($category);
            abort_unless($old, 404);
        }
        $image = $old['image'] ?? null;
        $newImage = null;
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('website-content/images', 'local');
            if (! $newImage) return back()->withErrors(['image' => 'Image could not be saved.'])->withInput();
            $image = $newImage;
        }
        $product = ['code' => $code ?? 'product-'.Str::uuid(), 'name' => $data['name'], 'type' => $data['type'], 'price' => format_idr($data['price'] ?? ($old['price'] ?? '')), 'stock' => (int) ($data['stock'] ?? ($old['stock'] ?? 0)), 'description' => $data['description'], 'image' => $image, 'source_image' => $old['source_image'] ?? null];
        if ($oldCategory === $data['category']) {
            array_splice($categories[$data['category']]['products'], $oldIndex, 0, [$product]);
        } else {
            $categories[$data['category']]['products'][] = $product;
        }
        $disk = Storage::disk('local');
        if (! $disk->put('website-content/equipment-catalog.json', json_encode($categories, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR))) {
            if ($newImage) $disk->delete($newImage);
            return back()->withErrors(['catalog' => 'Could not save the catalogue.'])->withInput();
        }
        if ($newImage && !empty($old['image'])) $disk->delete($old['image']);
        if ($request->boolean('return_back')) {
            return back()->with('success', 'Product saved successfully.');
        }
        if ($request->boolean('return_to_content')) {
            return redirect()->route('website-content.edit', 'equipment')->with('success', 'Product saved successfully.')->with('active_tab', 'content');
        }
        return redirect()->route('equipment-catalog.index')->with('success', 'Product saved successfully.');
    }
}
