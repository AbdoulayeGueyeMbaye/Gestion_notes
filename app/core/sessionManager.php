<?php

function initSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}


function setSession(string $key, mixed $value): void {
    $_SESSION[$key] = $value;
}

function getSession(string $key, mixed $default = null): mixed {
    return $_SESSION[$key] ?? $default;
}

function unsetSession(string $key): void {
    unset($_SESSION[$key]);
}

function destroySession(): void {
    session_unset();
    session_destroy();
}