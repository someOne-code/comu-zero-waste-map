<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class AtikKutusuBildirim extends Model
{
    use HasFactory;

    protected $table = 'atikkutusubildirim';
    protected $primaryKey = 'atikKutusuBildirimID';
    public $timestamps = false;

}
