<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteModel;
use App\Models\TransportasiModel;
use App\Models\HalteModel;

class DashboardController extends Controller
{
    public function index()
    {
        $totalRute = RouteModel::count();
        $totalHalte = HalteModel::count();
        
        $totalAngkot = TransportasiModel::where('tipe', 'ILIKE', '%Angkot%')->count();
        $totalBus    = TransportasiModel::where('tipe', 'ILIKE', '%Bus%')->count();

        $transportasiTersedia = TransportasiModel::doesntHave('rute')->count();

        $topRute = RouteModel::withCount('halte')->orderByDesc('halte_count')->take(5)->get();

        return view('auth/dashboard', [
            'title' => 'Dashboard',
            'totalRute' => $totalRute,
            'totalHalte' => $totalHalte,
            'totalAngkot' => $totalAngkot,
            'totalBus'    => $totalBus,
            'transportasiTersedia' => $transportasiTersedia,
            'pieLabels' => ['Angkot', 'Bus', 'Belum Ada Rute'],
            'pieData'   => [$totalAngkot, $totalBus, $transportasiTersedia],

            'barLabels' => $topRute->pluck('nama_rute')->toArray(),
            'barData'   => $topRute->pluck('halte_count')->toArray()
        ]);
    }
}