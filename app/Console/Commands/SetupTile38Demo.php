<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Tile38Service;

class SetupTile38Demo extends Command
{
    protected $signature = 'tile38:setup-demo';
    protected $description = 'Create a sample zone and roaming fence';

    public function handle(Tile38Service $t38)
    {
        // 1) Example zone (simple square polygon near a point)
        $zoneId = 'zone-1';
        $polygon = [
            'type' => 'Polygon',
            'coordinates' => [[
                [90.3940, 23.7800],
                [90.4040, 23.7800],
                [90.4040, 23.7875],
                [90.3940, 23.7875],
                [90.3940, 23.7800]
            ]]
        ];

        $t38->setZoneGeoJSON($zoneId, $polygon);
        $this->info("Zone $zoneId created");

        // 2) Create roaming fence (3km radius follow for drivers vs zones)
        $callback = 'http://web/api/tile38/webhook'; // 'web' service in docker
        $t38->createRoamingFence('delivery-zone-events', $callback, 3000);
        $this->info("Roaming fence created with hook 'delivery-zone-events' => $callback");

        return self::SUCCESS;
    }
}
