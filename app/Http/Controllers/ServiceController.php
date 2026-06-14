<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        Service::create([
            'name' => $request->name,
            'price' => $request->price,
            'duration' => $request->duration
        ]);

        return "Service Added Successfully";
    }

    public function delete($id)
{
    Service::find($id)->delete();
    return redirect('/services');
}
}