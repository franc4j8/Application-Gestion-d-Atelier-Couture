<?php
// Récupère la page de l'URL ou définit 'home' par défaut
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Liste des pages autorisées
$allowed_pages = ['home', 'addCmd', 'action', 'viewAlCmd', 'addCustomer', 'addFourniture', 'viewAlCustomer', 'viewAlFourniture', 'viewAlRendez_vous', 'viewsMesures', 'dash', 'UpdateMesure', 'notif'];

// Si la page n'est pas autorisée, redirige vers 'home'
if(!in_array($page, $allowed_pages)){
    $page = 'home';
}

// Inclut la vue correspondante
include "views/" . $page . ".php";
?>

