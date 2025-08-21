<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\VehicleOut;
use App\Http\Requests\StoreVehicleOutRequest;
use App\Http\Requests\UpdateVehicleOutRequest;
use App\Models\VehicleIn;
use PDF;


class VehicleOutController extends Controller
{

    public function index()
    {
        return view(
            'vehicles_out.index',
            ['vehiclesOut' => VehicleOut::with(['vehicleIn.vehicle:id,name,registration_number', 'user:id,name'])->get()]
        );
    }



    public function store(StoreVehicleOutRequest $request)
    {

        VehicleOut::updateOrCreate(['vehicleIn_id' => $request->vehiclesOut_id], $request->all());
       

        $vehicid =  VehicleIn::where('id', $request->vehiclesOut_id)->pluck('vehicle_id');

         VehicleIn::where('id', '=', $request->vehiclesOut_id)->update(['status' => 1]);
        $vehic = Vehicle::where('id', '=', $vehicid[0])->pluck('name');
        $vehiclename = $vehic[0];

        $vedur = Vehicle::where('id', '=', $vehicid[0])->pluck('duration');
        $duration = $vedur[0];

        $vecharge = Vehicle::where('id', '=', $vehicid[0])->pluck('packing_charge');
        $charge = $vecharge[0];

        $veplate = Vehicle::where('id', '=', $vehicid[0])->pluck('plat_number');
        $plate = $veplate[0];

        $outdate =  VehicleOut::where('vehicleIn_id', '=', $request->vehiclesOut_id)->pluck('created_at');
        
        $out = strval($outdate[0]);

        $rid =  $request->vehiclesOut_id;

        $total = $charge * $duration;



        $data = compact('vehiclename', 'duration', 'charge', 'out', 'plate', 'rid', 'total');

        $pdf = PDF::loadView('ticket', $data);
        return $pdf->download('invoice.pdf');

     
        return redirect()->route('vehiclesOut.index')->with('success', 'Vehicle Out Successfully!!');
    }

    public function show(VehicleOut $vehiclesOut)
    {

        return view('vehicles_out.show', compact('VehicleOut'), ['vehicles' => Vehicle::get(['id', 'name', 'registration_number'])]);
    }

    public function edit(VehicleOut $vehiclesOut)
    {
        return view('vehicles_out.edit', compact('vehiclesOut'), ['vehicles' => Vehicle::get(['id', 'name', 'registration_number'])]);
    }

    public function update(UpdateVehicleOutRequest $request, VehicleOut $vehiclesOut)
    {
        //
    }

    public function destroy(VehicleOut $vehiclesOut)
    {
        $vehiclesOut->delete();
        return redirect()->route('vehiclesOut.index')->with('success', 'Vehicle Out Deleted Successfully!!');
    }
}
