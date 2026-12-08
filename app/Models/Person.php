<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Person extends Model
{
    use HasFactory;

    protected $fillable =[
        'nombre',
        'apellido',
        'pet_id',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class);
    }
}