<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $exists = DB::table('markets')
            ->whereRaw('LOWER(name) = ?', ['selected ncr wet markets'])
            ->exists();

        if (! $exists) {
            DB::table('markets')->insert([
                'name' => 'Selected NCR wet markets',
                'city' => 'Metro Manila',
                'region' => 'NCR',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $market = DB::table('markets')
            ->whereRaw('LOWER(name) = ?', ['selected ncr wet markets'])
            ->first();

        if ($market !== null && ! DB::table('price_reports')->where('market_id', $market->id)->exists()) {
            DB::table('markets')->where('id', $market->id)->delete();
        }
    }
};
