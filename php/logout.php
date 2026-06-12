<?php

session_start();

session_destroy();

header("Location: ../login.html");
exit();

?>
<a href="php/logout.php">Logout</a>