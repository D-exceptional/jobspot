<?php

namespace App\Session\Drivers;

use App\Contracts\SessionInterface;

class FileSessionDriver implements SessionInterface
{
    public function start(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {

            /**
             * -----------------------------------------
             * Detect HTTPS
             * -----------------------------------------
             */
            $secure = (!empty($_SERVER['HTTPS']) 
                    && $_SERVER['HTTPS'] !== 'off');

            /**
             * -----------------------------------------
             * Custom session name
             * -----------------------------------------
             */
            session_name('saas_session');

            /**
             * -----------------------------------------
             * Configure session cookie
             * -----------------------------------------
             */
            session_set_cookie_params([
                'lifetime' => 7200,
                'path'     => '/',
                'domain'   => '',
                'secure'   => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);

            /**
             * -----------------------------------------
             * Start session
             * -----------------------------------------
             */
            session_start();
        }
    }

    public function regenerate(): void
    {
        if (!isset($_SESSION['_regenerated'])) {

            session_regenerate_id(true);

            $this->store('_regenerated', time());
        }
    }

    public function login(
        array $user
    ): void {

        $this->regenerate();

        $this->store('user', $user);
        $this->store('role', strtolower($user['role'] ?? ''));
        $this->store('login_time', time());
        $this->store('last_activity', time());
        $this->store('_csrf_token', bin2hex(random_bytes(32)));
    }

    public function validate(
        int $absoluteMax = 7200,
        int $idleTimeout = 1800
    ): bool {

        $now = time();

        if (!$this->check()) {
            return false;
        }

        if (isset($_SESSION['login_time']) && ($now - $_SESSION['login_time']) > $absoluteMax) {
            $this->destroy();
            return false;
        }

        if (isset($_SESSION['last_activity']) && ($now - $_SESSION['last_activity']) > $idleTimeout) {
            $this->destroy();
            return false;
        }

        $this->store('last_activity', $now);

        return true;
    }

    public function destroy(): void
    {
        $_SESSION = [];

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }
    }

    public function store(
        string $key,
        mixed $value
    ): void {

        $_SESSION[$key] = $value;
    }

    public function retrieve(
        string $key
    ): mixed {

        return $_SESSION[$key] ?? null;
    }

    public function terminate(
        string $key
    ): void {

        unset($_SESSION[$key]);
    }

    public function check(): bool
    {
        return isset($_SESSION['user']);
    }

    public function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public function id(): ?int
    {
        return $_SESSION['user']['id'] ?? null;
    }

    public function role(): ?string
    {
        return strtolower($_SESSION['user']['role'] ?? null);
    }

    public function authorize(
        string $role
    ): bool {

        return $this->check() && $this->role() === strtolower($role);
    }

    public function token(): ?string
    {
        return $_SESSION['_csrf_token'] ?? null;
    }

    public function tokenSet(): bool
    {
        return isset($_SESSION['_csrf_token']);
    }

    public function validateCsrf(
        ?string $token
    ): bool {

        if (!$token) {
            return false;
        }

        $sessionToken = $this->retrieve('_csrf_token');

        if (!is_string($sessionToken)) {
            return false;
        }

        return hash_equals($sessionToken, $token);
    }

    public function redirect(
        string $url
    ): void {

        header("Location: $url");

        exit();
    }
}