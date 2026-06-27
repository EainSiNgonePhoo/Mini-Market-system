<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    // နေ့ချုပ်နှင့် ဘောင်ချာစာရင်းကြည့်ရန်
    public function index()
    {
        $orders = Order::with('items.product')->latest()->get();
        $total_accounting = $orders->sum('total_amount');
        return view('sales.index', compact('orders', 'total_accounting'));
    }

    // ကောင်တာမျက်နှာပြင် (ပစ္စည်းမျိုးစုံ ရွေးချယ်နိုင်သော POS)
    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('sales.create', compact('products'));
    }

    // ပစ္စည်းမျိုးစုံပါသော အော်ဒါကို သိမ်းပြီး စတော့နုတ်ခြင်း
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        // ၁။ ပထမဦးစွာ ပင်မ အော်ဒါ (ဘောင်ချာ) ကို အရင်ဆောက်ပါတယ်
        $order = Order::create(['total_amount' => 0]);
        $total_amount = 0;

        // ၂။ ဝယ်ယူလိုက်တဲ့ ပစ္စည်းတစ်ခုချင်းစီကို ပတ်ဖတ်ပြီး သိမ်းဆည်းပါတယ်
        foreach ($request->items as $itemData) {
            $product = Product::findOrFail($itemData['product_id']);
            
            // စတော့စစ်ဆေးခြင်း
            if ($product->stock < $itemData['quantity']) {
                $order->delete(); // စတော့မလောက်ရင် အော်ဒါကို ဖျက်ပြီး ပြန်ထုတ်ပါတယ်
                return redirect()->back()->with('error', $product->name . ' သည် လက်ကျန်စတော့ မလုံလောက်ပါ။ စတော့: ' . $product->stock);
            }

            $subtotal = $product->selling_price * $itemData['quantity'];
            $total_amount += $subtotal;

            // Order Item ထဲ ထည့်ခြင်း
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $itemData['quantity'],
                'price' => $product->selling_price,
                'subtotal' => $subtotal,
            ]);

            // စတော့နုတ်ခြင်း
            $product->decrement('stock', $itemData['quantity']);
        }

        // ၃။ ပင်မအော်ဒါမှာ စုစုပေါင်း ကျသင့်ငွေကို ပြန်လည် Update လုပ်ပေးပါတယ်
        $order->update(['total_amount' => $total_amount]);

        return redirect()->route('sales.index')->with('success', 'ဘောင်ချာအသစ် ဖွင့်လှစ်ပြီးပါပြီ။');
    }

    // ပစ္စည်းမျိုးစုံပါဝင်သော ဘောင်ချာပုံစံပြရန်
    public function show($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('sales.voucher', compact('order'));
    }
}