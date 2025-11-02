<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;

    public function cryptos()
	{
	    return $this->belongsToMany(Crypto::class, 'crypto_recipient', 'recipient_id', 'crypto_id');
	}

}
