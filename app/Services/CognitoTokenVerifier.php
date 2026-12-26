<?php

namespace App\Services;

use Firebase\JWT\JWK;
use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;

class CognitoTokenVerifier
{
    public function verify(string $token): object
    {
        $config = config('services.cognito');
        $issuer = "https://cognito-idp.{$config['region']}.amazonaws.com/{$config['user_pool_id']}";
        $jwks = Cache::remember(
            "cognito.jwks.{$config['user_pool_id']}",
            now()->addHour(),
            fn(): array => Http::timeout(5)->get("{$issuer}/.well-known/jwks.json")->throw()->json()
        );
        $claims = JWT::decode($token, JWK::parseKeySet($jwks, 'RS256'));

        if (($claims->iss ?? null) !== $issuer
            || ($claims->token_use ?? null) !== 'access'
            || ($claims->client_id ?? null) !== $config['client_id']
            || empty($claims->sub)
        ) {
            throw new UnexpectedValueException('Cognitoトークンが無効です');
        }

        return $claims;
    }
}
