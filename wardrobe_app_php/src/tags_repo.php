<?php
// CRUD tags + relacja item_tags

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/clothing_items_repo.php';

function tags_list_all(): array {
    $sql = "SELECT tag_id, tag_name FROM tags ORDER BY tag_name ASC";
    return db()->query($sql)->fetchAll();
}

function tags_get_one(int $tagId): ?array {
    $sql = "SELECT tag_id, tag_name FROM tags WHERE tag_id = :tid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':tid' => $tagId]);
    $row = $st->fetch();
    return $row ?: null;
}

function tags_create(string $tagName): int {
    $sql = "INSERT INTO tags (tag_name) VALUES (:name)";
    $st = db()->prepare($sql);
    $st->execute([':name' => $tagName]);
    return (int)db()->lastInsertId();
}

function tags_update(int $tagId, string $tagName): void {
    $sql = "UPDATE tags SET tag_name = :name WHERE tag_id = :tid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':name' => $tagName, ':tid' => $tagId]);
}

function tags_delete(int $tagId): void {
    $sql = "DELETE FROM tags WHERE tag_id = :tid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':tid' => $tagId]);
}

function tag_validate(array $data): array {
    $errors = [];
    if (trim((string)($data['tag_name'] ?? '')) === '') $errors[] = "Nazwa tagu jest wymagana.";
    if (strlen((string)($data['tag_name'] ?? '')) > 60) $errors[] = "Nazwa tagu max 60 znaków.";
    return $errors;
}

// ITEMS_TAG

function item_tags_list(int $userId, int $itemId): array {
    // weryfikacja: item należy do usera
    $item = clothing_get_one($userId, $itemId);
    if (!$item) return [];

    $sql = "
        SELECT t.tag_id, t.tag_name
        FROM item_tags it
        JOIN tags t ON t.tag_id = it.tag_id
        WHERE it.item_id = :iid
        ORDER BY t.tag_name ASC
    ";
    $st = db()->prepare($sql);
    $st->execute([':iid' => $itemId]);
    return $st->fetchAll();
}

function item_tag_add(int $userId, int $itemId, int $tagId): void {
    $item = clothing_get_one($userId, $itemId);
    if (!$item) return;

    $sql = "INSERT IGNORE INTO item_tags (item_id, tag_id) VALUES (:iid, :tid)";
    $st = db()->prepare($sql);
    $st->execute([':iid' => $itemId, ':tid' => $tagId]);
}

function item_tag_remove(int $userId, int $itemId, int $tagId): void {
    $item = clothing_get_one($userId, $itemId);
    if (!$item) return;

    $sql = "DELETE FROM item_tags WHERE item_id = :iid AND tag_id = :tid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':iid' => $itemId, ':tid' => $tagId]);
}
