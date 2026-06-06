<?php
require_once __DIR__ . '/secrets.php';

class JwtConfig {
    const SECRET_KEY = JWT_SECRET_KEY;
    const ALGORITHM  = 'HS256';
    const EXPIRATION = 3600;

    // Construit la runtime din $_SERVER ca sa mearga pe orice laptop / folder / http sau https
    public static function issuer(): string {
        return app_absolute_url('/');
    }
}
