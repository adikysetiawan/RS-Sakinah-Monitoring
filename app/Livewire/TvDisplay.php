<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\RoomClass;
use App\Models\Setting;

class TvDisplay extends Component
{
    // Fitur Auto Refresh setiap 5 detik (Magic-nya Livewire)
    public function render()
{
    // 1. Ambil data per Kelas
    $rooms = RoomClass::withCount([
        'beds as total_capacity',
        'beds as available_beds' => function ($query) {
            $query->where('status', 'kosong');
        }
    ])->get();

    // 2. Hitung Ringkasan (Summary) untuk Kotak Atas
    // Kita hitung manual dari data bed yang ada di database
    $totalBeds = \App\Models\Bed::count();
    $totalAvailable = \App\Models\Bed::where('status', 'kosong')->count();
    $totalOccupied = \App\Models\Bed::where('status', 'terisi')->count();
    
    // Hitung persentase hunian (Occupancy Rate)
    $occupancyRate = $totalBeds > 0 ? round(($totalOccupied / $totalBeds) * 100) : 0;

    // 3. Ambil Running Text
    $runningText = Setting::where('key', 'running_text')->value('value');

    return view('livewire.tv-display', [
        'rooms' => $rooms,
        'summary' => [
            'total' => $totalBeds,
            'available' => $totalAvailable,
            'occupied' => $totalOccupied,
            'rate' => $occupancyRate
        ],
        'runningText' => $runningText
    ])->layout('layouts.tv');
}
}