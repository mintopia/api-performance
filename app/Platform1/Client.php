<?php
declare(strict_types=1);
namespace App\Platform1;

use Illuminate\Support\Facades\Http;

class Client
{
    protected ?string $accessToken = null;
    protected string $userAgent;

    public function __construct(protected string $baseUri)
    {
        $this->userAgent = config('app.name') . ' ' . config('app.env');
    }

    public function setAccessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }

    protected function makeRequest(string $method, string $path = '/', array $options = []): ?object
    {
        if ($this->accessToken === null) {
            throw new \Exception('Access token not set');
        }

        $options = array_merge([
            'headers' => [
                'Authorization' => "Bearer {$this->accessToken}",
                'Accept' => 'application/json',
                'User-Agent' => $this->userAgent,
            ],
            'base_uri' => $this->baseUri,
        ], $options);

        $response = Http::withHeaders([
        ])->send($method, $path, $options);
        if ($response->failed()) {
            return null;
        }
        return json_decode($response->getBody()->getContents());
    }

    public function get(string $url, array $query = []): ?object
    {
        return $this->makeRequest('GET', $url, [
            'query' => $query,
        ]);
    }

    public function post(string $url, array $data = []): ?object
    {
        return $this->makeRequest('POST', $url, [
            'json' => $data,
        ]);
    }

    public function put(string $url, array $data = []): ?object
    {
        return $this->makeRequest('PUT', $url, [
            'json' => $data,
        ]);
    }

    public function patch(string $url, array $data = []): ?object
    {
        return $this->makeRequest('PATCH', $url, [
            'json' => $data,
        ]);
    }

    public function delete(string $url, array $data = []): ?object
    {
        return $this->makeRequest('DELETE', $url, [
            'json' => $data,
        ]);
    }
}
