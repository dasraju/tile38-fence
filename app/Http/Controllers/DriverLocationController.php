<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Tile38Service;

class DriverLocationController extends Controller
{
    public function update(string $id, Request $request, Tile38Service $t38)
    {
        $data = $request->validate([
            'lat' => ['required','numeric'],
            'lon' => ['required','numeric'],
        ]);

        $t38->setDriverPoint("driver-$id", (float)$data['lat'], (float)$data['lon']);
        return response()->json(['ok' => true]);
    }
}
