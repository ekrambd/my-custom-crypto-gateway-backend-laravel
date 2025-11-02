<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Crypto extends Model
{
    use HasFactory;

    public function payins()
    {
    	return $this->hasMany(Payin::class);
    }

    public function payouts()
    {
    	return $this->hasMany(Payout::class);
    }

    public function recipients()
	{
	    return $this->belongsToMany(Recipient::class, 'crypto_recipient', 'crypto_id', 'recipient_id');
	}


}
