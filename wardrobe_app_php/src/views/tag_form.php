<?php

function view_tag_form_new(int $userId, array $errors = [], array $old = []): string {
    return tag_form_html($userId, "?page=tags_create", null, $errors, $old);
}

function view_tag_form_edit(int $userId, int $tagId, array $errors = [], array $old = []): string {
    return tag_form_html($userId, "?page=tags_update", $tagId, $errors, $old);
}

function tag_form_html(int $userId, string $action, ?int $tagId, array $errors, array $values): string {
    $v = array_merge(['tag_name' => ''], $values);

    $h = "";
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'>";
        $h .= "<b>Popraw:</b><ul>";
        foreach ($errors as $e) $h .= "<li>" . htmlspecialchars($e) . "</li>";
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    if ($tagId !== null) $h .= "<input type='hidden' name='tag_id' value='" . (int)$tagId . "' />";

    $h .= "<p><label>Nazwa tagu<br/>
            <input name='tag_name' value='" . htmlspecialchars((string)$v['tag_name']) . "' />
          </label></p>";

    $h .= "<p>
            <button type='submit'>Zapisz</button>
            <a style='margin-left:10px;' href='?page=tags&user_id=" . (int)$userId . "'>Anuluj</a>
          </p>";

    $h .= "</form>";
    return $h;
}
