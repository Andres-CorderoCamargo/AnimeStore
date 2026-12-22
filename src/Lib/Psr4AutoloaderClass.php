<?php
namespace App\Manga\Lib;

/** Chargeur de classes PSR-4 de TD5 : register() puis addNamespace(). */
class Psr4AutoloaderClass
{
    private array $prefixes = [];
    private bool $debug;

    public function __construct(bool $debug = false)
    {
        $this->debug = $debug;
    }

    public function register(): void
    {
        spl_autoload_register([$this, 'loadClass']);
    }

    public function addNamespace(string $prefix, string $baseDir): void
    {
        $prefix = trim($prefix, '\\') . '\\';
        $this->prefixes[$prefix] = rtrim($baseDir, '/\\') . DIRECTORY_SEPARATOR;
    }

    private function loadClass(string $nomClasse): void
    {
        foreach ($this->prefixes as $prefix => $baseDir) {
            if (!str_starts_with($nomClasse, $prefix)) continue;
            $classeRelative = substr($nomClasse, strlen($prefix));
            $chemin = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $classeRelative) . '.php';
            if (is_file($chemin)) {
                if ($this->debug) error_log("Autoload : $nomClasse");
                require_once $chemin;
            }
            return;
        }
    }
}
