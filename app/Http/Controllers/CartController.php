<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Schedule;

class CartController extends Controller
{
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if ($cart) {
            $cartItems = CartItem::where('cart_id', $cart->id)
                ->with('schedule.field')
                ->get();
        } else {
            $cartItems = collect();
        }
        $totalHarga = 0;

        foreach ($cartItems as $item) {
            $totalHarga += $item->schedule->price;
        }
        return view('frontend.cart.index', compact('cartItems', 'totalHarga'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'schedule_id' => 'required|integer|exists:schedules,id',
        ]);
        $schedule = Schedule::findOrFail($request->schedule_id);
        if ($schedule->stock <= 0) {
            return back()->with('error', 'stock jadwal sudah habis.');
        }
        if ($schedule->field->status != 'active') {
            return back()->with('error', 'Lapangan tidak aktif.');
        }
        if ($schedule->date->format('Y-m-d') < today()->format('Y-m-d')) {
            return back()->with('error', 'Jadwal sudah lewat.');
        }
        if (
            $schedule->date->format('Y-m-d') == today()->format('Y-m-d')
            && $schedule->start_time <= now()->format('H:i:s')
        ) {
            return back()->with('error', 'Jam bermain sudah lewat.');
        }

        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart) {
            $cart = Cart::create([
                'user_id' => auth()->id(),
            ]);
        }

        $exists = CartItem::where('cart_id', $cart->id)
            ->where('schedule_id', $schedule->id)
            ->exists();
        if ($exists) {
            return back()->with('error', 'Jadwal sudah ada di keranjang.');
        }

        CartItem::create([
            'cart_id' => $cart->id,
            'schedule_id' => $schedule->id,
        ]);

        return back()->with('success', 'Jadwal berhasil ditambahkan ke keranjang.');
    }

    public function destroy($id)
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart) {
            return back()->with('error', 'Keranjang tidak ditemukan.');
        }
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->findOrFail($id);

        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Jadwal berhasil dihapus dari keranjang.');
    }
}
