<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\Pair;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DataService
{
    /**
     * @throws ConnectionException
     */
    public function getDailyData($base): ConnectionException|\Exception|array
    {
        $todaysDate = Carbon::parse(date('Y-m-d'));
        $fromDate = Carbon::parse($todaysDate)->subWeek();

        try {
            $todaysData = Http::get('https://api.frankfurter.dev/v2/rates?providers=ecb&base='.$base.'&from='.$fromDate->toDateString().'&to='.$todaysDate->toDateString());
            if ($todaysData->successful()) {
                $rates = collect($todaysData->json())->map(fn ($item) => [
                    'date' => $item['date'],
                    'base' => $item['base'],
                    'quote' => $item['quote'],
                    'rate' => $item['rate'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                DB::table('pairs')->insertOrIgnore($rates->all());

                $ratesWithDiff = $rates->map(function ($item) {
                    $item['diff'] = $this->getComparison(
                        $item['base'],
                        $item['quote'],
                    );

                    return $item;
                });

                $latestDate = $ratesWithDiff->max('date');
                $latestRates = $ratesWithDiff->where('date', $latestDate)
                    ->values();

                return $latestRates->toArray();
            } else {
                return [];
            }
        } catch (ConnectionException $e) {
            return $e;
        }
    }

    public function getComparison($base, $quote): float
    {
        $comparisonPairs = Pair::where('base', $base)->where('quote', $quote)
            ->orderByDesc('date')->limit(2)->get();

        return round((($comparisonPairs[0]['rate'] /
                    $comparisonPairs[1]['rate']) * 100) - 100, 2);
    }

    public function getCurrencies(): Collection
    {
        return Currency::all();
    }
}
