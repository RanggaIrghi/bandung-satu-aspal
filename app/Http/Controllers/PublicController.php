<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RouteModel;
use Illuminate\Support\Facades\Log;

class PublicController extends Controller
{
    private $colors = [
        '#E91E63', 
        '#6200EA', 
        '#00C853',
        '#FFD600', 
        '#2962FF', 
        '#D50000', 
        '#00BFA5', 
        '#FF6D00', 
        '#AA00FF', 
        '#304FFE', 
    ];

    private function getColorById($id) {
        return $this->colors[$id % count($this->colors)];
    }

    public function getAllRoutes()
    {
        $routes = RouteModel::select('id_rute', 'nama_rute', 'jalur_geojson')->get();

        $data = $routes->map(function ($r) {
            $path = [];
            
            if (!empty($r->jalur_geojson)) {
                $decoded = json_decode($r->jalur_geojson);
                
                if (is_object($decoded) && isset($decoded->coordinates)) {
                    foreach($decoded->coordinates as $coord) {
                        $path[] = [$coord[1], $coord[0]]; 
                    }
                } 
                elseif (is_array($decoded)) {
                    $path = $decoded;
                }
            }

            return [
                'id' => $r->id_rute,
                'name' => $r->nama_rute,
                'color' => $this->getColorById($r->id_rute),
                'path' => $path 
            ];
        });

        return response()->json($data);
    }

    public function getRouteDetail($id)
    {
        $route = RouteModel::with(['transportasi', 'halte'])->find($id);

        if (!$route) return response()->json(['error' => 'Not found'], 404);

        $harga = $route->transportasi->tarif_umum ?? 0; 
        $formattedPrice = ($harga > 0) ? 'Rp ' . number_format($harga, 0, ',', '.') : 'Rp. -';

        return response()->json([
            'id' => $route->id_rute,
            'name' => $route->nama_rute,
            'desc' => $route->deskripsi,
            'transport_type' => $route->transportasi->nama ?? 'Umum',
            'price' => $formattedPrice,
            'color' => $this->getColorById($route->id_rute),
            'stops' => $route->halte->map(function($h) {
                return [
                    'name' => $h->nama_halte,
                    'lat' => (float)$h->latitude,
                    'lng' => (float)$h->longitude
                ];
            })
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        if (!$query) return response()->json([]);

        try {
            $routes = RouteModel::with('transportasi')
                ->where('nama_rute', 'ILIKE', "%{$query}%")
                ->orWhere('deskripsi', 'ILIKE', "%{$query}%")
                ->orWhereHas('transportasi', function($q) use ($query) {
                     $q->where('nama', 'ILIKE', "%{$query}%"); 
                })
                ->get();

            $results = $routes->map(function ($item) {
                $namaTrans = $item->transportasi->nama ?? 'Umum'; 
                $harga = $item->transportasi->harga ?? 0;
                $formattedPrice = ($harga > 0) ? 'Rp ' . number_format($harga, 0, ',', '.') : 'Rp. -';

                $image = asset('img/menu-transport.svg'); 
                if (str_contains(strtolower($namaTrans), 'bus') || str_contains(strtolower($namaTrans), 'damri')) {
                    $image = asset('img/menu-tutorial.svg');
                }

                return [
                    'id' => $item->id_rute,
                    'name' => $item->nama_rute,
                    'desc' => $item->deskripsi,
                    'transport_name' => $namaTrans, 
                    'image' => $image,
                    'price' => $formattedPrice,
                    'color' => $this->getColorById($item->id_rute), 
                ];
            });

            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json([]); 
        }
    }

    public function showRoute($id)
    {
        $title = 'Transportasi | BSD';
        $route = RouteModel::with(['halte', 'transportasi'])->findOrFail($id);

        return view('route_detail', compact('title', 'route'));
    }
}