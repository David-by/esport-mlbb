<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tournament_matches', function (Blueprint $table) {
            $table->string('bukti_match')->nullable()->after('team_b_score');
            $table->unsignedBigInteger('temp_winner_team_id')->nullable()->after('bukti_match');
            $table->integer('temp_team_a_score')->nullable()->after('temp_winner_team_id');
            $table->integer('temp_team_b_score')->nullable()->after('temp_team_a_score');
            $table->string('report_status')->default('Belum Dilaporkan')->after('temp_team_b_score');

            $table->foreign('temp_winner_team_id')->references('id')->on('teams')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tournament_matches', function (Blueprint $table) {
            $table->dropForeign(['temp_winner_team_id']);
            $table->dropColumn([
                'bukti_match',
                'temp_winner_team_id',
                'temp_team_a_score',
                'temp_team_b_score',
                'report_status'
            ]);
        });
    }
};
