<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ContentSafetyService
{
    protected $endpoint;
    protected $apiKey;
    protected $apiVersion = '2024-02-15-preview'; // Use standard Content Safety version

    public function __construct()
    {
        // We reuse the existing endpoint but point to the /contentsafety path
        // Note: Content Safety is often a separate resource, but if you have a multi-service key it might work.
        // Ideally, add AZURE_CONTENT_SAFETY_ENDPOINT to .env
        $this->endpoint = rtrim(env('AZURE_CONTENT_SAFETY_ENDPOINT', env('AZURE_AI_PROJECT_ENDPOINT')), '/');
        $this->apiKey = env('AZURE_AI_API_KEY');
    }

    /**
     * Returns TRUE if safe, FALSE if toxic
     */
    public function isSafe(string $text): bool
    {
        // If checking image, we would use /image:analyze
        $url = "{$this->endpoint}/contentsafety/text:analyze?api-version={$this->apiVersion}";

        try {
            $response = Http::withHeaders([
                'Ocp-Apim-Subscription-Key' => $this->apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'text' => $text,
                'categories' => ['Hate', 'SelfHarm', 'Sexual', 'Violence'],
                'blocklistNames' => [],
                'haltOnBlocklistHit' => true,
                'outputType' => 'FourSeverityLevels'
            ]);

            if ($response->failed()) {
                Log::error("Content Safety Error: " . $response->body());
                // Fail open or closed? Let's fail open for now but log it.
                return true; 
            }

            $analysis = $response->json();
            
            // Check analysis results
            if (isset($analysis['categoriesAnalysis'])) {
                foreach ($analysis['categoriesAnalysis'] as $result) {
                    // Severity 0-7. Let's block anything >= 2
                    if ($result['severity'] >= 2) {
                        return false; // BLOCKED
                    }
                }
            }
            
            return true; // SAFE

        } catch (\Exception $e) {
            Log::error("Content Safety Exception: " . $e->getMessage());
            return true;
        }
    }
}