<?php

namespace App\Services;

use App\Models\Currency;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class DataService
{
    /**
     * @throws ConnectionException
     */
    public function getDailyData()
    {
        $todaysDate = date('Y-m-d');

        try {
            $todaysData = Http::get('https://api.frankfurter.dev/v2/rates?providers=ecb&base=GBP&from=' . $todaysDate . '&to=' . $todaysDate);
            if ($todaysData->successful()) {
                $rates = collect($todaysData->json())->map(fn($item) => [
                    'date' => $item['date'],
                    'base' => $item['base'],
                    'quote' => $item['quote'],
                    'rate' => $item['rate'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ])->toArray();

                DB::table('pairs')->insertOrIgnore($rates);

                return $todaysData->json();
            } else {
                return [];
            }
        } catch (ConnectionException $e) {
            return $e;
        }
    }

    public function getCurrencies(): Collection
    {
        return Currency::all();
    }
}
