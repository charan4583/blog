<?php
session_start();        // start session
session_unset();        // clear all session variables
session_destroy();      // destroy the session

// Redirect back to login page
header("Location: login.php");
exit;