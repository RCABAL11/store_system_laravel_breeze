<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;

class ProductController extends Controller
{
    static public function list()
    {
        $products = ProductModel::all();
        return view('products.list', compact('products'));
    }

    static public function add()
    {
        return view('products.add');
    }

    static public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'quantity' => 'required|string|max:255'
        ]);

        $product = ProductModel::create([
            'name' => $data['name'],
            'brand' => $data['brand'],
            'price' => $data['price'],
            'quantity' => $data['quantity'],
        ]);

        return redirect()->route('products.list')->with('message', 'Product Successfully Added!');

    }

    static public function edit($id)
    {
        $product = ProductModel::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    static public function update($id, Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:255',
            'price' => 'required|string|max:255',
            'quantity' => 'required|string|max:255'
        ]);

        $product = ProductModel::where('id', $id)->update([
            'name' => $data['name'],
            'brand' => $data['brand'],
            'price' => $data['price'],
            'quantity' => $data['quantity'],
        ]);

        return redirect()->route('products.list')->with('message', 'Product Successfully Updated!');
    }

    static public function destroy($id)
    {
        $product = ProductModel::findOrFail($id)->delete();

        return redirect()->route('products.list')->with('message', 'Product Successfully Deleted!');
    }
}
