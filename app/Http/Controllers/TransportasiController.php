<?php

namespace App\Http\Controllers;

use App\Models\TransportasiModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransportasiController extends Controller
{
    public function index(Request $request) {
        $query = TransportasiModel::latest();

        if($request->has('search') && $request->search != '') {
            $search = $request->search;
            
            $query->where(function($q) use ($search) {
                $q->where('nama', 'ILIKE', '%' . $search . '%')->orWhere('kode_warna', 'ILIKE', '%' . $search . '%');
            });
        }

        $dataTransportasi = $query->get();

        return view('auth/transport', [
            "title" => "Manajemen Transportasi",
            "dataTransportasi" => $dataTransportasi,
        ]);
    }

    public function store(Request $request) {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'kode_warna' => 'required|string|max:30',
            'jam_operasional' => 'required|string|max:30',
            'pembayaran' => 'required|string|max:100',
            'tarif_umum' => 'required|numeric',
            'tarif_khusus' => 'required|numeric',
            'tipe' => 'required|in:Angkot,Bus'
        ]);

        $validatedData['created_by'] = Auth::id();
        $validatedData['updated_by'] = null;
        

        TransportasiModel::create($validatedData);

        return redirect('/transport')->with('success', 'Data Berhasil Ditambah');
    }

    public function update(Request $request, $id) {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:50',
            'kode_warna' => 'required|string|max:30',
            'jam_operasional' => 'required|string|max:30',
            'pembayaran' => 'required|string|max:100',
            'tarif_umum' => 'required|numeric',
            'tarif_khusus' => 'required|numeric',
            'tipe' => 'required|in:Angkot, Bus'
        ]);

        $transport = TransportasiModel::findOrFail($id);

        $transport->update($validatedData);

        return redirect('/transport')->with('success', 'Data Berhasil Ditambah');
    }

    public function destroy($id) {
        TransportasiModel::destroy($id);

        return redirect('/transport')->with('success', 'Data Berhasil Dihapus');
    }
}
