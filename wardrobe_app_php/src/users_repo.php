<?php
// proste repo do tabeli users
//password hash not null 
require_once __DIR__ . '/db.php';

function users_list_all(): array {
    $sql = "SELECT user_id, email, display_name, role FROM users ORDER BY user_id ASC";
    return db()->query($sql)->fetchAll();
}

function users_get_one(int $userId): ?array {
    $st = db()->prepare("SELECT user_id, email, display_name, role FROM users WHERE user_id = :id LIMIT 1");
    $st->execute([':id' => $userId]);
    $row = $st->fetch();
    return $row ?: null;
}

// wersja dla admina (do edycji)- zawiera password_hash
function users_get_one_with_hash(int $userId): ?array {
    $st = db()->prepare("SELECT user_id, email, password_hash, display_name, role FROM users WHERE user_id = :id LIMIT 1");
    $st->execute([':id' => $userId]);
    $row = $st->fetch();
    return $row ?: null;
}

// funkcja logowania ALE JESZCZE MI NIE DZIALA
function users_check_login(string $email, string $password): ?array {
    $st = db()->prepare("SELECT user_id, email, password_hash, display_name, role FROM users WHERE email = :email LIMIT 1");
    $st->execute([':email' => $email]);
    $user = $st->fetch();
    if (!$user) return null;

    // teraz już normalnie porównujemy hash
    if (password_verify($password, (string)$user['password_hash'])) {
        unset($user['password_hash']);
        return $user;
    }

    return null;
}

function user_validate(array $data, bool $isCreate): array {
    $errors = [];

    $email = trim((string)($data['email'] ?? ''));
    $displayName = trim((string)($data['display_name'] ?? ''));
    $role = (string)($data['role'] ?? '');
    $password = (string)($data['password'] ?? '');

    if ($email === '') $errors[] = "Email jest wymagany.";
    if ($email !== '' && strlen($email) > 255) $errors[] = "Email max 255 znaków.";
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email ma zły format.";

    if ($displayName === '') $errors[] = "Nazwa (display_name) jest wymagana.";
    if ($displayName !== '' && strlen($displayName) > 80) $errors[] = "Nazwa max 80 znaków.";

    if (!in_array($role, ['USER', 'ADMIN'], true)) $errors[] = "Rola musi być USER albo ADMIN.";

    // przy tworzeniu hasło wymagane (bo password_hash NOT NULL)
    if ($isCreate) {
        if (trim($password) === '') $errors[] = "Hasło jest wymagane przy tworzeniu użytkownika.";
        if ($password !== '' && strlen($password) > 200) $errors[] = "Hasło jest za długie.";
    } else {
        // przy edycji hasło opcjonalne
        if ($password !== '' && strlen($password) > 200) $errors[] = "Hasło jest za długie.";
    }

    return $errors;
}

function users_create(array $data): int {
    $hash = password_hash((string)$data['password'], PASSWORD_DEFAULT);

    $st = db()->prepare(
        "INSERT INTO users (email, password_hash, display_name, role)
         VALUES (:email, :ph, :dn, :role)"
    );
    $st->execute([
        ':email' => $data['email'],
        ':ph'    => $hash,
        ':dn'    => $data['display_name'],
        ':role'  => $data['role'],
    ]);

    return (int)db()->lastInsertId();
}

// $data musi mieć edit_user_id, email, display_name, role
function users_update(array $data): void {
    $editUserId = (int)$data['edit_user_id'];
    $password = (string)($data['password'] ?? '');

    if (trim($password) !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = db()->prepare(
            "UPDATE users
             SET email = :email,
                 password_hash = :ph,
                 display_name = :dn,
                 role = :role
             WHERE user_id = :id
             LIMIT 1"
        );
        $st->execute([
            ':id'    => $editUserId,
            ':email' => $data['email'],
            ':ph'    => $hash,
            ':dn'    => $data['display_name'],
            ':role'  => $data['role'],
        ]);
        return;
    }

    $st = db()->prepare(
        "UPDATE users
         SET email = :email,
             display_name = :dn,
             role = :role
         WHERE user_id = :id
         LIMIT 1"
    );
    $st->execute([
        ':id'    => $editUserId,
        ':email' => $data['email'],
        ':dn'    => $data['display_name'],
        ':role'  => $data['role'],
    ]);
}

function users_delete(int $deleteUserId): void {
    $st = db()->prepare("DELETE FROM users WHERE user_id = :id LIMIT 1");
    $st->execute([':id' => $deleteUserId]);
}
