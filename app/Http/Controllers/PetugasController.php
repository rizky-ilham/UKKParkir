<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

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
    Transaksi::find($id)->update([
        'status' => 'DONE'
    ]);

    return back();
    }
}

