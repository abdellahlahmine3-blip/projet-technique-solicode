<?php

function get_derniers_cartes() {
    $fichier = __DIR__ . '/data/cartes.json';
    
    // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }
    
    // 2. Lecture du fichier texte
    $contenu_json = file_get_contents($fichier);
    
    // 3. Décodage en tableau associatif
    $cartes = json_decode($contenu_json, true);
    
    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($cartes) ? $cartes : [];
}
