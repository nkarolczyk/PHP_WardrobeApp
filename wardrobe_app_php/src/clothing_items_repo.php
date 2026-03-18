<?php
// src/clothing_items_repo.php
// zapytania SQL dla tabeli clothing_items

require_once __DIR__ . '/db.php';

function clothing_list_by_user(int $userId): array {
    $sql = "
        SELECT
            ci.item_id,
            ci.name,
            ci.category,
            ci.color,
            ci.size,
            ci.`condition`,
            ci.photo_url
        FROM clothing_items ci
        WHERE ci.user_id = :uid
        ORDER BY ci.item_id DESC
    ";

    $stmt = db()->prepare($sql);
    $stmt->execute([':uid' => $userId]);
    return $stmt->fetchAll();
}

function clothing_get_one(int $userId, int $itemId): ?array {
    $sql = "
        SELECT
            ci.item_id,
            ci.user_id,
            ci.name,
            ci.category,
            ci.color,
            ci.size,
            ci.`condition`,
            ci.photo_url
        FROM clothing_items ci
        WHERE ci.user_id = :uid AND ci.item_id = :iid
        LIMIT 1
    ";

    $stmt = db()->prepare($sql);
    $stmt->execute([':uid' => $userId, ':iid' => $itemId]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function clothing_create(array $data): int {
    $sql = "
        INSERT INTO clothing_items (user_id, name, category, color, size, photo_url, `condition`)
        VALUES (:uid, :name, :cat, :color, :size, :photo, :cond)
    ";

    $stmt = db()->prepare($sql);
    $stmt->execute([
        ':uid'   => (int)$data['user_id'],
        ':name'  => $data['name'],
        ':cat'   => $data['category'],
        ':color' => $data['color'],
        ':size'  => $data['size'],
        ':photo' => ($data['photo_url'] === '' ? null : $data['photo_url']),
        ':cond'  => $data['condition'],
    ]);

    return (int)db()->lastInsertId();
}

function clothing_update(array $data): void {
    $sql = "
        UPDATE clothing_items
        SET name = :name,
            category = :cat,
            color = :color,
            size = :size,
            photo_url = :photo,
            `condition` = :cond
        WHERE user_id = :uid AND item_id = :iid
        LIMIT 1
    ";

    $stmt = db()->prepare($sql);
    $stmt->execute([
        ':uid'   => (int)$data['user_id'],
        ':iid'   => (int)$data['item_id'],
        ':name'  => $data['name'],
        ':cat'   => $data['category'],
        ':color' => $data['color'],
        ':size'  => $data['size'],
        ':photo' => ($data['photo_url'] === '' ? null : $data['photo_url']),
        ':cond'  => $data['condition'],
    ]);
}

function clothing_delete(int $userId, int $itemId): void {
    $sql = "DELETE FROM clothing_items WHERE user_id = :uid AND item_id = :iid LIMIT 1";
    $stmt = db()->prepare($sql);
    $stmt->execute([':uid' => $userId, ':iid' => $itemId]);
}

function clothing_validate(array $data): array {
    $errors = [];

    if (($data['user_id'] ?? 0) <= 0) $errors[] = "Brak user_id.";
    if (trim((string)($data['name'] ?? '')) === '') $errors[] = "Nazwa jest wymagana.";
    if (trim((string)($data['category'] ?? '')) === '') $errors[] = "Kategoria jest wymagana.";
    if (trim((string)($data['color'] ?? '')) === '') $errors[] = "Kolor jest wymagany.";
    if (trim((string)($data['size'] ?? '')) === '') $errors[] = "Rozmiar jest wymagany.";
    if (trim((string)($data['condition'] ?? '')) === '') $errors[] = "Stan jest wymagany.";

    // foto_url może być puste, ale jak jest wpisane, to niech nie będzie mega długie
    if (isset($data['photo_url']) && strlen((string)$data['photo_url']) > 400) {
        $errors[] = "photo_url jest za długie (max 400).";
    }

    return $errors;
}
