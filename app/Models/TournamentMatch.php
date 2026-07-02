<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TournamentMatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_a_id', 'team_b_id', 'match_date', 'match_time', 'round', 'status',
        'winner_team_id', 'team_a_score', 'team_b_score',
        'bukti_match', 'temp_winner_team_id', 'temp_team_a_score', 'temp_team_b_score', 'report_status'
    ];

    public function teamA()
    {
        return $this->belongsTo(Team::class, 'team_a_id');
    }

    public function teamB()
    {
        return $this->belongsTo(Team::class, 'team_b_id');
    }

    public function winner()
    {
        return $this->belongsTo(Team::class, 'winner_team_id');
    }

    public function tempWinner()
    {
        return $this->belongsTo(Team::class, 'temp_winner_team_id');
    }
}
