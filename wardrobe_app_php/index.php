<?php
// wszystko tu sie dzieje (USER tylko swoje dane, ADMIN dodatkowo słowniki: tags, stores, users)

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

function require_first_existing(string $pathA, string $pathB): void {
    if (file_exists($pathA)) {
        require_once $pathA;
        return;
    }
    if (file_exists($pathB)) {
        require_once $pathB;
        return;
    }
    throw new RuntimeException("Brak pliku: $pathA ani $pathB");
}

// REPO
require_first_existing(__DIR__ . '/src/db.php', __DIR__ . '/db.php');
require_first_existing(__DIR__ . '/src/users_repo.php', __DIR__ . '/users_repo.php');
require_first_existing(__DIR__ . '/src/clothing_items_repo.php', __DIR__ . '/clothing_items_repo.php');
require_first_existing(__DIR__ . '/src/outfits_repo.php', __DIR__ . '/outfits_repo.php');
require_first_existing(__DIR__ . '/src/tags_repo.php', __DIR__ . '/tags_repo.php');
require_first_existing(__DIR__ . '/src/stores_repo.php', __DIR__ . '/stores_repo.php');
require_first_existing(__DIR__ . '/src/wishlist_repo.php', __DIR__ . '/wishlist_repo.php');

// VIEWS
require_first_existing(__DIR__ . '/src/views/layout.php', __DIR__ . '/layout.php');
require_first_existing(__DIR__ . '/src/views/clothing_list.php', __DIR__ . '/clothing_list.php');
require_first_existing(__DIR__ . '/src/views/clothing_form.php', __DIR__ . '/clothing_form.php');
require_first_existing(__DIR__ . '/src/views/clothing_detail.php', __DIR__ . '/clothing_detail.php');

require_first_existing(__DIR__ . '/src/views/outfits_list.php', __DIR__ . '/outfits_list.php');
require_first_existing(__DIR__ . '/src/views/outfit_form.php', __DIR__ . '/outfit_form.php');
require_first_existing(__DIR__ . '/src/views/outfit_detail.php', __DIR__ . '/outfit_detail.php');

require_first_existing(__DIR__ . '/src/views/wishlist_list.php', __DIR__ . '/wishlist_list.php');
require_first_existing(__DIR__ . '/src/views/wishlist_form.php', __DIR__ . '/wishlist_form.php');
require_first_existing(__DIR__ . '/src/views/wishlist_detail.php', __DIR__ . '/wishlist_detail.php');

require_first_existing(__DIR__ . '/src/views/tags_list.php', __DIR__ . '/tags_list.php');
require_first_existing(__DIR__ . '/src/views/tag_form.php', __DIR__ . '/tag_form.php');
require_first_existing(__DIR__ . '/src/views/stores_list.php', __DIR__ . '/stores_list.php');
require_first_existing(__DIR__ . '/src/views/store_form.php', __DIR__ . '/store_form.php');

// ADMIN: users
require_first_existing(__DIR__ . '/src/views/users_list.php', __DIR__ . '/users_list.php');
require_first_existing(__DIR__ . '/src/views/user_form.php', __DIR__ . '/user_form.php');


// KONTEKST UYTKOWNIKA
// nie ma prawdziwego logowania - przełączanie user_id z URL / hidden input
if (isset($_GET['user_id'])) {
    $userId = (int)$_GET['user_id'];
} elseif (isset($_POST['user_id'])) {
    $userId = (int)$_POST['user_id'];
} else {
    $userId = 1;
}

$currentUser = users_get_one($userId);
if (!$currentUser) {
    $all = users_list_all();
    if ($all) {
        $userId = (int)$all[0]['user_id'];
        $currentUser = $all[0];
    } else {
        die('Brak użytkowników w bazie. Dodaj ich przez SQL.');
    }
}

$role = (string)$currentUser['role'];
$isAdmin = ($role === 'ADMIN');

$page = $_GET['page'] ?? 'clothing';

// AUTORYZACJA - STRONY TYLKO DLA ADMIN
$adminPages = [
    // tags
    'tags', 'tags_new', 'tags_edit', 'tags_delete', 'tags_create', 'tags_update',
    // stores
    'stores', 'stores_new', 'stores_edit', 'stores_delete', 'stores_create', 'stores_update',
    // users
    'users', 'users_new', 'users_edit', 'users_create', 'users_update', 'users_delete',
];

