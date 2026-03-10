<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create');
    }

    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,jpg,png|max:2048',
        'title' => 'required|min:5',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'stock' => 'required|numeric',
    ]);

    // Simpan manual ke folder public/storage/products
    $image = $request->file('image');
    $fileName = time() . '.' . $image->getClientOriginalExtension();

    $image->move(public_path('storage/products'), $fileName);

    Product::create([
        'image' => $fileName,
        'title' => $request->title,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
    ]);

    return redirect()->route('products.index')
        ->with(['success' => 'Data berhasil disimpan']);
}
    public function show($id): View
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    public function edit($id): View
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'image' => 'image|mimes:jpeg,jpg,png|max:2048',
            'title' => 'required|min:5',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
        ]);

        if ($request->hasFile('image')) {
            Storage::delete('public/products/' . $product->image);

            $image = $request->file('image');
            $image->storeAs('public/products', $image->hashName());

            $product->image = $image->hashName();
        }

        $product->update([
            'title' => $request->title,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
        ]);

        return redirect()->route('products.index')
            ->with(['success' => 'Data berhasil diupdate']);
    }

    public function destroy(Product $product): RedirectResponse
    {
        Storage::delete('public/products/' . $product->image);

        $product->delete();

        return redirect()->route('products.index')
            ->with(['success' => 'Data berhasil dihapus']);
    }
}
