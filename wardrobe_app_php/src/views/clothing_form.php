<?php
// formularz dodawanie + edycja ubrania 

//NOWE UBRANIE
function view_clothing_form_new(int $userId, array $errors = [], array $old = []): string {
    return clothing_form_html(
        "Dodaj ubranie",
        "?page=clothing_create",
        $userId,
        null,
        $errors,
        $old
    );
}

//EDYCJA UBRANIA
function view_clothing_form_edit(int $userId, int $itemId, array $errors = [], array $old = []): string {
    return clothing_form_html(
        "Edytuj ubranie",
        "?page=clothing_update",
        $userId,
        $itemId,       
        $errors,
        $old
    );
}

// HTML DLA FORMULARZA
// tu jest cała logika formularza
function clothing_form_html(
    string $title,
    string $action,
    int $userId,
    ?int $itemId,
    array $errors,
    array $values
): string {

    // domyślne wartości + nadpisanie tym, co przyszło 
    $v = array_merge([
        'name' => '',
        'category' => '',
        'color' => '',
        'size' => '',
        'condition' => '',
        'photo_url' => '',
    ], $values);

    $h = "";

    // błędy
    if ($errors) {
        $h .= "<div style='border:1px solid #c00; padding:10px; margin:10px 0;'>";
        $h .= "<b>Popraw:</b><ul>";
        foreach ($errors as $e) {
            $h .= "<li>" . htmlspecialchars($e) . "</li>";
        }
        $h .= "</ul></div>";
    }

    $h .= "<form method='post' action='" . htmlspecialchars($action) . "'>";
    $h .= "<input type='hidden' name='user_id' value='" . (int)$userId . "' />";
    if ($itemId !== null) {
        $h .= "<input type='hidden' name='item_id' value='" . (int)$itemId . "' />";
    }

    //POLA FORMULARZA
    $h .= "<p>
            <label>Nazwa<br/>
            <input name='name' value='" . htmlspecialchars((string)$v['name']) . "' /></label>
          </p>";

    $h .= "<p>
            <label>Kategoria<br/>
            <input name='category' value='" . htmlspecialchars((string)$v['category']) . "' /></label>
          </p>";

    $h .= "<p>
            <label>Kolor<br/>
            <input name='color' value='" . htmlspecialchars((string)$v['color']) . "' /></label>
          </p>";

    $h .= "<p>
            <label>Rozmiar<br/>
            <input name='size' value='" . htmlspecialchars((string)$v['size']) . "' /></label>
          </p>";

    $h .= "<p>
            <label>Stan<br/>
            <input name='condition' value='" . htmlspecialchars((string)$v['condition']) . "' /></label>
          </p>";

    $h .= "<p>
            <label>Photo URL (opcjonalnie)<br/>
            <input name='photo_url' value='" . htmlspecialchars((string)$v['photo_url']) . "' /></label>
          </p>";

    // zapis i anuluj
    $h .= "<p>
            <button type='submit'>Zapisz</button>
            <a style='margin-left:10px;' href='?page=clothing&user_id=" . (int)$userId . "'>Anuluj</a>
          </p>";

    $h .= "</form>";
    return $h;
}
