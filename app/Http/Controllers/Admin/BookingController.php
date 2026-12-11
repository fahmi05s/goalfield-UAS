<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $bookings = Booking::with('user')
            ->whereHas('user', function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%');
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $totalBookings = Booking::count();

        $totalValue = Booking::whereIn('status', ['confirmed', 'completed'])
            ->sum('total_price');
        return view('admin.bookings.index', compact('bookings', 'totalBookings', 'totalValue'));
    }

    public function show($id)
    {
        $booking = Booking::with('user', 'bookingDetails.schedule.field')
            ->findOrFail($id);

            return view('admin.bookings.show', compact('booking'));
    }
}
