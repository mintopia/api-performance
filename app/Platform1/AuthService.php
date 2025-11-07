<?php
declare(strict_types=1);
namespace App\Platform1;

use Illuminate\Support\Facades\Http;

class AuthService
{
    protected string $userAgent;

    public function __construct(protected string $baseUri)
    {
        $this->userAgent = config('app.name') . ' ' . config('app.env');
    }

    public function getAccessToken(string $account): ?object
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'User-Agent' => $this->userAgent,
        ])->baseUrl($this->baseUri)->get('');
        if ($response->failed()) {
            return null;
        }
        $data = json_decode($response->getBody()->getContents());
        return (object)[
            'accessToken' => 'foobar123',
            'expires_in' => 3600,
        ];
    }
}
