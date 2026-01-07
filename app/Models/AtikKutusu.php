<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AtikKutusu extends Model
{
    use HasFactory;

    protected $table = 'atikkutusu';
    protected $primaryKey = 'atikKutusuID';
    public $timestamps = false;

}
