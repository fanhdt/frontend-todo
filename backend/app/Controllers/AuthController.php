<?php
class AuthController
{
    public function register(): void
    {
        $data     = Request::body();
        $username = trim(Request::text($data, 'username'));
        $password = Request::text($data, 'password');

        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
            Response::json(['message' => 'Username 3-30 karakter (huruf, angka, garis bawah)'], 422);
        }
        if (strlen($password) < 8 || strlen($password) > 72) {
            Response::json(['message' => 'Password harus 8-72 karakter'], 422);
        }

        try {
            User::create($username, $password);
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::json(['message' => 'Username sudah dipakai'], 409);
            }
            throw $e;
        }
        Response::json(['message' => 'Registrasi berhasil, silakan login'], 201);
    }

    public function login(): void
    {
        $data     = Request::body();
        $username = trim(Request::text($data, 'username'));

        if (LoginAttempt::tooMany($username)) {
            Response::json(['message' => 'Terlalu banyak percobaan, coba lagi nanti'], 429);
        }

        $user = User::findByUsername($username);
        if (!$user || !password_verify(Request::text($data, 'password'), $user['password'])) {
            LoginAttempt::record($username);
            Response::json(['message' => 'Username atau password salah'], 401);
        }

        LoginAttempt::clear($username);
        Response::json([
            'token'    => Token::create((int) $user['id']),
            'username' => $user['username'],
        ]);
    }

    public function logout(): void
    {
        Auth::user();
        Token::delete(Request::bearerToken());
        Response::json(['message' => 'Logout berhasil']);
    }

    public function me(): void
    {
        Response::json(['username' => Auth::user()['username']]);
    }
}
