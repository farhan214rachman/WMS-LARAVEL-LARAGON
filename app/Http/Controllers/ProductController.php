<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // FITUR READ 
    public function index()
    {
        $products = Product::all(); 
        return view('products.index', compact('products')); 
    }

    // 2. FITUR CREATE 
    public function create()
    {
        return view('products.create');
    }

    // 3. FITUR STORE 
    public function store(Request $request)
    {
        
        $request->validate([
            'sku' => 'required|unique:products',
            'name' => 'required',
            'stock' => 'required|integer',
        ]);

        
        Product::create($request->all());

        
        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil ditambahkan.');
    }

    // 4. FITUR EDIT 
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. FITUR UPDATE 
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'sku' => 'required',
            'name' => 'required',
            'stock' => 'required|integer',
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')
                         ->with('success', 'Produk berhasil diupdate.');
    }

    // 6. FITUR DELETE 
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
                         ->with('success', 'Produk dihapus.');
    }
}