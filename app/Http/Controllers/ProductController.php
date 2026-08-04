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

        return redirect()->route('products.index')->with('success', 'New items have been added.');
    }
    // Edit Form ပြရန်
public function edit($id)
{
    $product = Product::findOrFail($id);
    return view('products.edit', compact('product'));
}

// Stock ပြင်ဆင်မှု/စတော့ဖြည့်မှုကို သိမ်းရန်
public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'buying_price'  => 'required|numeric',
        'selling_price' => 'required|numeric',
        'add_stock'     => 'required|integer|min:0', // ထပ်ဖြည့်မယ့် အရေအတွက်
    ]);

    // လက်ရှိစတော့ထဲ ထပ်ဖြည့်မယ့် စတော့ကို ပေါင်းထည့်ပေးပါသည်
    $product->stock += $request->add_stock;
    $product->buying_price = $request->buying_price;
    $product->selling_price = $request->selling_price;
    $product->save();

    return redirect()->route('products.index')->with('success', 'New stock has arrived။');
}
}