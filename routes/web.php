<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\TvDisplay;
use Livewire\Volt\Volt;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Bed;
use App\Models\RoomClass;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tv', TvDisplay::class)->name('tv.display');

// Auth pages (Breeze + Volt)
Volt::route('/login', 'pages.auth.login')->name('login');

// Dashboard (protected)
Route::view('/dashboard', 'dashboard')->middleware(['auth'])->name('dashboard');

Route::post('/logout', function () { Auth::logout(); request()->session()->invalidate(); request()->session()->regenerateToken(); return redirect()->route('login'); })->name('logout');

// Beds CRUD (simple, handled on dashboard)
Route::middleware(['auth'])->group(function () {
    Route::post('/beds', function (Request $request) {
        $data = $request->validate([
            'room_class_id' => ['required','exists:room_classes,id'],
            'bed_number'    => ['required','string','max:255','unique:beds,bed_number'],
            'status'        => ['required','in:kosong,terisi'],
            'patient_name'  => ['nullable','string','max:255'],
        ]);
        Bed::create($data);
        return redirect()->route('dashboard');
    })->name('beds.store');

    Route::put('/beds/{bed}', function (Request $request, Bed $bed) {
        $data = $request->validate([
            'room_class_id' => ['required','exists:room_classes,id'],
            'bed_number'    => ['required','string','max:255','unique:beds,bed_number,'.$bed->id],
            'status'        => ['required','in:kosong,terisi'],
            'patient_name'  => ['nullable','string','max:255'],
        ]);
        $bed->update($data);
        return redirect()->route('dashboard');
    })->name('beds.update');

    Route::delete('/beds/{bed}', function (Bed $bed) {
        $bed->delete();
        return redirect()->route('dashboard');
    })->name('beds.destroy');
});