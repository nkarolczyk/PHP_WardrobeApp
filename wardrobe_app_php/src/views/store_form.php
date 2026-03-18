<?php

function view_store_form_new(int $userId, array $errors = [], array $old = []): string {
    return store_form_html($userId, "?page=stores_create", null, $errors, $old);
}

function view_store_form_edit(int $userId, int $storeId, array $errors = [], array $old = []): string {
    return store_form_html($userId, "?page=stores_update", $storeId, $errors, $old);
}

function store_form_html(int $userId, string $action, ?int $storeId, array $errors, array $values): string {
    $v = array_merge(['name' => '', 'type' => '', 'url' => ''], $values);

    $h = "";
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'><b>Popraw:</b><ul>";
        foreach ($errors as $e) $h .= "<li>" . htmlspecialchars($e) . "</li>";
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    if ($storeId !== null) $h .= "<input type='hidden' name='store_id' value='" . (int)$storeId . "'/>";

    $h .= "<p><label>Nazwa sklepu<br/><input name='name' value='" . htmlspecialchars((string)$v['name']) . "'/></label></p>";
    $h .= "<p><label>Typ (np. Sieciówka, Online)<br/><input name='type' value='" . htmlspecialchars((string)$v['type']) . "'/></label></p>";
    $h .= "<p><label>Strona WWW (opcjonalnie)<br/><input name='url' value='" . htmlspecialchars((string)$v['url']) . "'/></label></p>";

    $h .= "<p>
            <button type='submit'>Zapisz</button>
            <a href='?page=stores&user_id=" . (int)$userId . "' style='margin-left:10px;'>Anuluj</a>
          </p>";
    $h .= "</form>";
    return $h;
}
