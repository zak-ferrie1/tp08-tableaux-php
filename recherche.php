<?php
$equipements = [
    ["nom" => "srv-web-01", "type" => "serveur", "memoireGo" => 16, "actif" => true],
    ["nom" => "pc-sio-12", "type" => "poste", "memoireGo" => 8, "actif" => true],
    ["nom" => "sw-etage-02", "type" => "commutateur", "memoireGo" => 2, "actif" => false],
    ["nom" => "srv-bdd-01", "type" => "serveur", "memoireGo" => 32, "actif" => true]
];

$nomRecherche = "pc-sio-12";
$equipementTrouve = null; // Par défaut, on n'a encore rien trouvé

foreach ($equipements as $equipement) {
    // === vérifie l'égalité stricte (même valeur et même type)
    if ($equipement["nom"] === $nomRecherche) {
        $equipementTrouve = $equipement;
    }
}

if ($equipementTrouve !== null) {
    echo "Équipement trouvé : " . $equipementTrouve["nom"] . " (" . $equipementTrouve["type"] . ")";
} else {
    echo "Équipement introuvable";
}