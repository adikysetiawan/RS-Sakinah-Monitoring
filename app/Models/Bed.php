<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bed extends Model
{

    protected $fillable = ['room_class_id','bed_number','status','patient_name'];
    // Relasi: Satu Bed milik Satu Kelas
public function roomClass()
{
    return $this->belongsTo(RoomClass::class);
}
}
