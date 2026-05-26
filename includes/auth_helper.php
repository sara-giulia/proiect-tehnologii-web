<?php

function getAuthUser(): ?object {
    // încearcă cookie-ul (web)
    $token = $_COOKIE['gat_token'] ?? '';
    if ($token !== '') {
        try {
            return JwtHelper::verifyToken($token);
        } catch (\Throwable $e) {}
    }
    // încearcă Bearer header (API)
    $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if ($authHeader !== '' && str_starts_with($authHeader, 'Bearer ')) {
        $bearerToken = substr($authHeader, 7);
        try {
            return JwtHelper::verifyToken($bearerToken);
        } catch (\Throwable $e) {}
    }
    return null;
}
