<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;
use App\Models\Transaksi;

class MqttListen extends Command
{
    protected $signature = 'mqtt:listen';
    protected $description = 'Listen MQTT HiveMQ';

    public function handle()
    {
        $server   = '83bb60eecf0c48b687e94b9e621d8972.s1.eu.hivemq.cloud';
        $port     =  8883;
        $username = 'TestApi';
        $password = 'Bandung123_';
        $clientId = 'laravel-smart-' . uniqid();

        $mqtt = new MqttClient($server, $port, $clientId);

        $connectionSettings = (new ConnectionSettings)
            ->setUsername($username)
            ->setPassword($password)
            ->setUseTls(true)
            ->setKeepAliveInterval(60);

        $this->info("Connecting to HiveMQ...");
        $mqtt->connect($connectionSettings, true);
        $this->info("Connected. Listening...");

        /*
        ======================================
        ENTRY RFID
        ======================================
        */
        $mqtt->subscribe('parking/rizky/entry/rfid', function ($topic, $message) use ($mqtt) {

            $card = trim($message);
            echo "ENTRY: [$card]\n";

            if (!$card) {
                echo "CARD ID KOSONG\n";
                return;
            }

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

                // LCD
                $mqtt->publish('parking/rizky/lcd', 'Selamat Datang Silakan Masuk', 0);

                // Servo OPEN
                $mqtt->publish('parking/rizky/entry/servo', 'open', 0);

                sleep(3);

                // Servo CLOSE
                $mqtt->publish('parking/rizky/entry/servo', 'close', 0);

            } else {
                echo "KENDARAAN SUDAH PARKIR\n";
            }

        }, 0);

        /*
        ======================================
        EXIT RFID (PAKAI MENIT)
        ======================================
        */
        $mqtt->subscribe('parking/rizky/exit/rfid', function ($topic, $message) use ($mqtt) {

            $card = trim($message);
            echo "EXIT: [$card]\n";

            if (!$card) {
                echo "CARD ID KOSONG\n";
                return;
            }

            $transaksi = Transaksi::where('card_id', $card)
                ->where('status', 'IN')
                ->latest('id')
                ->first();

            if ($transaksi) {

                $checkin = $transaksi->checkin_time;
                $now = now();

                $seconds = $checkin->diffInSeconds($now);
                $minutes = ceil($seconds / 60);
                if ($minutes <= 0) $minutes = 1;

                $fee = $minutes * 2000;

                $transaksi->update([
                    'checkout_time' => $now,
                    'duration' => $minutes,
                    'fee' => $fee,
                    'status' => 'OUT'
                ]);

                echo "CHECK-OUT BERHASIL\n";
                echo "Durasi: $minutes menit\n";
                echo "Biaya: Rp $fee\n";

                // LCD tampilkan total biaya
                $mqtt->publish('parking/rizky/lcd', "Total Biaya: Rp$fee", 0);

                // Servo OPEN
                $mqtt->publish('parking/rizky/exit/servo', 'open', 0);

                sleep(3);

                // LCD terima kasih
                $mqtt->publish('parking/rizky/lcd', "Terima Kasih Selamat Jalan", 0);

                sleep(2);

                // Servo CLOSE
                $mqtt->publish('parking/rizky/exit/servo', 'close', 0);

            } else {
                echo "DATA TIDAK DITEMUKAN / SUDAH OUT\n";
            }

        }, 0);

        $mqtt->loop(true);
    }
}