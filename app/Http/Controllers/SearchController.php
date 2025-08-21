<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class SearchController extends Controller
{
    public function searchVehicles(Request $request)
    {
        $searchTerm = $request->input('q');
        $vehicles = Vehicle::where('name', 'like', '%' . $searchTerm . '%')
            ->orWhere('plat_number', 'like', '%' . $searchTerm . '%')
            ->get();

        return response()->json($vehicles);
    }
    
}
