<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PosTransaction;
use App\Models\PosTransactionItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class PosController extends Controller
{
    // 🧾 Show POS form
    public function index()
    {
        // Get all users
        $users = DB::table('users')->get();

        // Get all products by type
        $frames = DB::table('frames')->get();
        $lenses = DB::table('lenses')->get();
        $services = DB::table('services')->get();

        // Merge all products into a single collection for POS form
        $products = $frames->map(function($item) {
    $item->category = 'frame';
    $item->name = $item->brand . ' - ' . $item->type;
    return $item;
})->merge(
    $lenses->map(function($item) {
        $item->category = 'lens';
        $item->name = $item->brand . ' - ' . $item->type;
        return $item;
    })
)->merge(
    $services->map(function($item) {
        $item->category = 'service';
        $item->name = $item->service_name ?? 'Service';
        return $item;
    })
);


        return view('admin.pos', compact('users', 'products'));
    }

    // ➕ Store new POS transaction
    public function store(Request $request)
{
    DB::beginTransaction();

    try {
        // 1️⃣ Create the main transaction
        $transaction = PosTransaction::create([
            'appointment_id' => $request->appointment_id ?? 1,
            'total_amount' => $request->total_amount,
            'discount' => $request->discount ?? 0,
            'final_amount' => $request->final_amount,
            'payment_method' => $request->payment_method,
        ]);

        // 2️⃣ Loop through all items
        foreach ($request->items as $item) {
            if ($item['quantity'] > 0) {

                // ✅ Get product from products table
                $product = DB::table('products')->where('id', $item['product_id'])->first();

                if (!$product) {
                    // If the product does not exist in products table, throw error
                    throw new \Exception("Product with ID {$item['product_id']} not found in products table.");
                }

                // 3️⃣ Insert POS transaction item
                PosTransactionItem::create([
                    'pos_transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $item['quantity'] * $product->price,
                ]);

                // 4️⃣ Decrement stock in admin inventory (frames/lenses) if physical product
                if ($product->category == 'frame') {
                    DB::table('frames')->where('id', $item['product_id'])
                        ->decrement('quantity', $item['quantity']);
                } elseif ($product->category == 'lens') {
                    DB::table('lenses')->where('id', $item['product_id'])
                        ->decrement('quantity', $item['quantity']);
                }
                // Services do not need stock decrement
            }
        }

        DB::commit();
        return redirect()->back()->with('success', 'Transaction recorded successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', $e->getMessage());
    }
}
}