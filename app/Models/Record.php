<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    use HasFactory;

        use HasFactory;

    protected $fillable =[
        'ganadas',
        'perdidas',
        'figther_id',
    ];

    public function figther()
    {
        return $this->belongsTo(Figther::class);
    }
}
