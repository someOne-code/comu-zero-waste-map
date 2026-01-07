<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Kullanici extends Model
{
    use HasFactory;

    protected $table = 'kullanici';
    protected $primaryKey = 'kullaniciID';
    public $timestamps = false;

}
