<?php
session_start();

/* destroy all session */
session_unset();
session_destroy();

/* delete remember me cookie (if exists) */
if(isset($_COOKIE['user'])){
    setcookie("user","",time()-3600,"/");
}

/* redirect to login page */
header("Location: login_regester.php");
exit();
?>