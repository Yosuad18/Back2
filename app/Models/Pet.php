<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model
{
    use HasFactory;

    protected $fillable =[
        'nombre',
        'edad',
        'imagen_url',
        'imagen_public_id',
        'shop_id',
    ];

    protected $guarded = [
        'urlFoto',
    ];
    
    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    /**
     * Relación 1 a Muchos: Una mascota puede pertenecer a muchas personas (dueños)
     */
    public function people()
    {
        // (ModeloRelacionado, llave_foranea_en_people, llave_primaria_en_pets)
        return $this->hasMany(Person::class);
    }
}