<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    // This property explicitly allows these columns to be filled
    protected $fillable = [
        'user_id',
        'trajet_id',
        'payment_method',
        'status'
    ];

    // RELATIONSHIPS (Optional but good to have)
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function trajet()
    {
        return $this->belongsTo(Trajet::class);
    }
}