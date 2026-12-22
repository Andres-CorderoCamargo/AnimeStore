<?php
namespace App\Manga\Lib;
use App\Manga\Modele\HTTP\Session;

/** TD9 : un message flash est supprimé dès la première lecture. */
class MessageFlash
{
    private static string $cleFlash = '_messagesFlash';

    private static function messagesVides(): array
    {
        return ['success' => [], 'info' => [], 'warning' => [], 'danger' => []];
    }
    private static function lireSession(): array
    {
        $session = Session::getInstance();
        return $session->contient(self::$cleFlash)
            ? $session->lire(self::$cleFlash)
            : self::messagesVides();
    }
    public static function ajouter(string $type, string $message): void
    {
        if (!array_key_exists($type, self::messagesVides())) return;
        $messages = self::lireSession();
        $messages[$type][] = $message;
        Session::getInstance()->enregistrer(self::$cleFlash, $messages);
    }
    public static function lireTousMessages(): array
    {
        $messages = self::lireSession();
        Session::getInstance()->enregistrer(self::$cleFlash, self::messagesVides());
        return $messages;
    }
}
