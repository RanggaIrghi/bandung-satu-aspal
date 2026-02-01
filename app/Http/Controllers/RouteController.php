<?php

namespace App\Http\Controllers;

use App\Models\RouteModel;
use App\Models\HalteModel;
use Illuminate\Http\Request;
use App\Models\TransportasiModel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class RouteController extends Controller
{
    public function index(Request $request) {
        $query = RouteModel::with(['transportasi', 'halte'])->withCount('halte')->latest();

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where('nama_rute', 'ILIKE', "%{$search}%")
                ->orWhereHas('transportasi', function($q) use ($search) {
                    $q->where('nama', 'ILIKE', "%{$search}%"); 
                });
        }
        
        $dataRute = $query->get();

        $transportasiTersedia = TransportasiModel::doesntHave('rute')->get();


        return view('auth/route', [
            "title" => "Manajemen Rute",
            "dataRute" => $dataRute,
            "transportasiTersedia" => $transportasiTersedia 
        ]);
    }

    public function store(Request $request) {
        $request->validate([
            'id_transportasi' => 'required|exists:transportasi,id_transportasi',
            'nama_rute' => 'required|string|max:100',
            'jalur_geojson' => 'required|string',
            'deskripsi' => 'required|string',
            'data_halte' => 'nullable|json',
        ]);

        DB::transaction(function () use ($request) {
            $kodeOtomatis = 'RUTE-' . strtoupper(Str::random(5));

            $rute = RouteModel::create([
                
                'id_transportasi' => $request->id_transportasi, 
                'nama_rute'       => $request->nama_rute,
                'jalur_geojson'   => $request->jalur_geojson,
                'deskripsi'   => $request->deskripsi,
                'created_by'      => Auth::id(),
                'updated_by'      => Auth::id(),
            ]);

            if($request->has('data_halte') && $request->data_halte) {
                $listHalte = json_decode($request->data_halte, true);

                if(is_array($listHalte)) {
                    foreach($listHalte as $index => $item) {
                        HalteModel::create([
                            'id_rute'    => $rute->id_rute,
                            'nama_halte' => $item['nama'],
                            'latitude'   => $item['lat'],
                            'longitude'  => $item['lng'],
                            'urutan'     => $index + 1,
                        ]);
                    }
                }
            }
        });

        return redirect('/route')->with('success', 'Rute dan Halte Berhasil disimpan');
    }

    public function update(Request $request, $id) {
        $request->validate([
            'id_transportasi' => 'required|exists:transportasi,id_transportasi',
            'nama_rute'       => 'required|string|max:100',
            'jalur_geojson'   => 'required',
            'deskripsi'   => 'required|string',
            'data_halte'      => 'nullable|json',
        ]);

        DB::transaction(function () use ($request, $id) {
            
            $rute = RouteModel::findOrFail($id);
            
            $rute->update([
                'id_transportasi' => $request->id_transportasi,
                'nama_rute'       => $request->nama_rute,
                'jalur_geojson'   => $request->jalur_geojson,
                'deskripsi'   => $request->deskripsi,
                'updated_by'      => Auth::id(),
            ]);

            HalteModel::where('id_rute', $id)->delete();

            if($request->has('data_halte') && $request->data_halte) {
                $listHalte = json_decode($request->data_halte, true);

                if(is_array($listHalte)) {
                    foreach($listHalte as $index => $item) {
                        HalteModel::create([
                            'id_rute'    => $id,
                            'nama_halte' => $item['nama'],
                            'latitude'   => $item['lat'],
                            'longitude'  => $item['lng'], 
                            'urutan'     => $index + 1,
                        ]);
                    }
                }
            }
        });

        return redirect('/route')->with('success', 'Perubahan Rute berhasil disimpan!');
    }

    public function destroy($id) {
        $rute = RouteModel::findOrFail($id);

        $rute->delete();

        return redirect('/route')->with('success', 'Data Rute dan Halte berhasil dihapus.');
    }
}
