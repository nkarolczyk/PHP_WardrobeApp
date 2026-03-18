<?php

function view_outfit_form_new(int $userId, array $errors = [], array $old = []): string {
    return outfit_form_html("?page=outfits_create", $userId, null, $errors, $old);
}

function view_outfit_form_edit(int $userId, int $outfitId, array $errors = [], array $old = []): string {
    return outfit_form_html("?page=outfits_update", $userId, $outfitId, $errors, $old);
}

function outfit_form_html(string $action, int $userId, ?int $outfitId, array $errors, array $values): string {
    $v = array_merge([
        'title' => '',
        'occasion' => '',
        'season' => '',
        'photo_url' => '',
    ], $values);

    $h = "";
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'>";
        $h .= "<b>Popraw:</b><ul>";
        foreach ($errors as $e) $h .= "<li>" . htmlspecialchars($e) . "</li>";
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    if ($outfitId !== null) $h .= "<input type='hidden' name='outfit_id' value='" . (int)$outfitId . "' />";

    $h .= "<p><label>Tytuł<br/><input name='title' value='" . htmlspecialchars((string)$v['title']) . "' /></label></p>";
    $h .= "<p><label>Okazja<br/><input name='occasion' value='" . htmlspecialchars((string)$v['occasion']) . "' /></label></p>";
    $h .= "<p><label>Sezon<br/><input name='season' value='" . htmlspecialchars((string)$v['season']) . "' /></label></p>";
    $h .= "<p><label>Photo URL (opcjonalnie)<br/><input name='photo_url' value='" . htmlspecialchars((string)$v['photo_url']) . "' /></label></p>";

    $h .= "<p>
            <button type='submit'>Zapisz</button>
            <a style='margin-left:10px;' href='?page=outfits&user_id=" . (int)$userId . "'>Anuluj</a>
          </p>";

    $h .= "</form>";
    return $h;
}
