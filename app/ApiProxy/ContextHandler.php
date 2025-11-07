<?php
declare(strict_types=1);

namespace App\ApiProxy;

use App\Platform1\AuthService;
use App\Platform1\Client;
use Illuminate\Support\Facades\Cache;

class ContextHandler
{
    public function setupContext(object $info): self
    {
        switch ($info->backend) {
            case 'platform1':
                return $this->setupPlatform1($info);

            default:
                throw new \Exception('Unable to setup context');
        }
    }

    public function setupPlatform1(object $info): self
    {
        $key = "accesstoken:platform1:{$info->account}";
        $auth = resolve(AuthService::class);
        $token = Cache::get($key);
        if ($token === null) {
            $accessToken = $auth->getAccessToken($info->account);
            if ($accessToken === null) {
                throw new \Exception('Unable to fetch access token for Platform 1');
            }
            Cache::put($key . ":dummy", $accessToken->accessToken, 0);
            $token = $accessToken->accessToken;
        }
        $client = resolve(Client::class);
        $client->setAccessToken($token);
        return $this;
    }
}
