<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanBuku extends Model
{
    protected $fillable = ['kode_buku', 'pengulas', 'ulasan', 'referensi_url'];
}
