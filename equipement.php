<?php
$equipement = [
    "nom" => "srv-web-01",
    "type" => "serveur",
    "memoireGo" => 16,
    "actif" => true
];
echo $equipement["nom"] . "<br>";
echo $equipement["memoireGo"] . " Go<br>";
var_dump($equipement["actif"]);

$equipement["memoireGo"] = 32;
$equipement["adresseIp"] = "192.168.10.11";
var_dump($equipement);