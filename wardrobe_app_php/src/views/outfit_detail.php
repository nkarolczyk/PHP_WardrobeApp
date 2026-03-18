<?php
function view_outfit_detail(
    int $userId,
    array $outfit,
    array $itemsIn,
    array $allItems,
    array $tagsOn,
    array $allTags,
    array $errors
): string {
    $oid = (int)$outfit['outfit_id'];

    $h = "";
    $h .= "<p><a href='?page=outfits&user_id=" . (int)$userId . "'>← Wróć do listy outfitów</a></p>";

    $h .= "<h2>" . htmlspecialchars($outfit['title']) . "</h2>";
    $h .= "<p>Okazja: <b>" . htmlspecialchars($outfit['occasion']) . "</b> | Sezon: <b>" . htmlspecialchars($outfit['season']) . "</b></p>";

    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'>";
        $h .= "<b>Popraw:</b><ul>";
        foreach ($errors as $e) $h .= "<li>" . htmlspecialchars($e) . "</li>";
        $h .= "</ul></div>";
    }

    // ===== TAGI OUTFITU =====
    $h .= "<h3>Tagi tego outfitu</h3>";
    if (count($tagsOn) === 0) {
        $h .= "<p><i>Brak tagów.</i></p>";
    } else {
        $h .= "<ul>";
        foreach ($tagsOn as $t) {
            $tid = (int)$t['tag_id'];
            $h .= "<li>" . htmlspecialchars($t['tag_name']) . "
                    <form method='post' action='?page=outfit_tag_remove' style='display:inline; margin-left:8px;'>
                      <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                      <input type='hidden' name='outfit_id' value='" . $oid . "' />
                      <input type='hidden' name='tag_id' value='" . $tid . "' />
                      <button type='submit'>Usuń</button>
                    </form>
                  </li>";
        }
        $h .= "</ul>";
    }

    $h .= "<h4>Dodaj tag do outfitu</h4>";
    $h .= "<form method='post' action='?page=outfit_tag_add'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    $h .= "<input type='hidden' name='outfit_id' value='" . $oid . "' />";

    $h .= "<p><label>Tag<br/>";
    $h .= "<select name='tag_id'>";
    $h .= "<option value='0'>-- wybierz --</option>";
    foreach ($allTags as $t) {
        $tid = (int)$t['tag_id'];
        $h .= "<option value='" . $tid . "'>" . htmlspecialchars($t['tag_name']) . "</option>";
    }
    $h .= "</select></label></p>";
    $h .= "<p><button type='submit'>Dodaj</button></p>";
    $h .= "</form>";

    // ===== SKŁAD OUTFITU =====
    $h .= "<hr style='margin:20px 0;'/>";
    $h .= "<h3>Skład outfitu</h3>";
    if (count($itemsIn) === 0) {
        $h .= "<p><i>Brak ubrań w outficie.</i></p>";
    } else {
        $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
        $h .= "<tr>
                <th>Warstwa</th>
                <th>Ubranie</th>
                <th>Kategoria</th>
                <th>Kolor</th>
                <th>Rozmiar</th>
                <th>Akcje</th>
              </tr>";
        foreach ($itemsIn as $it) {
            $itemId = (int)$it['item_id'];
            $h .= "<tr>";
            $h .= "<td>" . (int)$it['layer_order'] . "</td>";
            $h .= "<td>" . htmlspecialchars($it['name']) . "</td>";
            $h .= "<td>" . htmlspecialchars($it['category']) . "</td>";
            $h .= "<td>" . htmlspecialchars($it['color']) . "</td>";
            $h .= "<td>" . htmlspecialchars($it['size']) . "</td>";
            $h .= "<td>
                    <form method='post' action='?page=outfit_item_remove' style='display:inline;'
                          onsubmit='return confirm(\"Usunąć z outfitu?\");'>
                      <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                      <input type='hidden' name='outfit_id' value='" . $oid . "' />
                      <input type='hidden' name='item_id' value='" . $itemId . "' />
                      <button type='submit'>Usuń</button>
                    </form>
                  </td>";
            $h .= "</tr>";
        }
        $h .= "</table>";
    }

    $h .= "<h3>Dodaj ubranie do outfitu</h3>";
    $h .= "<form method='post' action='?page=outfit_item_add'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    $h .= "<input type='hidden' name='outfit_id' value='" . $oid . "' />";

    $h .= "<p><label>Ubranie<br/>";
    $h .= "<select name='item_id'>";
    $h .= "<option value='0'>-- wybierz --</option>";
    foreach ($allItems as $ci) {
        $id = (int)$ci['item_id'];
        $label = $ci['name'] . " (" . $ci['category'] . ", " . $ci['color'] . ", " . $ci['size'] . ")";
        $h .= "<option value='" . $id . "'>" . htmlspecialchars($label) . "</option>";
    }
    $h .= "</select></label></p>";

    $h .= "<p><label>Warstwa (layer_order)<br/>";
    $h .= "<input type='number' name='layer_order' value='1' min='1' /></label></p>";

    $h .= "<p><button type='submit'>Dodaj / ustaw warstwę</button></p>";
    $h .= "</form>";

    return $h;
}
