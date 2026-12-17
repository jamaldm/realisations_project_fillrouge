<?php
// Contrôleur : charge les fonctions, récupère les données, affiche le template
require_once 'fonctions.php';

$fonctionnalites = get_fonctionnalites();

require 'index-template.php';
