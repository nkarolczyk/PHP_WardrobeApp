<?php
// SQL dla outfits + outfit_items + outfit_tags

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/clothing_items_repo.php';
require_once __DIR__ . '/tags_repo.php';

function outfits_list_by_user(int $userId): array {
    $sql = "
        SELECT outfit_id, user_id, title, occasion, season, photo_url
        FROM outfits
        WHERE user_id = :uid
        ORDER BY outfit_id DESC
    ";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId]);
    return $st->fetchAll();
}

function outfits_get_one(int $userId, int $outfitId): ?array {
    $sql = "
        SELECT outfit_id, user_id, title, occasion, season, photo_url
        FROM outfits
        WHERE user_id = :uid AND outfit_id = :oid
        LIMIT 1
    ";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId, ':oid' => $outfitId]);
    $row = $st->fetch();
    return $row ?: null;
}

function outfits_create(array $data): int {
    $sql = "
        INSERT INTO outfits (user_id, title, occasion, season, photo_url)
        VALUES (:uid, :title, :occ, :season, :photo)
    ";
    $st = db()->prepare($sql);
    $st->execute([
        ':uid'   => (int)$data['user_id'],
        ':title' => $data['title'],
        ':occ'   => $data['occasion'],
        ':season'=> $data['season'],
        ':photo' => ($data['photo_url'] === '' ? null : $data['photo_url']),
    ]);
    return (int)db()->lastInsertId();
}

function outfits_update(array $data): void {
    $sql = "
        UPDATE outfits
        SET title = :title,
            occasion = :occ,
            season = :season,
            photo_url = :photo
        WHERE user_id = :uid AND outfit_id = :oid
        LIMIT 1
    ";
    $st = db()->prepare($sql);
    $st->execute([
        ':uid'   => (int)$data['user_id'],
        ':oid'   => (int)$data['outfit_id'],
        ':title' => $data['title'],
        ':occ'   => $data['occasion'],
        ':season'=> $data['season'],
        ':photo' => ($data['photo_url'] === '' ? null : $data['photo_url']),
    ]);
}

function outfits_delete(int $userId, int $outfitId): void {
    $sql = "DELETE FROM outfits WHERE user_id = :uid AND outfit_id = :oid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId, ':oid' => $outfitId]);
}

function outfit_validate(array $data): array {
    $errors = [];
    if (($data['user_id'] ?? 0) <= 0) $errors[] = "Brak user_id.";
    if (trim((string)($data['title'] ?? '')) === '') $errors[] = "Tytuł jest wymagany.";
    if (trim((string)($data['occasion'] ?? '')) === '') $errors[] = "Okazja jest wymagana.";
    if (trim((string)($data['season'] ?? '')) === '') $errors[] = "Sezon jest wymagany.";
    if (isset($data['photo_url']) && strlen((string)$data['photo_url']) > 400) $errors[] = "photo_url max 400.";
    return $errors;
}

// OUTFIT_ITEMS 

function outfit_items_list(int $userId, int $outfitId): array {
    $sql = "
        SELECT
            oi.outfit_id,
            oi.item_id,
            oi.layer_order,
            ci.name,
            ci.category,
            ci.color,
            ci.size,
            ci.`condition`
        FROM outfit_items oi
        JOIN outfits o ON o.outfit_id = oi.outfit_id
        JOIN clothing_items ci ON ci.item_id = oi.item_id
        WHERE o.user_id = :uid AND oi.outfit_id = :oid
        ORDER BY oi.layer_order ASC, oi.item_id ASC
    ";
    $st = db()->prepare($sql);
    $st->execute([':uid' => $userId, ':oid' => $outfitId]);
    return $st->fetchAll();
}

function outfit_item_add(int $userId, int $outfitId, int $itemId, int $layerOrder): void {
    // outfit musi należeć do usera
    $ok = outfits_get_one($userId, $outfitId);
    if (!$ok) return;

    // item też musi należeć do tego samego usera (inaczej da się „podpiąć” cudze ubranie)
    $item = clothing_get_one($userId, $itemId);
    if (!$item) return;

    $sql = "
        INSERT INTO outfit_items (outfit_id, item_id, layer_order)
        VALUES (:oid, :iid, :layer)
        ON DUPLICATE KEY UPDATE layer_order = VALUES(layer_order)
    ";
    $st = db()->prepare($sql);
    $st->execute([':oid' => $outfitId, ':iid' => $itemId, ':layer' => $layerOrder]);
}

function outfit_item_remove(int $userId, int $outfitId, int $itemId): void {
    $ok = outfits_get_one($userId, $outfitId);
    if (!$ok) return;

    $sql = "DELETE FROM outfit_items WHERE outfit_id = :oid AND item_id = :iid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':oid' => $outfitId, ':iid' => $itemId]);
}

// OUTFIT_TAGS 

function outfit_tags_list(int $userId, int $outfitId): array {
    $ok = outfits_get_one($userId, $outfitId);
    if (!$ok) return [];

    $sql = "
        SELECT t.tag_id, t.tag_name
        FROM outfit_tags ot
        JOIN tags t ON t.tag_id = ot.tag_id
        WHERE ot.outfit_id = :oid
        ORDER BY t.tag_name ASC
    ";
    $st = db()->prepare($sql);
    $st->execute([':oid' => $outfitId]);
    return $st->fetchAll();
}

function outfit_tag_add(int $userId, int $outfitId, int $tagId): void {
    $ok = outfits_get_one($userId, $outfitId);
    if (!$ok) return;

    // tag jest wspólny (słownik), ale i tak sprawdzamy czy istnieje (żeby nie poleciał FK)
    $tag = tags_get_one($tagId);
    if (!$tag) return;

    $sql = "INSERT IGNORE INTO outfit_tags (outfit_id, tag_id) VALUES (:oid, :tid)";
    $st = db()->prepare($sql);
    $st->execute([':oid' => $outfitId, ':tid' => $tagId]);
}

function outfit_tag_remove(int $userId, int $outfitId, int $tagId): void {
    $ok = outfits_get_one($userId, $outfitId);
    if (!$ok) return;

    // jeśli ktoś poda zły tag_id w POST to po prostu nic 
    $tag = tags_get_one($tagId);
    if (!$tag) return;

    $sql = "DELETE FROM outfit_tags WHERE outfit_id = :oid AND tag_id = :tid LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':oid' => $outfitId, ':tid' => $tagId]);
}
