<?php

function view_user_form_new(int $currentUserId, array $errors = [], array $old = []): string {
    return user_form_html($currentUserId, "?page=users_create&user_id=$currentUserId", null, $errors, $old, true);
}

function view_user_form_edit(int $currentUserId, int $editUserId, array $errors = [], array $old = []): string {
    return user_form_html($currentUserId, "?page=users_update&user_id=$currentUserId", $editUserId, $errors, $old, false);
}

function user_form_html(
    int $currentUserId,
    string $action,
    ?int $editUserId,
    array $errors,
    array $values,
    bool $isCreate
): string {
    $v = array_merge(
        ['email' => '', 'display_name' => '', 'role' => 'USER'],
        $values
    );

    $h = "";
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'><b>Popraw:</b><ul>";
        foreach ($errors as $e) {
            $h .= "<li>" . htmlspecialchars($e) . "</li>";
        }
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";

    // user_id = KONTEKST (admin wybrany w menu)
    $h .= "<input type='hidden' name='user_id' value='" . (int)$currentUserId . "'/>";

    // edit_user_id = edytowany user (nie psuje kontekstu)
    if ($editUserId !== null) {
        $h .= "<input type='hidden' name='edit_user_id' value='" . (int)$editUserId . "'/>";
    }

    $h .= "<p><label>Email<br/>";
    $h .= "<input name='email' maxlength='255' value='" . htmlspecialchars((string)$v['email']) . "'/></label></p>";

    $h .= "<p><label>Nazwa<br/>";
    $h .= "<input name='display_name' maxlength='80' value='" . htmlspecialchars((string)$v['display_name']) . "'/></label></p>";

    $label = $isCreate ? "Hasło (wymagane)" : "Nowe hasło (opcjonalnie)";
    $h .= "<p><label>$label<br/>";
    $h .= "<input type='password' name='password' maxlength='200' value='' autocomplete='new-password'/></label></p>";
    if (!$isCreate) {
        $h .= "<small style='color:#666;'>zostaw puste, jeśli nie chcesz zmieniać hasła</small>";
    }

    $role = (string)$v['role'];
    $h .= "<p><label>Rola<br/>";
    $h .= "<select name='role'>";
    $h .= "<option value='USER' " . ($role === 'USER' ? 'selected' : '') . ">USER</option>";
    $h .= "<option value='ADMIN' " . ($role === 'ADMIN' ? 'selected' : '') . ">ADMIN</option>";
    $h .= "</select></label></p>";

    $h .= "<p><button type='submit'>Zapisz</button>";
    $h .= " <a style='margin-left:10px;' href='?page=users&user_id=$currentUserId'>Anuluj</a></p>";
    $h .= "</form>";

    return $h;
}
