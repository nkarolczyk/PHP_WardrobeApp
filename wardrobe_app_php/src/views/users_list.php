<?php
// lista userów – tylko dla ADMIN
function view_users_list(array $users, int $currentUserId): string {
    $uidParam = "&user_id=$currentUserId";

    $h = "";
    $h .= "<p><a href='?page=users_new$uidParam' style='background:#333; color:#fff; padding:6px 12px; text-decoration:none; border-radius:4px;'>+ Dodaj nowego użytkownika</a></p>";

    if (!$users) {
        return $h . "<p><i>Brak użytkowników.</i></p>";
    }

    $h .= "<table border='1' cellpadding='8' cellspacing='0'>";
    $h .= "<tr><th>ID</th><th>Email</th><th>Nazwa</th><th>Rola</th><th>Akcje</th><th>Szybki skok</th></tr>";

    foreach ($users as $u) {
        $id = (int)$u['user_id'];
        $style = ($u['role'] === 'ADMIN') ? 'font-weight:bold; color:#b00;' : '';

        $h .= "<tr>";
        $h .= "<td>$id</td>";
        $h .= "<td>" . htmlspecialchars($u['email']) . "</td>";
        $h .= "<td>" . htmlspecialchars($u['display_name']) . "</td>";
        $h .= "<td style='$style'>" . htmlspecialchars($u['role']) . "</td>";

        // akcje (edytuj/usuń)
        $h .= "<td style='white-space:nowrap;'>";
        $h .= "<a href='?page=users_edit$uidParam&edit_user_id=$id'>Edytuj</a>";

        // nie kasujemy siebie (żeby admin nie stracił kontekstu)
        if ($id !== $currentUserId) {
            $h .= " <form method='post' action='?page=users_delete$uidParam' style='display:inline; margin-left:8px;' onsubmit='return confirm(\"Usunąć użytkownika ID $id?\");'>";
            $h .= "<input type='hidden' name='user_id' value='$currentUserId'/>";
            $h .= "<input type='hidden' name='delete_user_id' value='$id'/>";
            $h .= "<button type='submit' style='color:red;'>Usuń</button>";
            $h .= "</form>";
        } else {
            $h .= " <span style='color:#888;'>(To Ty)</span>";
        }
        $h .= "</td>";

        // szybkie przełączenie kontekstu
        $h .= "<td style='text-align:center;'>";
        if ($id !== $currentUserId) {
            $h .= "<a href='?page=clothing&user_id=$id' style='font-weight:bold; color:green;'>Przełącz</a>";
        } else {
            $h .= "<span style='color:#aaa;'>(aktywny)</span>";
        }
        $h .= "</td>";

        $h .= "</tr>";
    }

    $h .= "</table>";
    return $h;
}
