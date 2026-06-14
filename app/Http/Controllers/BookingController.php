<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Booking;

class BookingController extends Controller
{

    public function index()
{
    $bookings = Booking::with('service')->get();
    return view('admin.bookings', compact('bookings'));
}

    public function create()
    {
        $services = Service::all();
        return view('book', compact('services'));
    }

    public function store(Request $request)
    {
        Booking::create([
            'customer_name' => $request->customer_name,
            'service_id' => $request->service_id,
            'date' => $request->date,
            'time' => $request->time
        ]);

        return "Booking Successful!";
    }
}