<?php

session_start();

/*
================================
REMOVE ALL SESSION DATA
================================
*/

$_SESSION = array();


/*
================================
DESTROY SESSION
================================
*/

session_destroy();



/*
================================
REDIRECT TO LOGIN PAGE
================================
*/

header("Location:index.php");

exit();

?>