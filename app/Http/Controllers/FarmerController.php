<?php

namespace App\Http\Controllers;

use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class FarmerController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth'),
        ];
    }

    // public function index()
    // {
    //     if (Auth::user()->role === 'admin') {
    //         $farmers = Farmer::with('user')->latest()->get();
    //     } else {
    //         $farmers = Farmer::where('user_id', Auth::id())->latest()->get();
    //     }
        
    //     return view('dashboard', compact('farmers'));
    // }
    public function index(Request $request)
{
    $sort = $request->get('sort', 'latest');
    
    $query = Farmer::with('user');
    
    if (Auth::user()->role !== 'admin') {
        $query->where('user_id', Auth::id());
    }
    
    if ($sort === 'oldest') {
        $query->orderBy('created_at', 'asc');
    } else {
        $query->orderBy('created_at', 'desc');
    }
    
    $farmers = $query->get();
    
    return view('dashboard', compact('farmers'));
}

    public function store(Request $request)
    {
        $request->validate([
            'farmer_name' => 'required|string|max:255',
            'fathers_name' => 'required|string|max:255',
            'time_hours' => 'required|numeric|min:0',
            'tool' => 'required|string|max:255',
            'rate_per_hour' => 'required|numeric|min:0',
        ]);

        // Calculate total payment
        $total_payment = $request->time_hours * $request->rate_per_hour;

        Farmer::create([
            'user_id' => Auth::id(),
            'farmer_name' => $request->farmer_name,
            'fathers_name' => $request->fathers_name,
            'time_hours' => $request->time_hours,
            'tool' => $request->tool,
            'rate_per_hour' => $request->rate_per_hour,
            'total_payment' => $total_payment, // This will work now
        ]);

        return redirect()->route('dashboard')->with('success', 'Record added successfully!');
    }

    public function update(Request $request, Farmer $farmer)
    {
        // Check permission
        if (Auth::user()->role !== 'admin' && $farmer->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'farmer_name' => 'required|string|max:255',
            'fathers_name' => 'required|string|max:255',
            'time_hours' => 'required|numeric|min:0',
            'tool' => 'required|string|max:255',
            'rate_per_hour' => 'required|numeric|min:0',
        ]);

        $total_payment = $request->time_hours * $request->rate_per_hour;

        $farmer->update([
            'farmer_name' => $request->farmer_name,
            'fathers_name' => $request->fathers_name,
            'time_hours' => $request->time_hours,
            'tool' => $request->tool,
            'rate_per_hour' => $request->rate_per_hour,
            'total_payment' => $total_payment,
        ]);

        return redirect()->route('dashboard')->with('success', 'Record updated successfully!');
    }

    public function destroy(Farmer $farmer)
    {
        if (Auth::user()->role !== 'admin' && $farmer->user_id !== Auth::id()) {
            abort(403);
        }

        $farmer->delete();
        return redirect()->route('dashboard')->with('success', 'Record deleted successfully!');
    }
}