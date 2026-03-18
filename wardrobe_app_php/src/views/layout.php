<?php
// WYGLAD STRON APLIKACJI

if (file_exists(__DIR__ . '/../users_repo.php')) {
    require_once __DIR__ . '/../users_repo.php';
} else {
    require_once __DIR__ . '/users_repo.php';
}

function render_layout(string $title, string $contentHtml): void {
    // pobranie ID usera (GET lub POST)
    if (isset($_GET['user_id'])) {
        $currentUserId = (int)$_GET['user_id'];
    } elseif (isset($_POST['user_id'])) {
        $currentUserId = (int)$_POST['user_id'];
    } else {
        $currentUserId = 1;
    }

    $currentUser = users_get_one($currentUserId);
    if (!$currentUser) {
        $currentUser = ['display_name' => 'Nieznany', 'role' => 'USER', 'user_id' => 0];
    }

    $allUsers = users_list_all();
    $isAdmin = ($currentUser['role'] === 'ADMIN');
    $uidParam = "&user_id=$currentUserId";

    $safeTitle = htmlspecialchars($title);

    echo "<!doctype html>";
    echo "<html lang='pl'><head>";
    echo "<meta charset='utf-8' />";
    echo "<meta name='viewport' content='width=device-width, initial-scale=1' />";
    echo "<title>{$safeTitle}</title>";
    echo "<style>
        :root{
            --bg: #f6f6f6;
            --card: #ffffff;
            --text: #1f2328;
            --muted: #6b7280;
            --line: #e5e7eb;
            --link: #0b63ce;
            --link-hover: #084a97;
            --danger: #b42318;
            --radius: 10px;
        }

        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Arial, sans-serif;
            color: var(--text);
            background: var(--bg);
        }

        .container {
            max-width: 1080px;
            margin: 24px auto;
            padding: 0 14px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: center;
            margin-bottom: 14px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .brand .app {
            font-size: 14px;
            color: var(--muted);
            letter-spacing: 0.2px;
        }
        .brand .who {
            font-size: 16px;
            font-weight: 600;
            line-height: 1.2;
        }

        .pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border: 1px solid var(--line);
            border-radius: 999px;
            background: #fff;
            color: var(--muted);
            font-size: 13px;
            white-space: nowrap;
        }

        .role-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            display: inline-block;
            background: #10b981; /* USER */
        }
        .role-dot.admin { background: #ef4444; }

        .switcher {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        select {
            padding: 7px 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }

        .nav {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid var(--line);
            border-radius: var(--radius);
            background: var(--card);
            margin-bottom: 16px;
        }

        .nav a {
            color: var(--link);
            text-decoration: none;
            font-weight: 500;
            padding: 6px 8px;
            border-radius: 8px;
        }
        .nav a:hover {
            background: #f2f4f7;
            color: var(--link-hover);
        }

        .nav .admin-label {
            margin-left: 8px;
            padding-left: 12px;
            border-left: 1px solid var(--line);
            color: var(--muted);
            font-weight: 600;
        }
        .nav a.admin {
            color: var(--danger);
        }
        .nav a.admin:hover {
            background: #fff1f2;
            color: #7a271a;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--line);
            border-radius: var(--radius);
            padding: 16px;
        }

        h1, h2, h3 { margin: 0 0 12px; }
        h2 {
            font-size: 20px;
            font-weight: 700;
            letter-spacing: -0.2px;
        }

        a { color: var(--link); }
        a:hover { color: var(--link-hover); }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            background: #fff;
        }
        th, td {
            border-bottom: 1px solid var(--line);
            padding: 10px 10px;
            text-align: left;
            vertical-align: top;
            font-size: 14px;
        }
        th {
            color: var(--muted);
            font-weight: 600;
            background: #fafafa;
        }
        tr:hover td { background: #fafafa; }

        input[type='text'], input[type='number'], input[type='url'], input[type='email'], input[type='password'], textarea {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid var(--line);
            border-radius: 8px;
            background: #fff;
            font-size: 14px;
        }
        textarea { min-height: 90px; }

        button, input[type='submit']{
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid var(--line);
            background: #fff;
            cursor: pointer;
            font-weight: 600;
        }
        button:hover, input[type='submit']:hover{
            background: #f3f4f6;
        }

        .muted { color: var(--muted); }
        .mt-8 { margin-top: 8px; }
        .mt-12 { margin-top: 12px; }
        .mb-12 { margin-bottom: 12px; }

        /* mobilki */
        @media (max-width: 760px) {
            .header { flex-direction: column; align-items: stretch; }
            .switcher { justify-content: space-between; }
            .pill { justify-content: center; }
        }
    </style>";
    echo "</head><body>";

    echo "<div class='container'>";

    // HEADER
    $dotClass = $isAdmin ? "role-dot admin" : "role-dot";
    $roleLabel = $isAdmin ? "ADMIN" : "USER";

    echo "<div class='header'>";
    echo "  <div class='brand'>";
    echo "    <div class='app'>Wardrobe App</div>";
    echo "    <div class='who'>" . htmlspecialchars($currentUser['display_name']) . "</div>";
    echo "  </div>";

    echo "  <div class='switcher'>";
    echo "    <span class='pill'><span class='{$dotClass}'></span>{$roleLabel} <span class='muted'>(ID: {$currentUserId})</span></span>";

    echo "    <form method='get' action='index.php' style='margin:0;'>";
    echo "      <input type='hidden' name='page' value='clothing' />";
    echo "      <select name='user_id' onchange='this.form.submit()'>";
    foreach ($allUsers as $u) {
        $sel = ((int)$u['user_id'] === (int)$currentUserId) ? 'selected' : '';
        $r = htmlspecialchars($u['role']);
        $dn = htmlspecialchars($u['display_name']);
        echo "<option value='{$u['user_id']}' {$sel}>{$dn} ({$r})</option>";
    }
    echo "      </select>";
    echo "      <noscript><button type='submit'>Zmień</button></noscript>";
    echo "    </form>";
    echo "  </div>";
    echo "</div>";

    // NAV
    echo "<div class='nav'>";
    echo "  <a href='?page=clothing{$uidParam}'>Szafa</a>";
    echo "  <a href='?page=outfits{$uidParam}'>Outfity</a>";
    echo "  <a href='?page=wishlist{$uidParam}'>Wishlist</a>";

    if ($isAdmin) {
        echo "  <span class='admin-label'>ADMIN</span>";
        echo "  <a class='admin' href='?page=tags{$uidParam}'>Tagi</a>";
        echo "  <a class='admin' href='?page=stores{$uidParam}'>Sklepy</a>";
        echo "  <a class='admin' href='?page=users{$uidParam}'>Użytkownicy</a>";
    }
    echo "</div>";

    // CONTENT
    echo "<div class='card'>";
    echo "<h2>{$safeTitle}</h2>";
    echo $contentHtml;
    echo "</div>";

    echo "</div>"; // container
    echo "</body></html>";
}
