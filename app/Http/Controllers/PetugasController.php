<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;

class PetugasController extends Controller
{

    public function index()
    {
        $in = Transaksi::where('status','IN')->get();
        $out = Transaksi::where('status','OUT')->get();
        $done = Transaksi::where('status','DONE')->get();

        return view('petugas', compact('in','out','done'));
    }


    public function selesai($id)
    {

        $transaksi = Transaksi::find($id);

        if (!$transaksi || $transaksi->status != 'OUT') {
            return back()->with('error','Data tidak valid');
        }

        $transaksi->update([
            'status' => 'DONE'
        ]);

        $server   = 'broker.hivemq.com';
        $port     = 1883;
        $clientId = 'laravel-web-' . uniqid();

        $mqtt = new MqttClient($server, $port, $clientId);

        $settings = new ConnectionSettings();

        $mqtt->connect($settings, true);

        // OPEN SERVO EXIT
        $mqtt->publish('parking/rizky/exit/servo','open',0);

        // LCD
        $mqtt->publish('parking/rizky/lcd','Terima Kasih Selamat Jalan',0);

        sleep(3);

        // CLOSE SERVO
        $mqtt->publish('parking/rizky/exit/servo','close',0);

        $mqtt->disconnect();

        return redirect('/petugas');

    }
    public function struk($id)
    {
        $data = Transaksi::findOrFail($id);

        // validasi biar gak ngawur
        if ($data->status != 'DONE') {
            return back()->with('error','Struk hanya untuk transaksi selesai');
        }

        return view('struk', compact('data'));
    }
}