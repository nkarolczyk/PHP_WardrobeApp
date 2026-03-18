<?php

function view_tags_list(array $tags, int $userId): string {
    $h = "";
    $h .= "<p><a href='?page=tags_new&user_id=" . (int)$userId . "'>+ Dodaj tag</a></p>";

    if (count($tags) === 0) {
        $h .= "<p><i>Brak tagów.</i></p>";
        return $h;
    }

    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr><th>ID</th><th>Nazwa</th><th>Akcje</th></tr>";

    foreach ($tags as $t) {
        $id = (int)$t['tag_id'];
        $h .= "<tr>";
        $h .= "<td>" . $id . "</td>";
        $h .= "<td>" . htmlspecialchars($t['tag_name']) . "</td>";
        $h .= "<td style='white-space:nowrap;'>
                <a href='?page=tags_edit&user_id=" . (int)$userId . "&tag_id=" . $id . "'>Edytuj</a>
                <form method='post' action='?page=tags_delete' style='display:inline; margin-left:8px;'
                      onsubmit='return confirm(\"Usunąć tag?\");'>
                  <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                  <input type='hidden' name='tag_id' value='" . $id . "' />
                  <button type='submit'>Usuń</button>
                </form>
              </td>";
        $h .= "</tr>";
    }

    $h .= "</table>";
    return $h;
}
