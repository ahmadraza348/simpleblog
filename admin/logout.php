<?php
session_start();

// Unset specific session variables
unset($_SESSION['USER_ID']);
unset($_SESSION['SESSION_EMAIL']);

// Destroy the entire session
session_destroy();

header("Location: index.php");
