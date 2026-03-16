<?php
// 1. Nou kòmanse sesyon an pou nou ka gen aksè ak sa ki te la yo
session_start();

// 2. Nou vide tout varyab ki nan sesyon an (tankou user_id, prenom, elatriye)
$_SESSION = array();

// 3. Si itilizatè a te gen yon cookie sesyon, nou detwi l tou pou plis sekirite
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4. Finalman, nou detwi sesyon an nèt sou sèvè a
session_destroy();

// 5. Nou voye itilizatè a tounen nan paj login lan otomatikman
header("Location: login.php");
exit();
?>