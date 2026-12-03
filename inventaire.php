<?php
$equipements = [
    [
        "nom" => "srv-web-01",
        "type" => "serveur",
        "memoireGo" => 16,
        "actif" => true,
        "adresseIp" => "192.168.10.11" // Clé présente
    ],
    [
        "nom" => "pc-sio-12",
        "type" => "poste",
        "memoireGo" => 8,
        "actif" => true
        // Pas de clé adresseIp ici
    ],
    [
        "nom" => "sw-etage-02",
        "type" => "commutateur",
        "memoireGo" => 2,
        "actif" => false,
        "adresseIp" => "192.168.10.254" // Clé présente
    ]
];

echo "<table border='1'>";
echo "<tr><th>Nom</th><th>Type</th><th>Mémoire</th><th>État</th><th>Adresse IP</th></tr>";

foreach ($equipements as $equipement) {
    $etat = $equipement["actif"] ? "ACTIF" : "INACTIF";

    // Vérification de l'existence de la clé "adresseIp"
    if (array_key_exists("adresseIp", $equipement)) {
        $ip = $equipement["adresseIp"];
    } else {
        $ip = "Adresse IP non renseignée";
    }

    echo "<tr>";
    echo "<td>" . $equipement["nom"] . "</td>";
    echo "<td>" . $equipement["type"] . "</td>";
    echo "<td>" . $equipement["memoireGo"] . " Go</td>";
    echo "<td>" . $etat . "</td>";
    echo "<td>" . $ip . "</td>";
    echo "</tr>";
}

echo "</table>";