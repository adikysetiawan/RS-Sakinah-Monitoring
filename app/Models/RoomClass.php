<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomClass extends Model
{
    // Relasi: Satu Kelas punya Banyak Bed
public function beds()
{
    return $this->hasMany(Bed::class);
}
}
