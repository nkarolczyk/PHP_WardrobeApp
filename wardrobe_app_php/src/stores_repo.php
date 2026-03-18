<?php
//logika dla tabeli stores
require_once __DIR__ . '/db.php';

// wszystkie sklepy
function stores_list_all(): array {
    $sql = "SELECT store_id, name, type, url FROM stores ORDER BY name ASC";
    return db()->query($sql)->fetchAll();
}

function stores_get_one(int $storeId): ?array {
    $sql = "SELECT store_id, name, type, url FROM stores WHERE store_id = :id LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':id' => $storeId]);
    $row = $st->fetch();
    return $row ?: null;
}

// nowy sklep
function stores_create(array $data): int {
    $sql = "INSERT INTO stores (name, type, url) VALUES (:name, :type, :url)";
    $st = db()->prepare($sql);
    $st->execute([
        ':name' => $data['name'],
        ':type' => $data['type'],
        ':url'  => ($data['url'] === '' ? null : $data['url']),
    ]);
    return (int)db()->lastInsertId();
}

// aktualizacja sklepu
function stores_update(array $data): void {
    $sql = "UPDATE stores SET name = :name, type = :type, url = :url WHERE store_id = :id LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([
        ':id'   => (int)$data['store_id'],
        ':name' => $data['name'],
        ':type' => $data['type'],
        ':url'  => ($data['url'] === '' ? null : $data['url']),
    ]);
}

// usun sklep
function stores_delete(int $storeId): void {
    $sql = "DELETE FROM stores WHERE store_id = :id LIMIT 1";
    $st = db()->prepare($sql);
    $st->execute([':id' => $storeId]);
}

// walidacja danych formularza
function store_validate(array $data): array {
    $errors = [];
    if (trim((string)($data['name'] ?? '')) === '') $errors[] = "Nazwa sklepu jest wymagana.";
    if (trim((string)($data['type'] ?? '')) === '') $errors[] = "Typ sklepu jest wymagany.";
    return $errors;
}