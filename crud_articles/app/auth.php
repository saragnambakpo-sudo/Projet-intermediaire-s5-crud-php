<?php
require_once __DIR__ . '/helpers.php';
function require_auth(){
start_session();
if (!isset($_SESSION['user_id'])) {
set_flash('error','Veuillez vous connecter.');
header('Location: login.php');
exit;
}
}