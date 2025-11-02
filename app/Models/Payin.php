<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payin extends Model
{
    use HasFactory;

    public function crypto()
    {
    	return $this->belongsTo(Crypto::class);
    }
}
