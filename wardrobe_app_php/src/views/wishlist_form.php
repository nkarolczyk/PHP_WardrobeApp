<?php

function view_wishlist_form_new(int $userId, array $errors = [], array $old = []): string {
    return wishlist_form_html("?page=wishlist_create", $userId, null, $errors, $old);
}

function view_wishlist_form_edit(int $userId, int $wishId, array $errors = [], array $old = []): string {
    return wishlist_form_html("?page=wishlist_update", $userId, $wishId, $errors, $old);
}

function wishlist_form_html(string $action, int $userId, ?int $wishId, array $errors, array $values): string {
    $v = array_merge([
        'name' => '', 'category' => '', 'target_color' => '',
        'budget_max' => '', 'priority' => '1', 'status' => 'Do kupienia'
    ], $values);

    $h = "";
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'><b>Popraw:</b><ul>";
        foreach ($errors as $e) $h .= "<li>" . htmlspecialchars($e) . "</li>";
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";
    $h .= "<input type='hidden' name='user_id' value='$userId'/>";
    if ($wishId !== null) $h .= "<input type='hidden' name='wish_id' value='$wishId'/>";

    $h .= "<p><label>Nazwa<br/><input name='name' value='" . htmlspecialchars((string)$v['name']) . "'/></label></p>";
    $h .= "<p><label>Kategoria<br/><input name='category' value='" . htmlspecialchars((string)$v['category']) . "'/></label></p>";
    $h .= "<p><label>Poszukiwany kolor<br/><input name='target_color' value='" . htmlspecialchars((string)$v['target_color']) . "'/></label></p>";
    $h .= "<p><label>Max budżet (zł)<br/><input name='budget_max' type='number' step='0.01' value='" . htmlspecialchars((string)$v['budget_max']) . "'/></label></p>";
    $h .= "<p><label>Priorytet (1=Najważniejsze)<br/><input name='priority' type='number' value='" . (int)$v['priority'] . "'/></label></p>";

    $stat = (string)$v['status'];
    $h .= "<p><label>Status<br/>
            <select name='status'>
                <option value='Do kupienia' ".($stat=='Do kupienia'?'selected':'').">Do kupienia</option>
                <option value='Obserwowane' ".($stat=='Obserwowane'?'selected':'').">Obserwowane</option>
                <option value='Kupione' ".($stat=='Kupione'?'selected':'').">Kupione</option>
            </select>
           </label></p>";

    $h .= "<p><button type='submit'>Zapisz</button> <a href='?page=wishlist&user_id=$userId' style='margin-left:10px;'>Anuluj</a></p>";
    $h .= "</form>";
    return $h;
}