if (in_array($page, $adminPages, true) && !$isAdmin) {
    render_layout(
        'Brak uprawnień',
        "<div style='padding:20px; border:1px solid red; color:red;'>
            <h3>Odmowa dostępu</h3>
            <p>Jesteś jako <b>USER</b> (ID: " . (int)$userId . ").<br>
            Tylko <b>ADMIN</b> może zarządzać tagami, sklepami i użytkownikami.</p>
            <p><a href='?page=clothing&user_id=" . (int)$userId . "'>Wróć do swojej szafy</a></p>
         </div>"
    );
    exit;
}


try {

    // USERS (ADMIN)
    if ($page === 'users') {
        $users = users_list_all();
        render_layout('Użytkownicy', view_users_list($users, $userId));
        exit;
    }

    if ($page === 'users_new') {
        render_layout('Dodaj użytkownika', view_user_form_new($userId, [], []));
        exit;
    }

    if ($page === 'users_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'email'        => $_POST['email'] ?? '',
            'display_name' => $_POST['display_name'] ?? '',
            'role'         => $_POST['role'] ?? 'USER',
            'password'     => $_POST['password'] ?? '',
        ];

        $err = user_validate($data, true);
        if ($err) {
            render_layout('Błąd', view_user_form_new($userId, $err, $data));
            exit;
        }

        users_create($data);
        header("Location: ?page=users&user_id=$userId");
        exit;
    }

    if ($page === 'users_edit') {
        $editUserId = (int)($_GET['edit_user_id'] ?? 0);
        $u = users_get_one_with_hash($editUserId);
        if (!$u) {
            render_layout('Błąd', '<p>Brak użytkownika.</p>');
            exit;
        }

        $old = [
            'email'        => $u['email'],
            'display_name' => $u['display_name'],
            'role'         => $u['role'],
        ];

        render_layout('Edycja użytkownika', view_user_form_edit($userId, $editUserId, [], $old));
        exit;
    }

    if ($page === 'users_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'edit_user_id' => (int)($_POST['edit_user_id'] ?? 0),
            'email'        => $_POST['email'] ?? '',
            'display_name' => $_POST['display_name'] ?? '',
            'role'         => $_POST['role'] ?? 'USER',
            'password'     => $_POST['password'] ?? '', // opcjonalne
        ];

        $err = user_validate($data, false);
        if ($err) {
            render_layout('Błąd', view_user_form_edit($userId, (int)$data['edit_user_id'], $err, $data));
            exit;
        }

        users_update($data);
        header("Location: ?page=users&user_id=$userId");
        exit;
    }

    if ($page === 'users_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $deleteUserId = (int)($_POST['delete_user_id'] ?? 0);
        if ($deleteUserId > 0 && $deleteUserId !== $userId) {
            users_delete($deleteUserId);
        }
        header("Location: ?page=users&user_id=$userId");
        exit;
    }


    // CLOTHING (USER TYLKO SWOJE)
    if ($page === 'clothing') {
        $items = clothing_list_by_user($userId);
        render_layout('Szafa', view_clothing_list($items, $userId));
        exit;
    }

    if ($page === 'clothing_item') {
        $itemId = (int)($_GET['item_id'] ?? 0);
        $item = clothing_get_one($userId, $itemId);
        if (!$item) {
            render_layout('Błąd', '<p>Brak ubrania lub nie masz dostępu.</p>');
            exit;
        }

        render_layout(
            'Ubranie: ' . $item['name'],
            view_clothing_detail(
                $userId,
                $item,
                item_tags_list($userId, $itemId),
                tags_list_all(),
                []
            )
        );
        exit;
    }

    if ($page === 'item_tag_add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $itemId = (int)($_POST['item_id'] ?? 0);
        $tid = (int)($_POST['tag_id'] ?? 0);
        if ($itemId > 0 && $tid > 0) {
            item_tag_add($userId, $itemId, $tid);
        }
        header("Location: ?page=clothing_item&user_id=$userId&item_id=$itemId");
        exit;
    }

    if ($page === 'item_tag_remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $itemId = (int)($_POST['item_id'] ?? 0);
        $tid = (int)($_POST['tag_id'] ?? 0);
        if ($itemId > 0 && $tid > 0) {
            item_tag_remove($userId, $itemId, $tid);
        }
        header("Location: ?page=clothing_item&user_id=$userId&item_id=$itemId");
        exit;
    }

    if ($page === 'clothing_new') {
        render_layout('Dodaj ubranie', view_clothing_form_new($userId, []));
        exit;
    }

    if ($page === 'clothing_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'user_id'   => $userId,
            'name'      => $_POST['name'] ?? '',
            'category'  => $_POST['category'] ?? '',
            'color'     => $_POST['color'] ?? '',
            'size'      => $_POST['size'] ?? '',
            'condition' => $_POST['condition'] ?? '',
            'photo_url' => $_POST['photo_url'] ?? '',
        ];
        $err = clothing_validate($data);
        if ($err) {
            render_layout('Błąd', view_clothing_form_new($userId, $err, $data));
            exit;
        }
        clothing_create($data);
        header("Location: ?page=clothing&user_id=$userId");
        exit;
    }

    if ($page === 'clothing_edit') {
        $iid = (int)($_GET['item_id'] ?? 0);
        $item = clothing_get_one($userId, $iid);
        if (!$item) {
            render_layout('Błąd', '<p>Brak ubrania lub nie masz dostępu.</p>');
            exit;
        }
        render_layout('Edycja ubrania', view_clothing_form_edit($userId, $iid, [], $item));
        exit;
    }

    if ($page === 'clothing_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $iid = (int)($_POST['item_id'] ?? 0);
        $data = [
            'user_id'   => $userId,
            'item_id'   => $iid,
            'name'      => $_POST['name'] ?? '',
            'category'  => $_POST['category'] ?? '',
            'color'     => $_POST['color'] ?? '',
            'size'      => $_POST['size'] ?? '',
            'condition' => $_POST['condition'] ?? '',
            'photo_url' => $_POST['photo_url'] ?? '',
        ];
        $err = clothing_validate($data);
        if ($err) {
            render_layout('Błąd', view_clothing_form_edit($userId, $iid, $err, $data));
            exit;
        }
        clothing_update($data);
        header("Location: ?page=clothing&user_id=$userId");
        exit;
    }

    if ($page === 'clothing_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $iid = (int)($_POST['item_id'] ?? 0);
        if ($iid > 0) {
            clothing_delete($userId, $iid);
        }
        header("Location: ?page=clothing&user_id=$userId");
        exit;
    }


    // OUTFITS USER
    if ($page === 'outfits') {
        $outfits = outfits_list_by_user($userId);
        render_layout('Outfity', view_outfits_list($outfits, $userId));
        exit;
    }

    if ($page === 'outfits_new') {
        render_layout('Dodaj outfit', view_outfit_form_new($userId, [], []));
        exit;
    }

    if ($page === 'outfits_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'user_id'    => $userId,
            'title'      => $_POST['title'] ?? '',
            'occasion'   => $_POST['occasion'] ?? '',
            'season'     => $_POST['season'] ?? '',
            'photo_url'  => $_POST['photo_url'] ?? '',
        ];
        $err = outfit_validate($data);
        if ($err) {
            render_layout('Błąd', view_outfit_form_new($userId, $err, $data));
            exit;
        }
        $newId = outfits_create($data);
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$newId");
        exit;
    }

    if ($page === 'outfits_edit') {
        $oid = (int)($_GET['outfit_id'] ?? 0);
        $o = outfits_get_one($userId, $oid);
        if (!$o) {
            render_layout('Błąd', '<p>Brak outfitu lub nie masz dostępu.</p>');
            exit;
        }
        render_layout('Edycja outfitu', view_outfit_form_edit($userId, $oid, [], $o));
        exit;
    }

    if ($page === 'outfits_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        $data = [
            'user_id'   => $userId,
            'outfit_id' => $oid,
            'title'     => $_POST['title'] ?? '',
            'occasion'  => $_POST['occasion'] ?? '',
            'season'    => $_POST['season'] ?? '',
            'photo_url' => $_POST['photo_url'] ?? '',
        ];
        $err = outfit_validate($data);
        if ($err) {
            render_layout('Błąd', view_outfit_form_edit($userId, $oid, $err, $data));
            exit;
        }
        outfits_update($data);
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$oid");
        exit;
    }

    if ($page === 'outfits_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        if ($oid > 0) {
            outfits_delete($userId, $oid);
        }
        header("Location: ?page=outfits&user_id=$userId");
        exit;
    }

    if ($page === 'outfit') {
        $oid = (int)($_GET['outfit_id'] ?? 0);
        $o = outfits_get_one($userId, $oid);
        if (!$o) {
            render_layout('Błąd', '<p>Brak outfitu lub nie masz dostępu.</p>');
            exit;
        }

        $itemsIn = outfit_items_list($userId, $oid);
        $allItems = clothing_list_by_user($userId);
        $tagsOn = outfit_tags_list($userId, $oid);
        $allTags = tags_list_all();

        render_layout(
            'Outfit: ' . $o['title'],
            view_outfit_detail($userId, $o, $itemsIn, $allItems, $tagsOn, $allTags, [])
        );
        exit;
    }

    if ($page === 'outfit_item_add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        $iid = (int)($_POST['item_id'] ?? 0);
        $layer = (int)($_POST['layer_order'] ?? 0);
        if ($oid > 0 && $iid > 0 && $layer > 0) {
            outfit_item_add($userId, $oid, $iid, $layer);
        }
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$oid");
        exit;
    }

    if ($page === 'outfit_item_remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        $iid = (int)($_POST['item_id'] ?? 0);
        if ($oid > 0 && $iid > 0) {
            outfit_item_remove($userId, $oid, $iid);
        }
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$oid");
        exit;
    }

    if ($page === 'outfit_tag_add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        $tid = (int)($_POST['tag_id'] ?? 0);
        if ($oid > 0 && $tid > 0) {
            outfit_tag_add($userId, $oid, $tid);
        }
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$oid");
        exit;
    }

    if ($page === 'outfit_tag_remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $oid = (int)($_POST['outfit_id'] ?? 0);
        $tid = (int)($_POST['tag_id'] ?? 0);
        if ($oid > 0 && $tid > 0) {
            outfit_tag_remove($userId, $oid, $tid);
        }
        header("Location: ?page=outfit&user_id=$userId&outfit_id=$oid");
        exit;
    }


    // WISHLIST USER
    if ($page === 'wishlist') {
        $w = wishlist_list_by_user($userId);
        render_layout('Lista życzeń', view_wishlist_list($w, $userId));
        exit;
    }

    if ($page === 'wishlist_new') {
        render_layout('Dodaj do listy życzeń', view_wishlist_form_new($userId, [], []));
        exit;
    }

    if ($page === 'wishlist_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'user_id'      => $userId,
            'name'         => $_POST['name'] ?? '',
            'category'     => $_POST['category'] ?? '',
            'target_color' => $_POST['target_color'] ?? '',
            'budget_max'   => $_POST['budget_max'] ?? '',
            'priority'     => $_POST['priority'] ?? 1,
            'status'       => $_POST['status'] ?? '',
        ];
        $err = wishlist_validate($data);
        if ($err) {
            render_layout('Błąd', view_wishlist_form_new($userId, $err, $data));
            exit;
        }
        $newId = wishlist_create($data);
        header("Location: ?page=wishlist_detail&user_id=$userId&wish_id=$newId");
        exit;
    }

    if ($page === 'wishlist_edit') {
        $wid = (int)($_GET['wish_id'] ?? 0);
        $it = wishlist_get_one($userId, $wid);
        if (!$it) {
            render_layout('Błąd', '<p>Brak wpisu wishlist lub nie masz dostępu.</p>');
            exit;
        }
        render_layout('Edycja wishlist', view_wishlist_form_edit($userId, $wid, [], $it));
        exit;
    }

    if ($page === 'wishlist_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $wid = (int)($_POST['wish_id'] ?? 0);
        $data = [
            'user_id'      => $userId,
            'wish_id'      => $wid,
            'name'         => $_POST['name'] ?? '',
            'category'     => $_POST['category'] ?? '',
            'target_color' => $_POST['target_color'] ?? '',
            'budget_max'   => $_POST['budget_max'] ?? '',
            'priority'     => $_POST['priority'] ?? 1,
            'status'       => $_POST['status'] ?? '',
        ];
        $err = wishlist_validate($data);
        if ($err) {
            render_layout('Błąd', view_wishlist_form_edit($userId, $wid, $err, $data));
            exit;
        }
        wishlist_update($data);
        header("Location: ?page=wishlist&user_id=$userId");
        exit;
    }

    if ($page === 'wishlist_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $wid = (int)($_POST['wish_id'] ?? 0);
        if ($wid > 0) {
            wishlist_delete($userId, $wid);
        }
        header("Location: ?page=wishlist&user_id=$userId");
        exit;
    }

    if ($page === 'wishlist_item' || $page === 'wishlist_detail') {
        $wid = (int)($_GET['wish_id'] ?? 0);
        $it = wishlist_get_one($userId, $wid);
        if (!$it) {
            render_layout('Błąd', '<p>Brak wpisu wishlist lub nie masz dostępu.</p>');
            exit;
        }

        $linked = wishlist_stores_list($userId, $wid);
        $allStores = stores_list_all();

        render_layout(
            'Wishlist: ' . $it['name'],
            view_wishlist_detail($userId, $it, $linked, $allStores, $isAdmin)
        );
        exit;
    }

    if ($page === 'wishlist_store_add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $wid = (int)($_POST['wish_id'] ?? 0);
        $sid = (int)($_POST['store_id'] ?? 0);
        if ($wid > 0 && $sid > 0) {
            wishlist_store_add($userId, $wid, $sid);
        }
        header("Location: ?page=wishlist_detail&user_id=$userId&wish_id=$wid");
        exit;
    }

    if ($page === 'wishlist_store_remove' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $wid = (int)($_POST['wish_id'] ?? 0);
        $sid = (int)($_POST['store_id'] ?? 0);
        if ($wid > 0 && $sid > 0) {
            wishlist_store_remove($userId, $wid, $sid);
        }
        header("Location: ?page=wishlist_detail&user_id=$userId&wish_id=$wid");
        exit;
    }


    // TAGS ADMIN
    if ($page === 'tags') {
        $tags = tags_list_all();
        render_layout('Tagi', view_tags_list($tags, $userId));
        exit;
    }

    if ($page === 'tags_new') {
        render_layout('Dodaj tag', view_tag_form_new($userId, [], []));
        exit;
    }

    if ($page === 'tags_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = ['tag_name' => $_POST['tag_name'] ?? ''];
        $err = tag_validate($data);
        if ($err) {
            render_layout('Błąd', view_tag_form_new($userId, $err, $data));
            exit;
        }
        tags_create((string)$data['tag_name']);
        header("Location: ?page=tags&user_id=$userId");
        exit;
    }

    if ($page === 'tags_edit') {
        $tid = (int)($_GET['tag_id'] ?? 0);
        $t = tags_get_one($tid);
        if (!$t) {
            render_layout('Błąd', '<p>Brak tagu.</p>');
            exit;
        }
        render_layout('Edycja tagu', view_tag_form_edit($userId, $tid, [], $t));
        exit;
    }

    if ($page === 'tags_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $tid = (int)($_POST['tag_id'] ?? 0);
        $data = ['tag_id' => $tid, 'tag_name' => $_POST['tag_name'] ?? ''];
        $err = tag_validate($data);
        if ($err) {
            render_layout('Błąd', view_tag_form_edit($userId, $tid, $err, $data));
            exit;
        }
        tags_update($tid, (string)$data['tag_name']);
        header("Location: ?page=tags&user_id=$userId");
        exit;
    }

    if ($page === 'tags_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $tid = (int)($_POST['tag_id'] ?? 0);
        if ($tid > 0) {
            tags_delete($tid);
        }
        header("Location: ?page=tags&user_id=$userId");
        exit;
    }


    // STORES ADMIN
    if ($page === 'stores') {
        $stores = stores_list_all();
        render_layout('Sklepy', view_stores_list($stores, $userId));
        exit;
    }

    if ($page === 'stores_new') {
        render_layout('Dodaj sklep', view_store_form_new($userId, [], []));
        exit;
    }

    if ($page === 'stores_create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = [
            'name' => $_POST['name'] ?? '',
            'type' => $_POST['type'] ?? '',
            'url'  => $_POST['url'] ?? '',
        ];
        $err = store_validate($data);
        if ($err) {
            render_layout('Błąd', view_store_form_new($userId, $err, $data));
            exit;
        }
        stores_create($data);
        header("Location: ?page=stores&user_id=$userId");
        exit;
    }

    if ($page === 'stores_edit') {
        $sid = (int)($_GET['store_id'] ?? 0);
        $s = stores_get_one($sid);
        if (!$s) {
            render_layout('Błąd', '<p>Brak sklepu.</p>');
            exit;
        }
        render_layout('Edycja sklepu', view_store_form_edit($userId, $sid, [], $s));
        exit;
    }

    if ($page === 'stores_update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $sid = (int)($_POST['store_id'] ?? 0);
        $data = [
            'store_id' => $sid,
            'name'     => $_POST['name'] ?? '',
            'type'     => $_POST['type'] ?? '',
            'url'      => $_POST['url'] ?? '',
        ];
        $err = store_validate($data);
        if ($err) {
            render_layout('Błąd', view_store_form_edit($userId, $sid, $err, $data));
            exit;
        }
        stores_update($data);
        header("Location: ?page=stores&user_id=$userId");
        exit;
    }

    if ($page === 'stores_delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $sid = (int)($_POST['store_id'] ?? 0);
        if ($sid > 0) {
            stores_delete($sid);
        }
        header("Location: ?page=stores&user_id=$userId");
        exit;
    }


    //FALLBACK BLAD
    render_layout('404', '<p>Strona nie istnieje.</p>');

} catch (Throwable $e) {
    render_layout('Błąd aplikacji', '<pre>' . htmlspecialchars($e->getMessage()) . '</pre>');
}
