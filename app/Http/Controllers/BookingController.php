<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Schedule;
use App\Models\Booking;
use App\Models\BookingDetail;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function checkout()
    {
        $cart = Cart::where('user_id', auth()->id())->first();
        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }
        $cartItems = CartItem::where('cart_id', $cart->id)
            ->with('schedule.field')
            ->get();
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }
        $totalHarga = 0;

        foreach ($cartItems as $item) {
            $schedule = $item->schedule;

            if ($schedule->stock <= 0) {
                return redirect()->route('cart.index')
                    ->with('error', 'Terdapat jadwal yang sudah habis.');
            }
            if ($schedule->field->status != 'active') {
                return redirect()->route('cart.index')
                    ->with('error', 'Terdapat lapangan yang tidak aktif.');
            }
            if ($schedule->date->format('Y-m-d') < today()->format('Y-m-d')) {
                return redirect()->route('cart.index')
                    ->with('error', 'Terdapat jadwal yang sudah lewat.');
            }

            if (
                $schedule->date->format('Y-m-d') == today()->format('Y-m-d')
                && $schedule->start_time <= now()->format('H:i:s')
            ) {
                return redirect()->route('cart.index')
                    ->with('error', 'Terdapat jam bermain yang sudah lewat.');
            }
            $totalHarga += $schedule->price;
        }

        return view('frontend.booking.checkout', compact('cartItems', 'totalHarga'));
    }

    public function store(Request $request)
    {
        $cart = Cart::where('user_id', auth()->id())->first();

        if (!$cart) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang masih kosong.');
        }

        try {
            DB::transaction(function () use ($cart) {
                Cart::where('id', $cart->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $cartItems = CartItem::where('cart_id', $cart->id)
                    ->with('schedule.field')
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new \Exception('Keranjang masih kosong.');
                }

                $totalHarga = 0;

                foreach ($cartItems as $item) {
                    $schedule = Schedule::lockForUpdate()
                        ->findOrFail($item->schedule_id);

                    $item->setRelation('schedule', $schedule);

                    if ($schedule->stock <= 0) {
                        throw new \Exception('Terdapat jadwal yang sudah habis.');
                    }

                    if ($schedule->field->status != 'active') {
                        throw new \Exception('Terdapat lapangan yang tidak aktif.');
                    }

                    if ($schedule->date->format('Y-m-d') < today()->format('Y-m-d')) {
                        throw new \Exception('Terdapat jadwal yang sudah lewat.');
                    }

                    if (
                        $schedule->date->format('Y-m-d') == today()->format('Y-m-d')
                        && $schedule->start_time <= now()->format('H:i:s')
                    ) {
                        throw new \Exception('Terdapat jam bermain yang sudah lewat.');
                    }

                    $totalHarga += $schedule->price;
                }

                $booking = Booking::create([
                    'user_id' => auth()->id(),
                    'total_price' => $totalHarga,
                    'status' => 'confirmed',
                ]);

                foreach ($cartItems as $item) {
                    $schedule = $item->schedule;
                    BookingDetail::create([
                        'booking_id' => $booking->id,
                        'schedule_id' => $schedule->id,
                        'price' => $schedule->price,
                    ]);
                    $schedule->decrement('stock');
                }

                foreach ($cartItems as $item) {
                    $item->delete();
                }
                // Hapus Cart Items
            });

        } catch (\Exception $e) {
            report($e);

            return redirect()->route('cart.index')
                ->with('error', 'Reservasi gagal. Silakan periksa kembali keranjang.');
        }

        return redirect()->route('booking.index')
            ->with('success', 'Reservasi berhasil.');
    }
    public function index()
    {
        $bookings = Booking::where('user_id', auth()->id())
            ->with('bookingDetails.schedule.field')
            ->latest('id')
            ->paginate(5);

        return view('frontend.booking.index', compact('bookings'));
    }
}
