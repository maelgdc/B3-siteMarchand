<?php
require './info_bdd.php';
require './gestion_secrets.php';


if (isset($_GET["deco"])) {
    session_destroy();
    header("location:./index.php?page=acceuil");
    exit();
}

function verif_donnees(string $login, string $mdp, string $mdpConf, ?string $mail, ?string $tel): bool
{
    if (
        strlen($login) >= 4 &&
        preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^a-zA-Z0-9]).{12,}$/", $mdp) &&
        preg_match("/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/", $mail) || $mail == null &&
        preg_match("/^0[1-9][0-9]{8}$/", $tel) || $tel == null &&
        $mdp == $mdpConf
    ) {
        return True;
    } else return False;
}


$crypt_key = $_ENV['encryption'];

$pseudo = htmlspecialchars($_POST["pseudo"]);
$pseudo_chif = chiffrer_donnee($pseudo, $crypt_key);
$mdp = htmlspecialchars($_POST["mdp"]);
$mdp_hash = hasher_mdp($mdp, bin2hex(random_bytes(16)));
$mdpConf = htmlspecialchars($_POST["mdpConf"]);
$nom = htmlspecialchars($_POST["nom"]);
$nom_chif = chiffrer_donnee($nom, $crypt_key);
$prenom = htmlspecialchars($_POST["prenom"]);
$prenom_chif = chiffrer_donnee($prenom, $crypt_key);
$tel = htmlspecialchars($_POST["tel"] ?? null);
$tel_chif = chiffrer_donnee($tel, $crypt_key);
$mail = htmlspecialchars($_POST["email"] ?? null);
$mail_chif = chiffrer_donnee($mail, $crypt_key);
$clientTest = null;

try {
    $requete_sql = "SELECT * FROM client WHERE pseudo = :pseudo";

    $reponse = $mon_pdo->prepare($requete_sql);

    $reponse->execute([
        ':pseudo' => $pseudo_chif
    ]);

    $clientTest = $reponse->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $monException) {
    echo "Erreur SQL : " . $monException->getMessage();
}
if (!empty($clientTest)) {
    header("Location: ./index.php?page=inscription&erreur=".urlencode("3"));
    exit;
}
if (!verif_donnees($pseudo, $mdp, $mdpConf, $mail, $tel)) {
    header("location:./index.php?page=inscription&erreur=".urlencode("1"));
    exit();
} else {
    $resultat = false;
    try {
        $requeteInsertion = "INSERT INTO `client` (`IDCLIENT`, `PSEUDO`, `MDP`, `SEL`, `NOM`, `PRENOM`, `MAIL`, `TEL`) VALUES (NULL, :pseudo, :mdp, :sel, :nom, :prenom, :mail, :tel);";
        $statement = $mon_pdo->prepare($requeteInsertion);
        $resultat = $statement->execute([
            ":pseudo" => $pseudo_chif,
            ":mdp" => $mdp_hash['mdp'],
            ":sel" => $mdp_hash['sel'],
            ":nom" => $nom_chif,
            ":prenom" => $prenom_chif,
            ":mail" => $mail_chif,
            ":tel" => $tel_chif
        ]);
    } catch (PDOException $monException) {
        echo "Erreur SQL : " . $monException->getMessage();
        header("location:./index.php?page=inscription&erreur=".urlencode("2"));
        exit();
    }
    $requete_sql = "SELECT * FROM client WHERE pseudo=:pseudo_chif";
    $reponse = $mon_pdo->prepare($requete_sql);
    $reponse->execute([
        ':pseudo_chif' => $pseudo_chif
    ]);

    $resultat = $reponse->fetch(PDO::FETCH_ASSOC);

    $tmpPath = __DIR__ . '/tmp';
    if (is_dir($tmpPath)) {
        session_save_path($tmpPath);
    }
    session_start();
    $_SESSION['client'] = dechiffrer_donnee($resultat["PSEUDO"], $crypt_key);
    $_SESSION['idClient'] = $resultat["IDCLIENT"];
    header("location:./index.php?page=produit");
    exit();
}
