<?php
/** Rendre utilisables les comptes de démonstration. */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Exécution en ligne de commande uniquement.');
}
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
$chargeurDeClasse = new App\Manga\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('App\Manga', __DIR__ . '/../src');
use App\Manga\Lib\MotDePasse;
use App\Manga\Modele\Repository\ConnexionBaseDeDonnees;

$comptes = [
    'demo_admin' => 'AdminDemo2026!',
    'demo_client' => 'ClientDemo2026!',
];
$pdo = ConnexionBaseDeDonnees::getPdo();
$requete = $pdo->prepare('UPDATE p_utilisateur SET mdpHache = :mdpHache WHERE login = :login');
foreach ($comptes as $login => $mdpClair) {
    $requete->execute(['login'=>$login, 'mdpHache'=>MotDePasse::hacher($mdpClair)]);
    if ($requete->rowCount() !== 1) echo "ATTENTION : compte $login introuvable.\n";
}
echo "Comptes de démonstration initialisés. Retirer ce script du serveur public.\n";
