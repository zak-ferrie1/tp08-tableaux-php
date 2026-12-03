<?php

$equipements = [
    ["nom" => "srv-web-01", "memoireGo" => 16, "actif" => true],
    ["nom" => "pc-sio-12", "memoireGo" => 8, "actif" => true],
    ["nom" => "sw-etage-02", "memoireGo" => 2, "actif" => false]
];

$nombreActifs = 0;
$memoireMaximale = 0;

foreach ($equipements as $equipement) {
    echo $equipement["nom"] . "<br>"; // Correction 1 : sans 's'

    if ($equipement["actif"]) { // Correction 2 : sans '!'
        $nombreActifs++;
    }

    if ($equipement["memoireGo"] > $memoireMaximale) { // Correction 3 : '>' au lieu de '<'
        $memoireMaximale = $equipement["memoireGo"];
    }
}

echo "Actifs : " . $nombreActifs . "<br>";
echo "Mémoire maximale : " . $memoireMaximale . " Go";