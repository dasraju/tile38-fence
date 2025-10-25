<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class Tile38WebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Tile38 JSETHOOK sends JSON like:
        // {
        //   "command":"set",
        //   "detect":"enter" | "exit" | "inside" | "outside" | "cross",
        //   "hook":"delivery-zone-events",
        //   "key":"zones",
        //   "time":"2025-01-01T00:00:00Z",
        //   "id":"zone-1",
        //   "object":{...},         // geojson of the zone or point
        //   "nearby":{"key":"drivers","id":"driver-123","point":{"lat":..,"lon":..}}
        // }
        $payload = $request->json()->all();

        // Log + do your business logic:
        Log::info('Tile38 Fence Event', $payload);

        // Example business logic:
        // if (($payload['detect'] ?? null) === 'enter') { ... }
        // if (($payload['detect'] ?? null) === 'exit')  { ... }

        return response()->json(['ok' => true]);
    }
}
