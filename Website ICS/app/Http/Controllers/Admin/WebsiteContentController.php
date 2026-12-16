<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class WebsiteContentController extends Controller
{
    public function edit(string $section)
    {
        $this->checkSection($section);
        $data = array_merge(config('website-content.'.$section), json_decode(Storage::disk('local')->get('website-content/'.$section.'.json') ?: '{}', true) ?: []);
        $catalog = $section === 'consumables' ? json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true) : ($section === 'equipment' ? $this->equipmentProducts() : []);
        return view('admin.website-content', compact('section', 'data', 'catalog'));
    }

    public function update(Request $request, string $section)
    {
        $this->checkSection($section);
        $rules = ['heading' => 'required|string|max:160', 'description' => 'required|string|max:2000', 'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', 'remove_hero_image' => 'nullable|boolean'];
        if ($section === 'consumables') {
            $rules['products'] = 'required|array';
            $rules['products.*'] = 'required|string|max:1000';
            if ($section === 'equipment') {
                $rules['product_images'] = 'nullable|array';
                $rules['product_images.*'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
            }
        }
        $data = $request->validate($rules);
        if ($section === 'consumables') {
            $codes = $section === 'consumables' ? collect(json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true))->pluck('code')->all() : array_column($this->equipmentProducts(), 'code');
            if (array_diff(array_keys($data['products']), $codes) || array_diff($codes, array_keys($data['products']))) {
                return back()->withErrors(['products' => 'The product list is invalid.'])->withInput();
            }
        }
        $disk = Storage::disk('local');
        $previous = json_decode($disk->get('website-content/'.$section.'.json') ?: '{}', true) ?: [];
        if ($section === 'equipment') {
            $data['products'] = $previous['products'] ?? [];
        }
        $imagePath = $previous['hero_image'] ?? null;
        $newProductImages = [];
        if ($section === 'equipment') {
            $productImages = $previous['product_images'] ?? [];
            foreach ($request->file('product_images', []) as $code => $file) {
                abort_unless(in_array($code, $codes, true), 422);
                $path = $file->store('website-content/images', 'local');
                if (! $path) return back()->withErrors(['product_images' => 'Image could not be saved.'])->withInput();
                $newProductImages[] = $path;
                $productImages[$code] = $path;
            }
            $data['product_images'] = $productImages;
        }
        unset($data['hero_image'], $data['remove_hero_image']);
        if ($request->hasFile('hero_image')) {
            $imagePath = $request->file('hero_image')->store('website-content/images', 'local');
            if (! $imagePath) return back()->withErrors(['hero_image' => 'Image could not be saved.'])->withInput();
        } elseif ($request->boolean('remove_hero_image')) {
            $imagePath = null;
        }
        if ($imagePath) $data['hero_image'] = $imagePath;
        $saved = $disk->put('website-content/'.$section.'.json', json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        if (! $saved) {
            if ($request->hasFile('hero_image') && $imagePath) $disk->delete($imagePath);
            $disk->delete($newProductImages);
            return back()->withErrors(['content' => 'Website content could not be saved.'])->withInput();
        }
        foreach ($previous['product_images'] ?? [] as $code => $oldPath) {
            if (($data['product_images'][$code] ?? null) !== $oldPath) $disk->delete($oldPath);
        }
        if (! empty($previous['hero_image']) && $previous['hero_image'] !== $imagePath) $disk->delete($previous['hero_image']);
        return back()->with('success', 'Website content saved.');
    }

    private function checkSection(string $section): void
    {
        abort_unless(in_array($section, ['training', 'consumables', 'calibration', 'equipment'], true), 404);
        if ($section === 'training') {
            abort_unless(auth()->user()->hasAnyRole(['Superadmin', 'Admin Training']), 403);
        } else {
            abort_unless(auth()->user()->hasRole('Superadmin'), 403);
        }
    }

    private function equipmentProducts(): array
    {
        $products = [];
        foreach (config('equipment-catalog') as $slug => $category) {
            foreach ($category['products'] as $index => $product) {
                $products[] = ['code' => $slug.'-'.$index, 'name' => $product['name'], 'description' => $product['description']];
            }
        }
        return $products;
    }
}
