<?php
require_once 'functions.php';
session_destroy();
jsonResponse(true, null, 'Logout effettuato');
?>