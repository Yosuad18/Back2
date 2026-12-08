<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;

    protected $fillable =[
        'pais',
        'ciudad',
    ];

    public function figthers()
    {
        return $this->hasMany(Figther::class);
    }
}
