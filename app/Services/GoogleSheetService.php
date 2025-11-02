<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleSheetService
{
    protected $sheetUrl;

    public function __construct()
    {
        // ✅ Replace with your Google Apps Script Web App URL
        $this->sheetUrl = 'https://script.google.com/macros/s/AKfycbxJm5V5GEr16zehCsemcQfDEgR4GuPjEo2_tLnjKS8bp743loTHJzsJW8XopiXiD3QXkw/exec';
    }

    /**
     * Send form data to Google Sheet.
     *
     * @param array $data
     * @return bool
     */
    public function send(array $data): bool
    {
        try {
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post($this->sheetUrl, $data);

            if ($response->successful()) {
                Log::info('✅ Data sent to Google Sheet', ['data' => $data]);
                return true;
            } else {
                Log::warning('⚠️ Google Sheet API failed', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                    'data' => $data
                ]); 
                return false;
            }
        } catch (\Exception $e) {
            Log::error('❌ Google Sheet send failed', [
                'error' => $e->getMessage(),
                'data' => $data
            ]);
            return false;
        }
    }
}
