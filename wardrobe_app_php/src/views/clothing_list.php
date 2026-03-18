<?php

// widok lista ubrań użytkownika + akcje (szczegóły / edytuj / usuń)
function view_clothing_list(array $items, int $userId): string {

    $h = "";
    $h .= "<p>Lista ubrań dla user_id = <b>" . (int)$userId . "</b></p>";

    // link do dodania nowego ubrania
    $h .= "<p><a href='?page=clothing_new&user_id=" . (int)$userId . "'>+ Dodaj ubranie</a></p>";

    // jeśli brak danych to koniec
    if (count($items) === 0) {
        $h .= "<p><i>Brak ubrań.</i></p>";
        return $h;
    }

    // tabela z ubraniami
    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr>
            <th>ID</th>
            <th>Nazwa</th>
            <th>Kategoria</th>
            <th>Kolor</th>
            <th>Rozmiar</th>
            <th>Stan</th>
            <th>Akcje</th>
          </tr>";

    // jeden wiersz = jedno ubranie
    foreach ($items as $it) {
        $itemId = (int)$it['item_id'];

        $h .= "<tr>";
        $h .= "<td>" . $itemId . "</td>";
        $h .= "<td>" . htmlspecialchars($it['name']) . "</td>";
        $h .= "<td>" . htmlspecialchars($it['category']) . "</td>";
        $h .= "<td>" . htmlspecialchars($it['color']) . "</td>";
        $h .= "<td>" . htmlspecialchars($it['size']) . "</td>";
        $h .= "<td>" . htmlspecialchars($it['condition']) . "</td>";

        // akcje na ubraniu
        $h .= "<td style='white-space: nowrap;'>
                <a href='?page=clothing_item&user_id=" . (int)$userId . "&item_id=" . $itemId . "'>Szczegóły</a>
                <span style='margin:0 6px;'>|</span>
                <a href='?page=clothing_edit&user_id=" . (int)$userId . "&item_id=" . $itemId . "'>Edytuj</a>

                <!-- usuwanie: POST + confirm -->
                <form method='post' action='?page=clothing_delete' style='display:inline; margin-left:8px;'
                      onsubmit='return confirm(\"Usunąć to ubranie?\");'>
                    <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                    <input type='hidden' name='item_id' value='" . $itemId . "' />
                    <button type='submit'>Usuń</button>
                </form>
              </td>";

        $h .= "</tr>";
    }

    $h .= "</table>";
    return $h;
}
