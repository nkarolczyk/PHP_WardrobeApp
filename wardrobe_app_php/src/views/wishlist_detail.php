<?php

function view_wishlist_detail(
    int $userId,
    array $item,
    array $linkedStores,
    array $allStores,
    bool $isAdmin
): string {
    $wid = (int)$item['wish_id'];

    $h = "<p><a href='?page=wishlist&user_id=$userId'>← Wróć do listy życzeń</a></p>";

    $h .= "<h2>" . htmlspecialchars($item['name']) . "</h2>";
    $h .= "<div style='background:#f9f9f9; padding:15px; border:1px solid #ddd; margin-bottom:20px;'>";
    $h .= "<p>Kategoria: <b>" . htmlspecialchars($item['category']) . "</b></p>";
    $h .= "<p>Maksymalny budżet: <b>" . htmlspecialchars((string)($item['budget_max'] ?? 'brak limitu')) . " zł</b></p>";
    $h .= "<p>Status: <b>" . htmlspecialchars($item['status']) . "</b></p>";
    $h .= "</div>";

    $h .= "<h3>Dostępność w sklepach (Gdzie to kupię?)</h3>";

    if (!$linkedStores) {
        $h .= "<p><i>Nie przypisano jeszcze żadnych sklepów do tego produktu.</i></p>";
    } else {
        $h .= "<ul style='line-height:1.8;'>";
        foreach ($linkedStores as $s) {
            $sid = (int)$s['store_id'];
            $h .= "<li>";
            $h .= "<b>" . htmlspecialchars($s['name']) . "</b> ";

            if (!empty($s['url'])) {
                $h .= "(<a href='" . htmlspecialchars($s['url']) . "' target='_blank'>Przejdź do sklepu</a>) ";
            }

            $h .= "<form method='post' action='?page=wishlist_store_remove' style='display:inline; margin-left:10px;'>
                    <input type='hidden' name='user_id' value='$userId'/>
                    <input type='hidden' name='wish_id' value='$wid'/>
                    <input type='hidden' name='store_id' value='$sid'/>
                    <button type='submit' style='background:#fee; color:#c00; border:1px solid #c00; cursor:pointer;'>Usuń powiązanie</button>
                   </form>";
            $h .= "</li>";
        }
        $h .= "</ul>";
    }

    $h .= "<hr style='margin:20px 0;'/>";
    $h .= "<h4>Dodaj sklep, w którym ten produkt jest dostępny:</h4>";

    $h .= "<form method='post' action='?page=wishlist_store_add'>";
    $h .= "<input type='hidden' name='user_id' value='$userId'/>";
    $h .= "<input type='hidden' name='wish_id' value='$wid'/>";

    $h .= "<label>Wybierz sklep: ";
    $h .= "<select name='store_id'>";
    $h .= "<option value='0'>-- wybierz z listy --</option>";
    foreach ($allStores as $as) {
        $h .= "<option value='" . (int)$as['store_id'] . "'>" . htmlspecialchars($as['name']) . "</option>";
    }
    $h .= "</select>";
    $h .= "</label> ";

    $h .= "<button type='submit'>Dodaj</button>";
    $h .= "</form>";

    if ($isAdmin) {
        $h .= "<p style='margin-top:15px; font-size:0.9em; color:#666;'>
                Brakuje sklepu na liście? <a href='?page=stores_new&user_id=$userId'>Dodaj nowy sklep (ADMIN)</a>.
               </p>";
    } else {
        $h .= "<p style='margin-top:15px; font-size:0.9em; color:#666;'>
                Brakuje sklepu na liście? Sklepy dodaje tylko ADMIN.
               </p>";
    }

    return $h;
}
