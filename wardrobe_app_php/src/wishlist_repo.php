<?php
//  w każdej operacji sprawdzamy user_id (własność danych)

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/stores_repo.php';

function wishlist_list_by_user(int $userId): array {
    $sql = "SELECT * FROM wishlist_items WHERE user_id = :uid ORDER BY priority ASC, wish_id DESC";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId]);
    return $st->fetchAll();
}

function wishlist_get_one(int $userId, int $wishId): ?array {
    $sql = "SELECT * FROM wishlist_items WHERE user_id = :uid AND wish_id = :wid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId, ':wid' => $wishId]);
    $row = $st->fetch();
    return $row ?: null;
}

function wishlist_create(array $data): int {
    $sql = "INSERT INTO wishlist_items (user_id, name, category, target_color, budget_max, priority, status)
            VALUES (:uid, :name, :cat, :color, :bud, :prio, :stat)";
    $st = db()->prepare($sql);
    $st->execute([
        ':uid'   => (int)$data['user_id'],
        ':name'  => $data['name'],
        ':cat'   => $data['category'],
        ':color' => ($data['target_color'] === '' ? null : $data['target_color']),
        ':bud'   => ($data['budget_max'] === '' ? null : $data['budget_max']),
        ':prio'  => (int)$data['priority'],
        ':stat'  => $data['status'],
    ]);
    return (int)db()->lastInsertId();
}

function wishlist_update(array $data): void {
    $sql = "UPDATE wishlist_items
            SET name = :name, category = :cat, target_color = :color,
                budget_max = :bud, priority = :prio, status = :stat
            WHERE user_id = :uid AND wish_id = :wid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([
        ':uid'   => (int)$data['user_id'],
        ':wid'   => (int)$data['wish_id'],
        ':name'  => $data['name'],
        ':cat'   => $data['category'],
        ':color' => ($data['target_color'] === '' ? null : $data['target_color']),
        ':bud'   => ($data['budget_max'] === '' ? null : $data['budget_max']),
        ':prio'  => (int)$data['priority'],
        ':stat'  => $data['status'],
    ]);
}

function wishlist_delete(int $userId, int $wishId): void {
    $sql = "DELETE FROM wishlist_items WHERE user_id = :uid AND wish_id = :wid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId, ':wid' => $wishId]);
}

function wishlist_validate(array $data): array {
    $errors = [];
    if (trim((string)($data['name'] ?? '')) === '') $errors[] = "Nazwa przedmiotu wymagana.";
    if (trim((string)($data['category'] ?? '')) === '') $errors[] = "Kategoria wymagana.";
    if (((int)($data['priority'] ?? 0)) < 1) $errors[] = "Priorytet musi być liczbą > 0.";
    return $errors;
}

// AVAILABLE_AT

function wishlist_stores_list(int $userId, int $wishId): array {
    //  sprawdzamy czy ten wishlist item należy do usera
    $ok = wishlist_get_one($userId, $wishId);
    if (!$ok) return [];

    $sql = "SELECT s.store_id, s.name, s.type, s.url
            FROM wishlist_item_stores ws
            JOIN stores s ON s.store_id = ws.store_id
            WHERE ws.wish_id = :wid
            ORDER BY s.name ASC";
    $st = db()->prepare($sql);
    $st->execute([':wid' => $wishId]);
    return $st->fetchAll();
}

function wishlist_store_add(int $userId, int $wishId, int $storeId): void {
    // własność tylko jeśli wish należy
    $ok = wishlist_get_one($userId, $wishId);
    if (!$ok) return;

    // store jest słownikiem globalnym, ale musi istnieć
    $store = stores_get_one($storeId);
    if (!$store) return;

    $sql = "INSERT IGNORE INTO wishlist_item_stores (wish_id, store_id) VALUES (:wid, :sid)";
    $st = db()->prepare($sql);
    $st->execute([':wid' => $wishId, ':sid' => $storeId]);
}

function wishlist_store_remove(int $userId, int $wishId, int $storeId): void {
    $ok = wishlist_get_one($userId, $wishId);
    if (!$ok) return;

    // jak ktoś poda śmieci w POST to po prostu nic sie nie dzieje
    $store = stores_get_one($storeId);
    if (!$store) return;

    $sql = "DELETE FROM wishlist_item_stores WHERE wish_id = :wid AND store_id = :sid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':wid' => $wishId, ':sid' => $storeId]);
}
