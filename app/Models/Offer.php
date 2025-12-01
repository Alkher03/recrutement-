<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    
    protected $table = 'offers';

    // Champs remplissables
    protected $fillable = [
        'title',
        'type',
        'description',
        'location',
    ];
}
