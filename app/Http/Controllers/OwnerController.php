<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
   public function index(Request $request)
    {
        $query = Transaksi::where('status','DONE');

        // FILTER TANGGAL
        if ($request->awal && $request->akhir) {
            $query->whereBetween('checkin_time', [
                $request->awal . ' 00:00:00',
                $request->akhir . ' 23:59:59'
            ]);
        }

        $data = $query->latest()->get();

        return view('owner', compact('data'));
    }

    // EXPORT EXCEL
    public function export(Request $request)
    {
        $query = Transaksi::where('status','DONE');

        if ($request->awal && $request->akhir) {
            $query->whereBetween('checkin_time', [
                $request->awal . ' 00:00:00',
                $request->akhir . ' 23:59:59'
            ]);
        }

        $data = $query->get();

        $filename = "laporan-parkir.xls";

        return response()->view('owner_excel', compact('data'))
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', "attachment; filename=$filename");
    }
}