<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\User;
use Illuminate\Http\Request;

class ParkingController extends Controller
{

    public function index()
    {
        $cars = Car::with('user')->get(); 
        $users = User::all(); 
        return view('parking.index', compact('cars', 'users'));
    }

    
    public function store(Request $request)
    {
        $userId = $request->user_id;

    
        if (!$userId) {
            $user = User::create([
                'izena' => $request->izena, 
                'abizena' => $request->abizena, 
                'email' => $request->email
            ]);
            $userId = $user->id;
        }

        Car::create([
            'plate' => $request->plate,
            'model' => $request->model,
            'user_id' => $userId
        ]);

        return redirect()->route('parking.index');
    }


    public function search(Request $request)
    {
        $query = Car::query()->with('user');


        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }


        if ($request->filled('search_user_id')) {
            $query->where('user_id', $request->search_user_id);
        }

        $results = $query->get();
        $users = User::all();

        return view('parking.search', compact('results', 'users'));
    }
}