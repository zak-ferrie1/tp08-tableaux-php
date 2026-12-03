<?php
$logiciels = [
    [
        "nom" => "Debian",
        "version" => "12.7",
        "licence" => "libre",
        "installe" => true,
        "support" => "LTS 2028"
    ],
    [
        "nom" => "Windows Server",
        "version" => "2022",
        "licence" => "propriétaire",
        "installe" => true,
        "support" => "Microsoft"
    ],
    [
        "nom" => "Packet Tracer",
        "version" => "8.2",
        "licence" => "propriétaire",
        "installe" => true
    ],
    [
        "nom" => "Proxmox VE",
        "version" => "8.3",
        "licence" => "libre",
        "installe" => false
    ]
];

$nbInstalles = 0;
$logicielsLibres = [];
$versionMax = 0;
$nomVersionMax = "";

echo "<table border='1'>";
echo "<tr><th>Logiciel</th><th>Version</th><th>Licence</th><th>Installé</th><th>Support</th></tr>";

foreach ($logiciels as $logiciel) {
    // Gestion de l'affichage installé / non installé
    if ($logiciel["installe"]) {
        $statut = "Oui";
        $nbInstalles++;
    } else {
        $statut = "Non";
    }

    // Récupération des logiciels libres
    if ($logiciel["licence"] === "libre") {
        $logicielsLibres[] = $logiciel["nom"];
    }

    // Extraction de la version majeure avec (int) et comparaison
    $versionMajeure = (int) $logiciel["version"];
    if ($versionMajeure > $versionMax) {
        $versionMax = $versionMajeure;
        $nomVersionMax = $logiciel["nom"];
    }

    // Vérification de la clé optionnelle "support"
    $support = array_key_exists("support", $logiciel) ? $logiciel["support"] : "Aucun";

    echo "<tr>";
    echo "<td>" . $logiciel["nom"] . "</td>";
    echo "<td>" . $logiciel["version"] . "</td>";
    echo "<td>" . $logiciel["licence"] . "</td>";
    echo "<td>" . $statut . "</td>";
    echo "<td>" . $support . "</td>";
    echo "</tr>";
}

echo "</table><br>";

echo "Nombre de logiciels installés : " . $nbInstalles . "<br>";
echo "Logiciels libres : " . implode(", ", $logicielsLibres) . "<br>";
echo "Version majeure la plus élevée : " . $nomVersionMax . " (v" . $versionMax . ")";