<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ပစ္စည်းစာရင်းနဲ့ လက်ကျန်စတော့ကြည့်ရန်
    public function index()
    {
        $products = Product::latest()->get();
        return view('products.index', compact('products'));
    }

    // ပစ္စည်းအသစ်ထည့်မယ့် Form ပြရန်
    public function create()
    {
        return view('products.create');
    }

    // ပစ္စည်းအသစ်ကို DB ထဲ သိမ်းရန်
    public function store(Request $request)
    {
        $request->validate([
            'product_code' => 'required|unique:products',
            'name' => 'required',
            'buying_price' => 'required|numeric',
            'selling_price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'ကုန်ပစ္စည်းအသစ် ထည့်သွင်းပြီးပါပြီ။');
    }
}