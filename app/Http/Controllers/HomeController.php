<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class HomeController extends Controller
{
    public function index()
    {
        $bookings = collect();
        if (Auth::check()) {
            $bookings = Booking::where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('home.index', compact('bookings'));
    }
}
