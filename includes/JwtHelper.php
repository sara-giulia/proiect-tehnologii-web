<?php

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper {

    public static function generateToken(int $user_id, string $email, string $username = ''): string {
        $now = time();
        $payload = [
            'iss'      => JwtConfig::ISSUER,
            'iat'      => $now,
            'exp'      => $now + JwtConfig::EXPIRATION,
            'user_id'  => $user_id,
            'email'    => $email,
            'username' => $username,
        ];
        return JWT::encode($payload, JwtConfig::SECRET_KEY, JwtConfig::ALGORITHM);
    }

    public static function verifyToken(string $token): object {
        return JWT::decode($token, new Key(JwtConfig::SECRET_KEY, JwtConfig::ALGORITHM));
    }
}
