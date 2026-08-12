<?php
    session_start();
    $_SESSION["usuario-id"] = null;

    session_destroy();

    header("Location: index.html");
    exit;
?>