<?php

namespace App\Console\Commands;

use App\Models\Device;
use App\Models\Position;
use Illuminate\Console\Command;
use App\Events\DeviceLocationUpdated;

class GpsUdpServer extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:gps-udp-server';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'UDP server for GPS device simulation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $socket = stream_socket_server(
            "udp://0.0.0.0:5055",
            $errno,
            $errstr,
            STREAM_SERVER_BIND
        );

        if (!$socket) {
            $this->error("Failed to create socket: $errstr ($errno)");
            return;
        }

        $this->info("Starting GPS UDP server on port 5055...");

        while (true) {
            $data = @stream_socket_recvfrom($socket, 1024, 0, $peer);

            if ($data) {
                $this->process($data);
            }

            // Optional: short sleep to reduce CPU usage
            usleep(100000); // 0.1 sec
        }
    }

    protected function process($data)
    {
        $this->info("Received: " . trim($data));
        
        [$imei, $lat, $lng, $speed] = explode(',', trim($data));

        $device = Device::firstOrCreate(
            ['imei' => $imei],
            ['name' => 'Vehicle ' . $imei]
        );

        Position::create([
            'device_id' => $device->id,
            'lat' => $lat,
            'lng' => $lng,
            'speed' => $speed,
            'device_time' => now()
        ]);

        event(new DeviceLocationUpdated($imei, $lat, $lng));

        // Redis Cache
        // Cache::put("device_last_{$imei}", [
        //     'lat' => $lat,
        //     'lng' => $lng,
        //     'speed' => $speed
        // ], 60);

        // Cache::put("device_online_{$imei}", true, 120);
    }
}
