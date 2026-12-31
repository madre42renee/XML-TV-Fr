<?php

/**
 * Donne aux sources du guide les identifiants de notre playlist.
 *
 * XML-TV-Fr garde d'anciens noms (RMC Story y est « Numero23.fr »). Plutôt que de changer
 * la playlist, donc de perdre les favoris, config/alias.json dit sous quel nom chercher.
 * À lancer avant « php manager.php export ». Ne remplace jamais une entrée existante.
 */

declare(strict_types=1);

$racine = dirname(__DIR__);
$alias = json_decode((string) file_get_contents($racine . '/config/alias.json'), true, 512, JSON_THROW_ON_ERROR);
$trouves = [];
foreach (glob($racine . '/resources/channel_config/*.json') ?: [] as $fichier) {
    $chaines = json_decode((string) file_get_contents($fichier), true, 512, JSON_THROW_ON_ERROR);
    $change = false;
    foreach ($alias as $voulu => $anciens) {
        if (isset($chaines[$voulu])) {
            continue;
        }
        foreach ($anciens as $ancien) {
            if (isset($chaines[$ancien])) {
                $chaines[$voulu] = $chaines[$ancien];
                $trouves[$voulu] = ($trouves[$voulu] ?? 0) + 1;
                $change = true;
                break;
            }
        }
    }
    if ($change) {
        file_put_contents($fichier, json_encode($chaines, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
foreach (array_keys($alias) as $voulu) {
    echo $voulu, ' : ', $trouves[$voulu] ?? 0, " source(s)\n";
}
