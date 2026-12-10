<?php
// app/helpers.php
// 1) Échapper toute sortie HTML
function e($v){
return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
// 2) Démarrer la session si nécessaire
function start_session(){
if (session_status() === PHP_SESSION_NONE) {
session_start();
}
}
// 3) Flash message : stocké en session et affiché UNE fois
function set_flash($type, $message){
start_session();
$_SESSION['flash'] = ['type'=>$type, 'message'=>$message];
}
function get_flash(){
start_session();
if (!isset($_SESSION['flash'])) return null;
$f = $_SESSION['flash'];
unset($_SESSION['flash']);
return $f;
}