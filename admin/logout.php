<?php
// mengaktifkan session
session_start();
session_destroy();
header("Location: ../index.php?pesan=logout");
exit;
?>
