<?php
$equipements = [
    ["nom" => "srv-web-01", "type" => "serveur", "memoireGo" => 16, "actif" => true],
    ["nom" => "pc-sio-12", "type" => "poste", "memoireGo" => 8, "actif" => true],
    ["nom" => "sw-etage-02", "type" => "commutateur", "memoireGo" => 2, "actif" => false],
    ["nom" => "srv-bdd-01", "type" => "serveur", "memoireGo" => 32, "actif" => true]
];

// Initialisation des compteurs avant la boucle
$nombreEquipements = 0;
$nombreActifs = 0;
$memoireTotale = 0;
$memoireMaximale = 0;
$nomMemoireMaximale = "";

foreach ($equipements as $equipement) {
    // 1. Compte total
    $nombreEquipements++;

    // 2. Compte des actifs
    if ($equipement["actif"]) {
        $nombreActifs++;
    }

    // 3. Somme de la RAM
    $memoireTotale += $equipement["memoireGo"];

    // 4 & 5. Recherche du maximum : si l'équipement actuel bat le record, il devient le nouveau record
    if ($equipement["memoireGo"] > $memoireMaximale) {
        $memoireMaximale = $equipement["memoireGo"];
        $nomMemoireMaximale = $equipement["nom"];
    }
}

echo "Nombre total d'équipements : " . $nombreEquipements . "<br>";
echo "Équipements actifs : " . $nombreActifs . "<br>";
echo "Mémoire totale : " . $memoireTotale . " Go<br>";
echo "Mémoire maximale : " . $memoireMaximale . " Go (" . $nomMemoireMaximale . ")";