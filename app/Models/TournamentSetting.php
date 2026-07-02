<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TournamentSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'tournament_name', 'description', 'total_prize', 'registration_fee',
        'registration_start_date', 'registration_end_date', 'banner_image',
        'contact_person', 'payment_info'
    ];
}
