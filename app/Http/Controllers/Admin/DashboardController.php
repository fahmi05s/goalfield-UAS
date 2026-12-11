<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Field;
use App\Models\User;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFields = Field::count();
        $totalCustomers = User::where('role', 'user')->count();
        $todayBookings = Booking::whereDate('created_at', today())->count();
        $todayBookingValue = Booking::whereDate('created_at', today())
            ->whereIn('status', ['confirmed', 'completed'])
            ->sum('total_price');
        $recentBookings = Booking::with('user')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalFields',
            'totalCustomers',
            'todayBookings',
            'todayBookingValue',
            'recentBookings'
        ));
    }
}
