<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penerbit extends Model
{
        protected $guarded = [];

    public function buku()
    {
        return $this->hasMany(Buku::class);
    }
}
