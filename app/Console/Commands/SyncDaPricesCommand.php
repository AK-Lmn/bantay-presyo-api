<?php

namespace App\Console\Commands;

use App\Models\Commodity;
use App\Models\Market;
use App\Models\PriceReport;
use App\Models\User;
use App\Services\PriceAnalyticsService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SyncDaPricesCommand extends Command
{
    protected $signature = 'prices:sync-da {file : Path to a CSV file with columns commodity,market,price}';

    protected $description = 'Ingest official DA Bantay Presyo daily market prices from CSV';

    public function handle(PriceAnalyticsService $analytics): int
    {
        $path = (string) $this->argument('file');

        if (! is_readable($path)) {
            $this->error("File not readable: {$path}");

            return self::FAILURE;
        }

        $user = User::firstOrCreate(
            ['email' => 'da-sync@bantaypresyo.local'],
            [
                'name' => 'DA Bantay Presyo Sync',
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => now(),
                'is_admin' => false,
            ]
        );

        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->error("Could not open: {$path}");

            return self::FAILURE;
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            $this->error('Empty CSV file.');

            return self::FAILURE;
        }

        $columns = array_map(fn ($h) => strtolower(trim((string) $h)), $header);
        $cIdx = array_search('commodity', $columns, true);
        $mIdx = array_search('market', $columns, true);
        $pIdx = array_search('price', $columns, true);

        if ($cIdx === false || $mIdx === false || $pIdx === false) {
            fclose($handle);
            $this->error('CSV must contain commodity, market, and price columns.');

            return self::FAILURE;
        }

        $inserted = 0;
        $skipped = 0;

        while (($row = fgetcsv($handle)) !== false) {
            $commodityName = trim((string) ($row[$cIdx] ?? ''));
            $marketName = trim((string) ($row[$mIdx] ?? ''));
            $rawPrice = preg_replace('/[^\d.]/', '', (string) ($row[$pIdx] ?? ''));
            $price = is_numeric($rawPrice) ? (float) $rawPrice : 0.0;

            if ($commodityName === '' || $marketName === '' || $price <= 0) {
                $skipped++;

                continue;
            }

            $commodity = Commodity::whereRaw('LOWER(name) = ?', [strtolower($commodityName)])->first();
            $market = Market::whereRaw('LOWER(name) = ?', [strtolower($marketName)])->first();

            if ($commodity === null || $market === null) {
                $skipped++;

                continue;
            }

            $now = now();
            $evaluation = $analytics->assess($commodity, $price, $now);

            PriceReport::create([
                'commodity_id' => $commodity->id,
                'market_id' => $market->id,
                'user_id' => $user->id,
                'price' => $price,
                'reported_at' => $now,
                'is_flagged' => $evaluation['is_flagged'],
            ]);

            $inserted++;
        }

        fclose($handle);
        PriceAnalyticsService::clearCache();

        $this->info("Synced {$inserted} DA price reports ({$skipped} skipped).");

        return self::SUCCESS;
    }
}
