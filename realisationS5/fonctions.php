<?php
/**
 * Lit un fichier JSON et retourne son contenu sous forme de tableau.
 * Retourne [] si le fichier n'existe pas ou si le JSON est invalide.
 */
function lire_json($chemin) {
    if (!file_exists($chemin)) {
        return [];
    }
    $contenu = file_get_contents($chemin);
    $donnees = json_decode($contenu, true);
    return is_array($donnees) ? $donnees : [];
}

/**
 * Retourne la liste des fonctionnalités de SkillSwap.
 */
function get_fonctionnalites() {
    return lire_json(__DIR__ . '/data/fonctionnalites.json');
}
