<?php

function view_wishlist_list(array $items, int $userId): string {
    $h = "<p>Lista życzeń dla user_id = <b>$userId</b></p>";
    $h .= "<p><a href='?page=wishlist_new&user_id=$userId'>+ Dodaj cel zakupowy</a></p>";

    if (!$items) return $h . "<p><i>Lista pusta.</i></p>";

    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr>
            <th>Priorytet</th>
            <th>Nazwa</th>
            <th>Kategoria</th>
            <th>Budżet</th>
            <th>Status</th>
            <th>Akcje</th>
           </tr>";

    foreach ($items as $it) {
        $wid = (int)$it['wish_id'];
        $h .= "<tr>";
        $h .= "<td>" . (int)$it['priority'] . "</td>";
        $h .= "<td>" . htmlspecialchars($it['name']) . "</td>";
        $h .= "<td>" . htmlspecialchars($it['category']) . "</td>";
        $h .= "<td>" . ($it['budget_max'] ? htmlspecialchars($it['budget_max']).' zł' : '-') . "</td>";
        $h .= "<td>" . htmlspecialchars($it['status']) . "</td>";
        $h .= "<td style='white-space:nowrap;'>
                <a href='?page=wishlist_detail&user_id=$userId&wish_id=$wid'>Szczegóły / Sklepy</a>
                <span style='margin:0 5px;'>|</span>
                <a href='?page=wishlist_edit&user_id=$userId&wish_id=$wid'>Edytuj</a>
                <form method='post' action='?page=wishlist_delete' style='display:inline; margin-left:8px;'
                      onsubmit='return confirm(\"Usunąć?\");'>
                    <input type='hidden' name='user_id' value='$userId'/>
                    <input type='hidden' name='wish_id' value='$wid'/>
                    <button type='submit'>Usuń</button>
                </form>
               </td>";
        $h .= "</tr>";
    }
    $h .= "</table>";
    return $h;
}