<?php
namespace App\Manga\Modele\Repository;

use PDO;

/** Singleton de connexion PDO, comme le TD2. */
class ConnexionBaseDeDonnees
{
    private static ?ConnexionBaseDeDonnees $instance = null;
    private PDO $pdo;

    private function __construct()
    {
        $fichier = __DIR__ . '/../../Configuration/ConfigurationBaseDeDonnees.ini';
        if (!is_file($fichier)) {
            throw new \RuntimeException('Fichier ConfigurationBaseDeDonnees.ini absent.');
        }
        $config = parse_ini_file($fichier, false, INI_SCANNER_RAW);
        if ($config === false) {
            throw new \RuntimeException('Erreur de lecture de la configuration MySQL.');
        }
        $nomHote = $config['nomHote'];
        $nomBaseDeDonnees = $config['nomBaseDeDonnees'];
        $port = $config['port'];
        $login = $config['login'];
        $motDePasse = $config['motDePasse'];
        $this->pdo = new PDO("mysql:host=$nomHote;port=$port;dbname=$nomBaseDeDonnees;charset=utf8mb4", $login, $motDePasse);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    }

    private static function getInstance(): ConnexionBaseDeDonnees
    {
        if (is_null(self::$instance)) {
            self::$instance = new ConnexionBaseDeDonnees();
        }
        return self::$instance;
    }

    public static function getPdo(): PDO
    {
        return self::getInstance()->pdo;
    }
}
