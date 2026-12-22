<?php
/** Tests unitaires simples. */
require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';
$chargeurDeClasse = new App\Manga\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('App\Manga', __DIR__ . '/../src');
use App\Manga\Lib\Panier;
use App\Manga\Lib\MessageFlash;
use App\Manga\Modele\HTTP\Session;

$session = Session::getInstance();
$session->enregistrer('test', 'OK');
assert($session->contient('test'));
assert($session->lire('test') === 'OK');
$session->supprimer('test');
assert(!$session->contient('test'));

Panier::vider();
Panier::ajouter(1);
Panier::ajouter(1);
Panier::ajouter(2);
assert(Panier::lire() === [1 => 2, 2 => 1]);
assert(Panier::nombreArticles() === 3);
Panier::retirer(1);
assert(Panier::lire() === [2 => 1]);
assert(Panier::nombreArticles() === 1);
Panier::vider();
assert(Panier::lire() === []);

MessageFlash::ajouter('success', 'OK');
MessageFlash::ajouter('warning', 'Message');
$premiereLecture = MessageFlash::lireTousMessages();
assert($premiereLecture['success'] === ['OK']);
assert($premiereLecture['warning'] === ['Message']);
assert(MessageFlash::lireTousMessages() === ['success'=>[], 'info'=>[], 'warning'=>[], 'danger'=>[]]);
echo "Tests Session, Panier, MessageFlash : OK\n";
