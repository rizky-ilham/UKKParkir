<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use App\Models\Transaksi;

class MqttListen extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen MQTT Broker';

    public function handle()
    {

        $server   = 'broker.hivemq.com';
        $port     =  1883;
        $clientId = 'laravel-smart-' . uniqid();

        $mqtt = new MqttClient($server, $port, $clientId);

        $settings = new ConnectionSettings();

        $this->info("Connecting MQTT...");
        $mqtt->connect($settings, true);
        $this->info("MQTT Connected. Listening...");

        /*
        ================= ENTRY =================
        */

        $mqtt->subscribe('parking/rizky/entry/rfid', function ($topic, $message) use ($mqtt) {

            // decode JSON dari MQTT
            $data = json_decode($message, true);

            if (!$data || !isset($data['rfid'])) {
                echo $data;
                echo "RFID tidak valid\n";
                return;
            }

            $card = trim($data['rfid']);

            echo "ENTRY RFID: $card\n";

            $cek = Transaksi::where('card_id', $card)
                ->where('status', 'IN')
                ->first();

            if (!$cek) {

                Transaksi::create([
                    'card_id' => $card,
                    'checkin_time' => now(),
                    'status' => 'IN'
                ]);

                echo "CHECK-IN BERHASIL\n";

                // LCD Welcome
                $mqtt->publish('parking/rizky/lcd', 'Selamat Datang Silakan Masuk', 0);

                // OPEN SERVO ENTRY
                $mqtt->publish('parking/rizky/entry/servo', 'open', 0);

                sleep(3);

                // CLOSE SERVO
                $mqtt->publish('parking/rizky/entry/servo', 'close', 0);

            } else {

                echo "Kendaraan sudah parkir\n";
            }

        }, 0);


        /*
        ================= EXIT =================
        */

        $mqtt->subscribe('parking/rizky/exit/rfid', function ($topic, $message) use ($mqtt) {

            $data = json_decode($message, true);

            if (!$data || !isset($data['rfid'])) {
                echo "RFID tidak valid\n";
                return;
            }

            $card = trim($data['rfid']);

            echo "EXIT RFID: $card\n";

            $transaksi = Transaksi::where('card_id', $card)
                ->where('status', 'IN')
                ->latest('id')
                ->first();

            if ($transaksi) {

                $seconds = $transaksi->checkin_time->diffInSeconds(now());

                $minutes = ceil($seconds / 60);
                if ($minutes <= 0) $minutes = 1;

                $fee = $minutes * 2000;

                $transaksi->update([
                    'checkout_time' => now(),
                    'duration' => $minutes,
                    'fee' => $fee,
                    'status' => 'OUT'
                ]);

                echo "CHECK-OUT BERHASIL\n";
                echo "Durasi : $minutes menit\n";
                echo "Biaya : Rp $fee\n";

                // tampilkan biaya di LCD
                $mqtt->publish('parking/rizky/lcd', "Total Biaya: Rp $fee", 0);

            } else {

                echo "DATA TIDAK DITEMUKAN ATAU SUDAH OUT\n";
            }

        }, 0);

        $mqtt->loop(true);
    }
}