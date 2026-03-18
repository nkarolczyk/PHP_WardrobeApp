<?php
// src/views/outfits_list.php

function view_outfits_list(array $outfits, int $userId): string {
    $h = "";
    $h .= "<p>Lista outfitów dla user_id = <b>" . (int)$userId . "</b></p>";
    $h .= "<p><a href='?page=outfits_new&user_id=" . (int)$userId . "'>+ Dodaj outfit</a></p>";

    if (count($outfits) === 0) {
        $h .= "<p><i>Brak outfitów.</i></p>";
        return $h;
    }

    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr>
            <th>ID</th>
            <th>Tytuł</th>
            <th>Okazja</th>
            <th>Sezon</th>
            <th>Akcje</th>
          </tr>";

    foreach ($outfits as $o) {
        $oid = (int)$o['outfit_id'];
        $h .= "<tr>";
        $h .= "<td>" . $oid . "</td>";
        $h .= "<td>" . htmlspecialchars($o['title']) . "</td>";
        $h .= "<td>" . htmlspecialchars($o['occasion']) . "</td>";
        $h .= "<td>" . htmlspecialchars($o['season']) . "</td>";

        $h .= "<td style='white-space:nowrap;'>
                <a href='?page=outfit&user_id=" . (int)$userId . "&outfit_id=" . $oid . "'>Szczegóły</a>
                <span style='margin:0 6px;'>|</span>
                <a href='?page=outfits_edit&user_id=" . (int)$userId . "&outfit_id=" . $oid . "'>Edytuj</a>
                <form method='post' action='?page=outfits_delete' style='display:inline; margin-left:8px;'
                      onsubmit='return confirm(\"Usunąć outfit?\");'>
                    <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                    <input type='hidden' name='outfit_id' value='" . $oid . "' />
                    <button type='submit'>Usuń</button>
                </form>
              </td>";

        $h .= "</tr>";
    }

    $h .= "</table>";
    return $h;
}
