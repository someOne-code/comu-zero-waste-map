<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Lokasyon extends Model
{
    use HasFactory;

    protected $table = 'lokasyon';
    protected $primaryKey = 'lokasyonID';
    public $timestamps = false;

}
