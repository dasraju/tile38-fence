<?php

namespace App\Services;

use Predis\Client as Predis;

class Tile38Service
{
    private Predis $client;

    public function __construct()
    {
        $this->client = new Predis([
            'scheme' => 'tcp',
            'host'   => config('tile38.host'),
            'port'   => config('tile38.port'),
        ]);

        // If you configured AUTH on Tile38:
        // if (config('tile38.auth')) {
        //     $this->execute('AUTH', [config('tile38.auth')]);
        // }
    }

    /** Low-level: send any Tile38 command */
    public function execute(string $cmd, array $args = [])
    {
        return $this->client->executeRaw(array_merge([strtoupper($cmd)], $args));
    }

    /** Upsert a moving object (delivery man) as a point */
    public function setDriverPoint(string $driverId, float $lat, float $lon, array $fields = []): mixed
    {
        $parts = ['drivers', $driverId];

        // Optional numeric fields for filtering/analytics
        if (!empty($fields)) {
            $parts[] = 'FIELDS';
            foreach ($fields as $k => $v) {
                $parts[] = $k;
                $parts[] = (string)$v;
            }
        }
        $parts[] = 'POINT';
        $parts[] = (string)$lat;
        $parts[] = (string)$lon;

        return $this->execute('SET', $parts);
    }

    /** Store a delivery zone as a GeoJSON polygon (or point+radius) */
    public function setZoneGeoJSON(string $zoneId, array $geojson): mixed
    {
        return $this->execute('SET', ['zones', $zoneId, 'OBJECT', json_encode($geojson)]);
    }

    /** Create a roaming fence (JSETHOOK -> JSON body) */
    public function createRoamingFence(string $hookName, string $callbackUrl, int $radiusMeters): mixed
    {
        // Detect ENTER/EXIT as drivers roam around ZONES (WITHIN)
        // Syntax: JSETHOOK hookName callbackUrl WITHIN zones FENCE ROAM drivers * <meters>
        return $this->execute('JSETHOOK', [
            $hookName,
            $callbackUrl,
            'WITHIN', 'zones',
            'FENCE', 'ROAM', 'drivers', '*', (string)$radiusMeters
        ]);
    }

    /** Delete a hook */
    public function delHook(string $hookName): mixed
    {
        return $this->execute('DELHOOK', [$hookName]);
    }
}

