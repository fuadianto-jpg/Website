<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class WebsiteContentController extends Controller
{
    private const SECTIONS = ['home', 'training', 'consumables', 'equipment', 'calibration', 'contact'];

    public function mobileCatalog()
    {
        abort_unless(auth()->user()->hasAnyRole(['Superadmin', 'Admin Website']), 403);

        $equipmentCategories = equipment_catalog();
        $consumablesData = $this->loadSectionData('consumables');
        $consumablesCatalog = json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true);

        $sectionItems = [];
        foreach (['home', 'calibration', 'contact'] as $sec) {
            $secData = $this->loadSectionData($sec);
            $sectionItems[$sec] = $secData['content_items'] ?? [];
        }
        $alumniEntries = AlumniGalleryController::entries();
        $batches = \App\Models\Batch::orderByDesc('start_date')->get();

        return view('admin.mobile-catalog', compact(
            'equipmentCategories',
            'consumablesData',
            'consumablesCatalog',
            'sectionItems',
            'alumniEntries',
            'batches'
        ));
    }

    public function edit(string $section)
    {
        $this->checkSection($section);
        $data = $this->loadSectionData($section);
        $catalog = $section === 'consumables'
            ? json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true)
            : ($section === 'equipment' ? $this->equipmentProducts() : []);
        $equipmentCategories = $section === 'equipment' ? equipment_catalog() : [];
        $contentItems = $data['content_items'] ?? [];
        $alumniEntries = $section === 'training' ? AlumniGalleryController::entries() : [];
        $batches = $section === 'training' ? \App\Models\Batch::orderByDesc('start_date')->get() : collect();

        return view('admin.website-content', compact('section', 'data', 'catalog', 'equipmentCategories', 'contentItems', 'alumniEntries', 'batches'));
    }

    public function update(Request $request, string $section)
    {
        $this->checkSection($section);
        $hexRule = ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $rules = [
            'heading' => 'required|string|max:160',
            'description' => 'required|string|max:2000',
            'eyebrow' => 'nullable|string|max:120',
            'highlight_word' => 'nullable|string|max:80',
            'cta_text' => 'nullable|string|max:80',
            'hero_bg_color' => $hexRule,
            'hero_text_color' => $hexRule,
            'hero_accent_color' => $hexRule,
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_hero_image' => 'nullable|boolean',
        ];
        if (in_array($section, ['consumables', 'equipment'], true) && $request->has('products')) {
            $rules['products'] = 'required|array';
            $rules['products.*'] = 'required|string|max:1000';
            $rules['product_images'] = 'nullable|array';
            $rules['product_images.*'] = 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120';
            $rules['product_prices'] = 'nullable|array';
            $rules['product_prices.*'] = 'nullable|string|max:80';
        }
        $data = $request->validate($rules);

        if ($section === 'consumables' && $request->has('products')) {
            $codes = collect(json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true))->pluck('code')->all();
            if (array_diff(array_keys($data['products']), $codes) || array_diff($codes, array_keys($data['products']))) {
                return back()->withErrors(['products' => 'The product list is invalid.'])->withInput();
            }
        }

        $disk = Storage::disk('local');
        $previous = json_decode($disk->get('website-content/'.$section.'.json') ?: '{}', true) ?: [];
        $merged = array_merge($previous, $data);
        if (isset($merged['product_prices']) && is_array($merged['product_prices'])) {
            $merged['product_prices'] = array_map(fn ($p) => format_idr($p), $merged['product_prices']);
        }
        unset($merged['hero_image'], $merged['remove_hero_image']);

        $imagePath = $previous['hero_image'] ?? null;
        $newProductImages = [];
        if ($section === 'consumables' && $request->hasFile('product_images')) {
            $codes = collect(json_decode(file_get_contents(resource_path('data/mr-chemie.json')), true))->pluck('code')->all();
            $productImages = $previous['product_images'] ?? [];
            foreach ($request->file('product_images', []) as $code => $file) {
                abort_unless(in_array($code, $codes, true), 422);
                $path = $file->store('website-content/images', 'local');
                if (! $path) {
                    $disk->delete($newProductImages);
                    return back()->withErrors(['product_images' => 'Image could not be saved.'])->withInput();
                }
                $newProductImages[] = $path;
                $productImages[$code] = $path;
            }
            $merged['product_images'] = $productImages;
        }
        if ($request->hasFile('hero_image')) {
            $imagePath = $request->file('hero_image')->store('website-content/images', 'local');
            if (! $imagePath) {
                return back()->withErrors(['hero_image' => 'Image could not be saved.'])->withInput();
            }
        } elseif ($request->boolean('remove_hero_image')) {
            $imagePath = null;
        }
        if ($imagePath) {
            $merged['hero_image'] = $imagePath;
        } else {
            unset($merged['hero_image']);
        }

        $saved = $disk->put(
            'website-content/'.$section.'.json',
            json_encode($merged, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );
        if (! $saved) {
            if ($request->hasFile('hero_image') && $imagePath) {
                $disk->delete($imagePath);
            }
            $disk->delete($newProductImages);
            return back()->withErrors(['content' => 'Website content could not be saved.'])->withInput();
        }
        foreach ($previous['product_images'] ?? [] as $code => $oldPath) {
            if (($merged['product_images'][$code] ?? null) !== $oldPath) {
                $disk->delete($oldPath);
            }
        }
        if (! empty($previous['hero_image']) && $previous['hero_image'] !== $imagePath) {
            $disk->delete($previous['hero_image']);
        }

        if ($section === 'consumables' && $request->has('products')) {
            return back()->with('success', 'Website content saved.')->with('active_tab', $request->boolean('from_content_tab') ? 'content' : 'hero');
        }
        return back()->with('success', 'Website content saved.');
    }

    public function storeItem(Request $request, string $section)
    {
        return $this->saveItem($request, $section);
    }

    public function updateItem(Request $request, string $section, string $itemId)
    {
        return $this->saveItem($request, $section, $itemId);
    }

    public function destroyItem(string $section, string $itemId)
    {
        $this->checkSection($section);
        $disk = Storage::disk('local');
        $previous = json_decode($disk->get('website-content/'.$section.'.json') ?: '{}', true) ?: [];
        $items = $previous['content_items'] ?? config('website-content.'.$section.'.content_items', []);
        $remaining = [];
        $deletedImage = null;

        foreach ($items as $item) {
            if (($item['id'] ?? '') === $itemId) {
                $deletedImage = $item['image'] ?? null;
                continue;
            }
            $remaining[] = $item;
        }

        $previous['content_items'] = $remaining;
        $disk->put(
            'website-content/'.$section.'.json',
            json_encode($previous, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );
        if ($deletedImage) {
            $disk->delete($deletedImage);
        }

        return back()->with('success', 'Content item deleted.')->with('active_tab', 'content');
    }

    private function saveItem(Request $request, string $section, ?string $itemId = null)
    {
        $this->checkSection($section);
        $validated = $request->validate([
            'title' => 'required|string|max:160',
            'badge' => 'nullable|string|max:80',
            'price' => 'nullable|string|max:80',
            'description' => 'required|string|max:1500',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'remove_image' => 'nullable|boolean',
        ]);

        $disk = Storage::disk('local');
        $previous = json_decode($disk->get('website-content/'.$section.'.json') ?: '{}', true) ?: [];
        $items = $previous['content_items'] ?? config('website-content.'.$section.'.content_items', []);

        $existingIndex = null;
        $oldImage = null;
        if ($itemId !== null) {
            foreach ($items as $idx => $item) {
                if (($item['id'] ?? '') === $itemId) {
                    $existingIndex = $idx;
                    $oldImage = $item['image'] ?? null;
                    break;
                }
            }
            abort_unless($existingIndex !== null, 404);
        }

        $imagePath = $oldImage;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('website-content/images', 'local');
            if (! $imagePath) {
                return back()->withErrors(['image' => 'Image could not be saved.'])->withInput();
            }
        } elseif ($request->boolean('remove_image')) {
            $imagePath = null;
        }

        $record = [
            'id' => $itemId ?? (string) Str::uuid(),
            'title' => $validated['title'],
            'badge' => $validated['badge'] ?? '',
            'price' => format_idr($validated['price'] ?? ''),
            'description' => $validated['description'],
            'image' => $imagePath,
            'default_image' => $existingIndex !== null ? ($items[$existingIndex]['default_image'] ?? null) : null,
        ];

        if ($existingIndex !== null) {
            $items[$existingIndex] = $record;
        } else {
            $items[] = $record;
        }

        $previous['content_items'] = array_values($items);
        $saved = $disk->put(
            'website-content/'.$section.'.json',
            json_encode($previous, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)
        );
        if (! $saved) {
            if ($request->hasFile('image') && $imagePath) {
                $disk->delete($imagePath);
            }
            return back()->withErrors(['image' => 'Content item could not be saved.'])->withInput();
        }
        if ($oldImage && $oldImage !== $imagePath) {
            $disk->delete($oldImage);
        }

        return back()->with('success', $itemId ? 'Content item updated.' : 'Content item added.')->with('active_tab', 'content');
    }

    private function loadSectionData(string $section): array
    {
        $defaults = config('website-content.'.$section, []);
        $stored = json_decode(Storage::disk('local')->get('website-content/'.$section.'.json') ?: '{}', true) ?: [];
        return array_merge($defaults, $stored);
    }

    private function checkSection(string $section): void
    {
        abort_unless(in_array($section, self::SECTIONS, true), 404);
        $roles = $section === 'training' ? ['Superadmin', 'Admin Website', 'Admin Training'] : ['Superadmin', 'Admin Website'];
        abort_unless(auth()->user()->hasAnyRole($roles), 403);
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
