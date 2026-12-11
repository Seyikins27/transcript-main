<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class Api
{
    protected string $url = 'https://hrm.babcock.edu.ng/api';
    protected ?string $token = null;

    public function __construct()
    {
        try {
            $this->token = app(BucommsService::class)->getToken();
        } catch (Exception) {
            $this->token = null;
        }
    }

    public function auth_post($url, $data)
    {
        try {
            $client = Http::acceptJson()->timeout((int) config('services.bucomms.timeout', 15));
            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            return $client->post($url, is_array($data) ? $data : [])->body();
        } catch (Exception $e) {
            return json_encode([
                'status' => false,
                'message' => 'Error posting to resource: ' . $e->getMessage(),
            ]);
        }
    }

    public function auth_get($url)
    {
        try {
            $client = Http::acceptJson()->timeout((int) config('services.bucomms.timeout', 15));
            if ($this->token) {
                $client = $client->withToken($this->token);
            }

            return $client->get($url)->body();
        } catch (Exception $e) {
            return json_encode([
                'status' => false,
                'message' => 'Error fetching from resource: ' . $e->getMessage(),
            ]);
        }
    }
}
