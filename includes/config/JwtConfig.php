<?php
require_once __DIR__ . '/secrets.php';

class JwtConfig {
    const SECRET_KEY = JWT_SECRET_KEY;
    const ALGORITHM  = 'HS256';
    const EXPIRATION = 3600;
    const ISSUER     = 'http://localhost/Proiect-Tehnologii-Web';
}
