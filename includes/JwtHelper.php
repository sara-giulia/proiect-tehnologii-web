<?php

// Importam clasele din librarie Firebase JWT (instalata prin Composer in util/vendor/)
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

// Clasa helper cu metode statice pentru generare si verificare JWT-uri
class JwtHelper {

    // Genereaza un JWT pentru utilizatorul logat
    // Apelata in ApiController la login/register
    public static function generateToken(int $user_id, string $email, string $username = ''): string {
        $now = time(); // timestamp curent in secunde

        // Payload-ul tokenului - datele care vor fi codificate in JWT
        // Atentie: payload-ul NU e criptat, doar codificat base64 - oricine il poate citi
        $payload = [
            'iss'      => JwtConfig::issuer(),                // emitatorul (serverul nostru)
            'iat'      => $now,                                // issued at - cand a fost creat
            'exp'      => $now + JwtConfig::EXPIRATION,        // expira peste 1 ora (3600 secunde)
            'user_id'  => $user_id,                            // claim custom - id utilizator din BD
            'email'    => $email,                              // claim custom - email
            'username' => $username,                           // claim custom - nume utilizator
        ];

        // Returneaza string-ul JWT: header.payload.signature (separate prin punct)
        // Signature = HMAC-SHA256(header + payload, SECRET_KEY) - garanteaza integritatea
        return JWT::encode($payload, JwtConfig::SECRET_KEY, JwtConfig::ALGORITHM);
    }

    // Verifica un JWT primit (de obicei din cookie) si returneaza payload-ul ca obiect
    // ATENTIE: arunca exceptie daca tokenul e invalid sau expirat - apelantul trebuie sa prinda exceptia
    public static function verifyToken(string $token): object {
        // Key combina cheia secreta cu algoritmul - pattern impus de versiunea 6+ a librariei
        // JWT::decode verifica automat: signature, expirare (exp), valabilitate (nbf, iat)
        return JWT::decode($token, new Key(JwtConfig::SECRET_KEY, JwtConfig::ALGORITHM));
    }
}
