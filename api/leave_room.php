<?php

require_once '../config/session.php';
require_once '../config/store.php';

if (isset($_SESSION['player_id'])) {
    removePlayer($_SESSION['player_id']);
}
session_destroy();

header('Location: ../index.php');
exit;
