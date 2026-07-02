<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_id', 'sender_name', 'payment_method', 'amount', 'proof_image', 'status', 'admin_note'
    ];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
