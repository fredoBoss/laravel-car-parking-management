<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleIn;
use App\Http\Requests\StoreVehicleInRequest;
use App\Http\Requests\UpdateVehicleInRequest;
use Illuminate\Support\Str;

class VehicleInController extends Controller
{

    public function index()
    {
        return view('vehicles_in.index',
        [
            'vehiclesIn' => VehicleIn::with(['vehicle:id,name,registration_number', 'user:id,name'])->where('status', 0)->get(),
            'vehiclesIn_History' => VehicleIn::with(['vehicle:id,name,registration_number', 'user:id,name'])->where('status', 1)->get()
        ]);
    }

    public function create()
    {
        
            return view('vehicles_in.create',['vehicles' => Vehicle::get(['id','name', 'plat_number']),'parkingnum' => VehicleIn::get(['parking_number'])->where('status', '=', 0)]);
    }

    public function store(StoreVehicleInRequest $request)
    {
        
        $ids = $request->vehicle_id;
        $duration = $request->duration;
        $charge = $request->packing_charge;

        Vehicle::where('id', '=', $ids)->update(
[
'duration' => $duration,
'packing_charge' => $charge,
]
        );

        $park = $request->parking_area;
        $parking_area = Str::before($park, ' -');

     
     
        VehicleIn::updateOrCreate(
            ['id' => $request->vehiclesIn_id],
            array_merge($request->all(), ['parking_area' => $parking_area, 'vehicle_id' => $ids])
        );

        return redirect()->route('vehiclesIn.index')->with('success', 'Vehicle Entered Successfully!!');
    }

    public function show(VehicleIn $vehiclesIn)
    {
        return view('vehicles_in.show',compact('vehicleIn'), ['vehicles' => Vehicle::get(['id','name', 'registration_number'])->sortByDesc('id')]);
    }

    public function edit(VehicleIn $vehiclesIn)
    {
        return view('vehicles_in.edit', compact('vehiclesIn'), ['vehicles' => Vehicle::get(['id','name', 'registration_number'])]);
    }

    public function update(UpdateVehicleInRequest $request, VehicleIn $vehiclesIn)
    {
        //
    }

    public function destroy(VehicleIn $vehiclesIn)
    {
        $vehiclesIn->delete();
        return redirect()->route('vehiclesIn.index')->with('success', 'Vehicle In Deleted Successfully!!');
    }

    public function getParkingData()
    {
        $parkingNumbers = ParkingNumber::all(); // Retrieve the latest parking number data

        return response()->json($parkingNumbers);
    }
  
}
