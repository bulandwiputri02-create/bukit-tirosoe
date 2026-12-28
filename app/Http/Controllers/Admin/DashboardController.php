<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wahana;
use App\Models\Fasilitas;
use App\Models\AreaCamping;
use App\Models\Tenda;
use App\Models\GaleriWisata;
use App\Models\Reservasi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalWahana = Wahana::count();
        $totalFasilitas = Fasilitas::count();
        $totalAreaCamping = AreaCamping::count();
        $totalTenda = Tenda::count();
        $totalGaleri = GaleriWisata::count();
        $totalReservasi = Reservasi::count();

        return view('admin.dashboard', compact(
            'totalWahana',
            'totalFasilitas',
            'totalAreaCamping',
            'totalTenda',
            'totalGaleri',
            'totalReservasi'
        ));
    }
}
