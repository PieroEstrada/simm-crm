<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->orderBy('name');
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->has('active') && $request->active !== '') {
            $query->where('active', $request->active);
        }
        $products = $query->paginate(20)->withQueryString();
        $categories = ProductCategory::where('active', true)->orderBy('name')->get();
        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = ProductCategory::where('active', true)->orderBy('name')->get();
        return view('products.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        $product = Product::create($validated);
        return redirect()->route('products.show', $product)
            ->with('success', "Producto '{$product->name}' creado exitosamente.");
    }

    public function show(Product $product)
    {
        $product->load('category');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = ProductCategory::where('active', true)->orderBy('name')->get();
        return view('products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request, $product->id);
        if ($request->remove_image) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = null;
        } elseif ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $validated['image'] = $request->file('image')->store('products', 'public');
        }
        $product->update($validated);
        return redirect()->route('products.show', $product)
            ->with('success', "Producto '{$product->name}' actualizado.");
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Producto eliminado.');
    }

    private function validateProduct(Request $request, ?int $exceptId = null): array
    {
        return $request->validate([
            'category_id'       => 'nullable|exists:product_categories,id',
            'name'              => 'required|string|max:200',
            'sku'               => 'nullable|string|max:50|unique:products,sku,' . $exceptId,
            'description'       => 'nullable|string|max:2000',
            'benefits_summary'  => 'nullable|string|max:3000',
            'whatsapp_text'     => 'nullable|string|max:2000',
            'presentation'      => 'nullable|string|max:100',
            'units_per_package' => 'required|integer|min:1',
            'unit_type'         => 'required|string|max:50',
            'price_normal'      => 'required|numeric|min:0',
            'price_client'      => 'required|numeric|min:0',
            'price_consultant'  => 'required|numeric|min:0',
            'vp'                => 'required|numeric|min:0',
            'vc'                => 'required|numeric|min:0',
            'sanitary_registry' => 'nullable|string|max:100',
            'active'            => 'boolean',
            'notes'             => 'nullable|string|max:2000',
            'image'             => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);
    }
}
