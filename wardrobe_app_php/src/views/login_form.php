<?php

function view_login_form(string $error = ''): string {
    $h = "<!doctype html><html lang='pl'><head><meta charset='utf-8'><title>Logowanie</title>";
    $h .= "<style>
            body { font-family: sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
            .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 300px; }
            input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
            button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
            button:hover { background: #0056b3; }
            .error { color: red; font-size: 0.9em; margin-bottom: 10px; text-align: center; }
            .hint { font-size: 0.8em; color: #666; margin-top: 15px; background: #eee; padding: 10px; border-radius: 4px; }
           </style>";
    $h .= "</head><body>";

    $h .= "<div class='login-box'>";
    $h .= "<h2 style='text-align:center; margin-top:0;'>Zaloguj się</h2>";

    if ($error) {
        $h .= "<div class='error'>" . htmlspecialchars($error) . "</div>";
    }

    $h .= "<form method='post' action='?page=login_check'>";
    $h .= "<input type='text' name='email' placeholder='Email (np. admin@example.com)' required autofocus />";
    $h .= "<input type='password' name='password' placeholder='Hasło (np. hash3)' required />";
    $h .= "<button type='submit'>Zaloguj</button>";
    $h .= "</form>";

    //TO WGLE NIE DZIALA Z TYM HASHEM EJSZCZE 
    $h .= "<div class='hint'>
            <b>Dane testowe:</b><br/>
            Admin: admin@example.com / hash3<br/>
            User: natalia@example.com / hash1
           </div>";

    $h .= "</div>";
    $h .= "</body></html>";

    return $h;
}