<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Figther extends Model
{
    use HasFactory;

    protected $fillable =[
        'nombre',
        'categoria',
        'imagen_url',
        'imagen_public_id',
        'country_id',
    ];

    protected $guarded = [
        'urlFoto',
    ];
    
    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function records()
    {
        return $this->hasMany(Record::class);
    }
}
