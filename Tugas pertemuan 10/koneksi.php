<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DATA_FILE', __DIR__ . '/buku.json');
define('USERS_FILE', __DIR__ . '/users.json');

function default_books(): array
{
    return [
        [
            'id'      => 1,
            'judul'   => 'Basis Data Relasional',
            'penulis' => 'Abdul Kadir',
            'edisi'   => 'Edisi 2',
            'stok'    => 6
        ],
        [
            'id'      => 2,
            'judul'   => 'Pemrograman Web PHP',
            'penulis' => 'Budi Raharjo',
            'edisi'   => 'Edisi Revisi',
            'stok'    => 4
        ]
    ];
}

function default_users(): array
{
    return [
        [
            'id'       => 1,
            'nama'     => 'Admin Perpustakaan',
            'username' => 'admin',
            'password' => password_hash('admin123', PASSWORD_DEFAULT)
        ]
    ];
}

function load_books(): array
{
    if (!file_exists(DATA_FILE)) {
        $initial = default_books();
        save_books($initial);
        return $initial;
    }

    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);

    return is_array($data) ? $data : [];
}

function save_books(array $books): bool
{
    $json = json_encode($books, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(DATA_FILE, $json, LOCK_EX) !== false;
}

function find_book_by_id(array $books, int $id): ?array
{
    foreach ($books as $book) {
        if ((int) $book['id'] === $id) {
            return $book;
        }
    }
    return null;
}

function load_users(): array
{
    if (!file_exists(USERS_FILE)) {
        $initial = default_users();
        save_users($initial);
        return $initial;
    }

    $json = file_get_contents(USERS_FILE);
    $data = json_decode($json, true);

    return is_array($data) ? $data : [];
}

function save_users(array $users): bool
{
    $json = json_encode($users, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(USERS_FILE, $json, LOCK_EX) !== false;
}

function find_user_by_username(array $users, string $username): ?array
{
    foreach ($users as $user) {
        if (strcasecmp($user['username'], $username) === 0) {
            return $user;
        }
    }
    return null;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']) && is_array($_SESSION['user']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        header("Location: login.php?auth=required");
        exit;
    }
}