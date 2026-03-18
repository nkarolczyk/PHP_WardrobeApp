<?php
//widok szczegółów jednego ubrania, 
// ubranie + lista tagów przypietych, usuwa i dodaje tagi

function view_clothing_detail(
    int $userId,
    array $item,
    array $tagsOn,
    array $allTags,
    array $errors
): string {

    // id aktualnego ubrania
    $itemId = (int)$item['item_id'];
    $h = "";

    $h .= "<p><a href='?page=clothing&user_id=" . (int)$userId . "'>← Wróć do ubrań</a></p>";

    // dane ubrania
    $h .= "<h2>" . htmlspecialchars($item['name']) . "</h2>";
    $h .= "<p>Kategoria: <b>" . htmlspecialchars($item['category']) . "</b> | Kolor: <b>" . htmlspecialchars($item['color']) .
          "</b> | Rozmiar: <b>" . htmlspecialchars($item['size']) . "</b> | Stan: <b>" . htmlspecialchars($item['condition']) . "</b></p>";

    // błędy (np. brak taga)
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'><ul>";
        foreach ($errors as $e) {
            $h .= "<li>" . htmlspecialchars($e) . "</li>";
        }
        $h .= "</ul></div>";
    }

    // TAGI NA UBRANIE
    $h .= "<h3>Tagi tego ubrania</h3>";

    if (count($tagsOn) === 0) {
        $h .= "<p><i>Brak tagów.</i></p>";
    } else {
        $h .= "<ul>";
        foreach ($tagsOn as $t) {
            $tid = (int)$t['tag_id'];

            // usuwanie tagu z tego ubrania
            $h .= "<li>" . htmlspecialchars($t['tag_name']) . "
                <form method='post' action='?page=item_tag_remove' style='display:inline'>
                    <input type='hidden' name='user_id' value='" . (int)$userId . "' />
                    <input type='hidden' name='item_id' value='" . $itemId . "' />
                    <input type='hidden' name='tag_id' value='" . $tid . "' />
                    <button type='submit'>Usuń</button>
                </form>
            </li>";
        }
        $h .= "</ul>";
    }

    // DODAWANIE TAGU
    $h .= "<h3>Dodaj tag</h3>";
    $h .= "<form method='post' action='?page=item_tag_add'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    $h .= "<input type='hidden' name='item_id' value='" . $itemId . "' />";

    // lista wszystkich tagów
    $h .= "<select name='tag_id'>";
    $h .= "<option value='0'>-- wybierz --</option>";
    foreach ($allTags as $t) {
        $h .= "<option value='" . (int)$t['tag_id'] . "'>" . htmlspecialchars($t['tag_name']) . "</option>";
    }
    $h .= "</select>";

    $h .= "<button type='submit'>Dodaj</button>";
    $h .= "</form>";

    // CRUD tagów (admin)
    $h .= "<p><a href='?page=tags'>Zarządzaj tagami</a></p>";

    return $h;
}
