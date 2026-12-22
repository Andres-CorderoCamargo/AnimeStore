<?php
namespace App\Manga\Controleur;
use App\Manga\Lib\MessageFlash;

abstract class ControleurGenerique
{
    protected static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        $messagesFlash = MessageFlash::lireTousMessages();
        $configurationSite = parse_ini_file(__DIR__ . '/../Configuration/ConfigurationSite.ini', false, INI_SCANNER_RAW);
        $debug = filter_var($configurationSite['debug'] ?? false, FILTER_VALIDATE_BOOLEAN);
        require __DIR__ . '/../vue/vueGenerale.php';
    }
    public static function redirigerVersURL(string $url): never
    {
        header("Location: $url");
        exit();
    }
    // Copié du principe du TD9 : URL avec query string encodée.
    public static function rediriger(string $controleur = '', string $action = '', array $query = []): never
    {
        $tableauQueryString = [];
        if ($controleur !== '') $tableauQueryString[] = "controleur=$controleur";
        if ($action !== '') $tableauQueryString[] = "action=$action";
        foreach ($query as $name => $value) {
            $valueURL = rawurlencode((string)$value);
            $tableauQueryString[] = "$name=$valueURL";
        }
        $queryString = !empty($tableauQueryString) ? '?' . join('&', $tableauQueryString) : '';
        self::redirigerVersURL('controleurFrontal.php' . $queryString);
    }
}
