<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class AzureAgentService
{
    protected $endpoint;
    protected $deploymentName;
    protected $apiKey;
    protected $apiVersion;

    public function __construct()
    {
        $this->endpoint = rtrim(env('AZURE_AI_PROJECT_ENDPOINT'), '/');
        $this->deploymentName = env('AZURE_AI_MODEL_DEPLOYMENT_NAME');
        $this->apiKey = env('AZURE_AI_API_KEY');
        $this->apiVersion = env('AZURE_API_VERSION', '2024-05-01-preview');
    }

    protected function url($path)
    {
        return "{$this->endpoint}/openai/{$path}?api-version={$this->apiVersion}";
    }

    // Helper to add timeout and ssl fix to every request
    protected function http()
    {
        return Http::withoutVerifying()->timeout(60)->withHeaders($this->getHeaders());
    }

    public function createCivicAgent()
    {
        $url = $this->url('assistants');
        
        $response = $this->http()->post($url, [
            'model' => $this->deploymentName,
            'name' => "Civic-Utopia-Helper",
            // UPDATED PROMPT HERE
            'instructions' => "You are a friendly Civic Guide. Explain complex government topics simply, like you are talking to a 5-year-old.",
            'tools' => [['type' => 'code_interpreter']], 
        ]);

        if ($response->failed()) {
            Log::error('Agent Create Failed', $response->json());
            throw new Exception("Azure Error: " . $response->body());
        }

        return $response->json()['id'];
    }

    public function createThread()
    {
        $url = $this->url('threads');
        $response = $this->http()->post($url, []);
        return $response->json()['id'];
    }

    public function addMessage($threadId, $content)
    {
        $url = $this->url("threads/{$threadId}/messages");
        $this->http()->post($url, ['role' => 'user', 'content' => $content]);
    }

    public function runAgent($threadId, $agentId)
    {
        $url = $this->url("threads/{$threadId}/runs");
        $response = $this->http()->post($url, ['assistant_id' => $agentId]);
        return $response->json()['id'];
    }

    public function getAgentResponse($threadId, $runId)
    {
        $url = $this->url("threads/{$threadId}/runs/{$runId}");
        
        for ($i = 0; $i < 20; $i++) { // Increased polling attempts
            sleep(1);
            $response = $this->http()->get($url);
            $data = $response->json();
            $status = $data['status'] ?? 'failed';

            if ($status === 'completed') return $this->fetchMessages($threadId);
            if ($status === 'failed') return "AI Failed: " . ($data['last_error']['message'] ?? 'Unknown');
        }
        return "Analysis timed out.";
    }

    protected function fetchMessages($threadId)
    {
        $url = $this->url("threads/{$threadId}/messages");
        $response = $this->http()->get($url);
        $messages = $response->json()['data'] ?? [];

        foreach ($messages as $msg) {
            if ($msg['role'] === 'assistant' && isset($msg['content'][0]['text']['value'])) {
                return $msg['content'][0]['text']['value'];
            }
        }
        return "No response found.";
    }

    protected function getHeaders()
    {
        return ['api-key' => $this->apiKey, 'Content-Type' => 'application/json'];
    }
}