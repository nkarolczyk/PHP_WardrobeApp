<?php

function view_stores_list(array $stores, int $userId): string {
    $h = "<p><a href='?page=stores_new&user_id=" . (int)$userId . "'>+ Dodaj sklep</a></p>";

    if (!$stores) return $h . "<p><i>Brak sklepów w bazie.</i></p>";

    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr><th>ID</th><th>Nazwa</th><th>Typ</th><th>URL</th><th>Akcje</th></tr>";

    foreach ($stores as $s) {
        $id = (int)$s['store_id'];
        $url = htmlspecialchars($s['url'] ?? '');
        $link = $url ? "<a href='$url' target='_blank'>Link</a>" : "-";

        $h .= "<tr>";
        $h .= "<td>$id</td>";
        $h .= "<td>" . htmlspecialchars($s['name']) . "</td>";
        $h .= "<td>" . htmlspecialchars($s['type']) . "</td>";
        $h .= "<td>$link</td>";
        $h .= "<td style='white-space:nowrap;'>
                <a href='?page=stores_edit&user_id=" . (int)$userId . "&store_id=$id'>Edytuj</a>
                <form method='post' action='?page=stores_delete' style='display:inline; margin-left:8px;'
                      onsubmit='return confirm(\"Usunąć sklep?\");'>
                  <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                  <input type='hidden' name='store_id' value='$id'/>
                  <button type='submit'>Usuń</button>
                </form>
              </td>";
        $h .= "</tr>";
    }
    $h .= "</table>";
    return $h;
}
