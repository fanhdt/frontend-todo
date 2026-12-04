<?php
class Auth
{
    // Kembalikan data user pemilik token, atau balas 401
    public static function user(): array
    {
        $token = Request::bearerToken();
        $user  = $token === '' ? null : Token::findUser($token);

        return $user ?? Response::json(['message' => 'Silakan login terlebih dahulu'], 401);
    }
}
