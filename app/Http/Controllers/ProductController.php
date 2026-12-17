<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products = Product::all();
        return view('products.index',compact('products'));
    }

    public function create(){
        return view('Products.create');
    }

    public function store(Request $request){
        Product::create([
            'name'=> $request->name,
            'price'=> $request->price,
            'desc'=> $request->desc,
            'image'=> $request->image,
        ]);

        return redirect()->route('products.index');
    }
    public function edit(Product $products){
        return view('products.edit', compact('products'));
    }
    public function update(Request $request,Product $products){
        $products->update([
        'name' => $request->name,
        'price'=> $request->price,
        'desc'=> $request->desc,
        'image'=>$request->image,
        ]);

        return redirect()->Route('products.index');
    }
    public function destroy(Product $product){
        $product->delete();
        return redirect()->route('products.index');

    }
}
