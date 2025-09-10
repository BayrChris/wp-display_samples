<?php
// URL zur offiziellen Font Awesome Icon-Metadatei
$url = 'https://raw.githubusercontent.com/FortAwesome/Font-Awesome/6.x/metadata/icons.json';

// JSON laden
$json = file_get_contents($url);
if (!$json) {
    die("Fehler beim Laden der Font Awesome Daten.");
}

// JSON dekodieren
$data = json_decode($json, true);
if (!$data) {
    die("Fehler beim Dekodieren der JSON-Daten.");
}

// Neue Datenstruktur aufbauen
$export = [];

foreach ($data as $name => $icon) {
    $unicode = $icon['unicode'] ?? '';
    $styles = $icon['styles'] ?? [];

    foreach ($styles as $style) {
        $export[] = [
            'class' => "fa-$style fa-$name",
            'unicode' => $unicode
        ];
    }
}

// Speichern als JSON-Datei
file_put_contents(__DIR__ . '/fontawesome_icons_unicode_full.json', json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

echo "Erfolgreich gespeichert: fontawesome_icons_unicode_full.json (" . count($export) . " Icons)\n";
