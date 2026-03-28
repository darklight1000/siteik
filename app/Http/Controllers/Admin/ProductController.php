<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Сначала создаем slug
        $slug = Str::slug($validated['name']);
        
        // Проверяем уникальность slug
        $originalSlug = $slug;
        $count = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }
        
        $validated['slug'] = $slug;
        $validated['is_active'] = $request->has('is_active') ? true : false;
        
        // Сохраняем изображение
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = $slug . '.' . $file->getClientOriginalExtension();
            $path = public_path('images/products');
            
            // Создаем папку если её нет
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
            
            // Сохраняем файл
            $file->move($path, $filename);
            
            // Сохраняем путь в базу данных
            $validated['image'] = '/images/products/' . $filename;
        }
        
        Product::create($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Товар "' . $validated['name'] . '" успешно добавлен');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $validated['is_active'] = $request->has('is_active') ? true : false;
        
        // Обновляем slug только если изменилось имя
        $slug = $product->slug;
        if ($product->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $count = 1;
            while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $originalSlug . '-' . $count;
                $count++;
            }
            $validated['slug'] = $slug;
        }
        
        // Загружаем новое изображение
        if ($request->hasFile('image')) {
            // Удаляем старое изображение
            if ($product->image && file_exists(public_path($product->image))) {
                unlink(public_path($product->image));
            }
            
            // Сохраняем новое
            $file = $request->file('image');
            $filename = $slug . '.' . $file->getClientOriginalExtension();
            $path = public_path('images/products');
            
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }
            
            $file->move($path, $filename);
            $validated['image'] = '/images/products/' . $filename;
        }
        
        $product->update($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Товар "' . $product->name . '" успешно обновлен');
    }

    public function destroy(Product $product)
    {
        // Удаляем изображение
        if ($product->image && file_exists(public_path($product->image))) {
            unlink(public_path($product->image));
        }
        
        $productName = $product->name;
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Товар "' . $productName . '" удален');
    }
}