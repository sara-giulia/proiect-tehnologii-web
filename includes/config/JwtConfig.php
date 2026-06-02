<?php
require_once __DIR__ . '/secrets.php';

class JwtConfig {
    const SECRET_KEY = JWT_SECRET_KEY;
    const ALGORITHM  = 'HS256';
    const EXPIRATION = 3600;

    // ar fi bine sa nu fie harcodata, dar momentan sunt prea obosit sa implementez ceva de care
    // sa fiu sigur ca merge bine
    const ISSUER     = 'http://localhost/Proiect-Tehnologii-Web';
}
