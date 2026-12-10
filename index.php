
<?php

require './info_bdd.php';
$page_autorise=['acceuil','produit','admin','connexion','connexionClient','connexionClient_exe','inscription','detailProduit','commande_exe','panier','gestionCommande_exe','commande','apropos','mentionLegales'];


if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 'acceuil';
}

// Vérification de la page demandée
if (!in_array($page, $page_autorise, true)) {
    http_response_code(404);
    include './404.php';
    exit;
}

include './header.php';
include './' . $page . '.php';
include './footer.php';

?>
