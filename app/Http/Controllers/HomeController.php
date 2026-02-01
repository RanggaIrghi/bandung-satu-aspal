<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransportasiModel;

class HomeController extends Controller
{
     public function index() {
        return view('index', [
            "title" => 'Bandung Satu Aspal | Home'
        ]);
    }

    public function transportasion() 
    {
        $title = "Transportasi | BSD";
        $transports = TransportasiModel::all(); 

        return view('transportasion', compact('title', 'transports'));
    }

    public function tutorial() 
    {
        $title = "Cara Naik Bus | BSD";
        $steps = [
            [
                'icon' => 'info',
                'title' => 'Cek informasi rute yang akan Anda naiki. Pastikan Anda mempunyai metode pembayaran yang sesuai.',
                'desc' => 'Check the route information that you will be travelling on. Make sure you have a suitable payment method.'
            ],
            [
                'icon' => 'hail',
                'title' => 'Cegat bus agar berhenti. Lakukan pembayaran di dalam bus.',
                'desc' => 'Hail the bus to stop. Make the payment on the bus.'
            ],
            [
                'icon' => 'pay',
                'title' => 'Untuk pembayaran KUE dan QRIS, lakukan saat naik. Untuk pembayaran tunai, tunggu petugas menghampiri atau bayar ke sopir saat akan turun.',
                'desc' => 'For buses that accept emoney card and QRIS, make payment upon boarding. For cash-only buses, pay to the attendant or upon disembarkation.'
            ],
            [
                'icon' => 'exit',
                'title' => 'Saat tujuan sudah dekat, beri tahu petugas atau sopir. Beberapa bus punya pintu keluar yang berbeda.',
                'desc' => 'When the destination is near, inform the attendant or driver. Some buses have different exits and entrances.'
            ],
        ];

        return view('tutorial', compact('title', 'steps'));
    }

    public function recommend()
    {
        $title = "Rekomendasi Ruang Publik | BSD";
        $places = [
            [
                'name' => 'Alun-alun Bandung',
                'image' => 'alun-alun.jpg', // Nanti bisa diganti url real
                'desc_id' => 'Ruang publik paling tersohor dan bersejarah di Bandung dengan Masjid Raya Bandung sebagai landmark utamanya. Tempat ini ramai dikunjungi oleh keluarga dan wisatawan yang bermain atau bersantai di hamparan rumput sintetisnya.',
                'desc_en' => 'Bandung\'s most famous and historic public space with the Bandung Grand Mosque as its main landmark, this place is crowded with families and tourists playing or relaxing on its grassy expanse.'
            ],
            [
                'name' => 'Kiara Artha Park',
                'image' => 'kiara-artha.jpg',
                'desc_id' => 'Taman modern yang menawarkan pertunjukan air mancur menari (dancing fountain) yang memukau di malam hari, serta area luas untuk jogging dan bersepeda.',
                'desc_en' => 'A modern park offering a stunning dancing fountain show at night, as well as a large area for jogging and cycling.'
            ],
            [
                'name' => 'Jalan Braga',
                'image' => 'braga.jpg',
                'desc_id' => 'Kawasan ikonik dengan deretan bangunan bersejarah bergaya Art Deco. Sangat cocok untuk berjalan kaki santai sambil menikmati suasana kota tua dan kafe-kafe estetik.',
                'desc_en' => 'An iconic area with rows of historic Art Deco style buildings. Perfect for a leisurely walk while enjoying the old town atmosphere and aesthetic cafes.'
            ],
            [
                'name' => 'Forest Walk Babakan Siliwangi',
                'image' => 'baksil.jpg',
                'desc_id' => 'Hutan kota yang asri dengan jembatan gantung bagi pejalan kaki, memungkinkan Anda menikmati udara segar di tengah kota tanpa harus pergi jauh ke pegunungan.',
                'desc_en' => 'A lush urban forest with a suspension bridge for pedestrians, allowing you to enjoy fresh air in the middle of the city without having to go far to the mountains.'
            ],
        ];

        return view('recommend', compact('title', 'places'));
    }

    public function regional()
    {
        $title = 'Kawasan Kampus | BSD';
        $campuses = [
            [
                'name' => 'Universitas Komputer Indonesia (UNIKOM)',
                'area' => 'Dipatiukur',
                'desc_id' => 'Kampus modern yang dikenal sebagai "Quality is Our Tradition". Terletak di jantung kawasan Dipatiukur yang sangat strategis, dikelilingi banyak tempat kuliner dan akses angkutan umum yang mudah.',
                'desc_en' => 'A modern university known for "Quality is Our Tradition". Located in the heart of the strategic Dipatiukur area, surrounded by many culinary spots and easy public transport access.'
            ],
            [
                'name' => 'Institut Teknologi Bandung (ITB)',
                'area' => 'Ganesha / Dago',
                'desc_id' => 'Kampus teknik tertua di Indonesia dengan arsitektur ikonik bergaya Indo-Eropa. Kawasan ini sangat asri, penuh dengan pohon rindang, dan menjadi salah satu landmark utama kota Bandung.',
                'desc_en' => 'The oldest engineering institute in Indonesia with iconic Indo-European architecture. This area is very lush, full of shady trees, and is one of the main landmarks of Bandung city.'
            ],
            [
                'name' => 'Universitas Padjadjaran (UNPAD)',
                'area' => 'Dipatiukur',
                'desc_id' => 'Kampus bersejarah di kawasan Dipatiukur (Kampus Iwa Koesoemasoemantri). Menjadi pusat kegiatan mahasiswa di tengah kota dengan suasana akademis yang kental.',
                'desc_en' => 'A historic campus in the Dipatiukur area. Becoming a center of student activities in the middle of the city with a strong academic atmosphere.'
            ],
            [
                'name' => 'Universitas Katolik Parahyangan (UNPAR)',
                'area' => 'Ciumbuleuit',
                'desc_id' => 'Terletak di kawasan Ciumbuleuit yang sejuk (Bandung Utara). Kampus ini memiliki desain arsitektur modern yang menyatu dengan kontur perbukitan Bandung.',
                'desc_en' => 'Located in the cool Ciumbuleuit area (North Bandung). This campus has a modern architectural design that blends with the contours of the Bandung hills.'
            ],
        ];

        return view('regional', compact('title', 'campuses'));
    }
}
