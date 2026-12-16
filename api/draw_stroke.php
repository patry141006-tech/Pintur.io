<?php
require_once __DIR__ . '/../config/api.php';

apiRequireMethod('POST');
$current = apiCurrentPlayer();
$input = apiInput();
$stroke = $input['stroke'] ?? null;

if (!is_array($stroke)) {
    apiFail('Falta el trazo');
}

$color = $stroke['color'] ?? '';
$width = $stroke['width'] ?? null;
$points = $stroke['points'] ?? null;
$erase = $stroke['erase'] ?? false;
if (!is_string($color) || !preg_match('/^#[0-9a-fA-F]{3}(?:[0-9a-fA-F]{3})?$/', $color)) {
    apiFail('El color no es válido');
}
if (!is_bool($erase)) {
    apiFail('La herramienta de borrado no es válida');
}
if (!is_numeric($width) || (float) $width < 1 || (float) $width > 50) {
    apiFail('El grosor debe estar entre 1 y 50');
}
if (!is_array($points) || count($points) < 1 || count($points) > 500) {
    apiFail('El trazo debe contener entre 1 y 500 puntos');
}


$validatedPoints = [];
foreach ($points as $point) {
    if (!is_array($point) || !isset($point['x'], $point['y']) ||
        !is_numeric($point['x']) || !is_numeric($point['y']) ||
        (float) $point['x'] < 0 || (float) $point['x'] > 1 ||
        (float) $point['y'] < 0 || (float) $point['y'] > 1) {
        apiFail('Las coordenadas del trazo no son válidas');
    }
    $validatedPoints[] = ['x' => (float) $point['x'], 'y' => (float) $point['y']];
}

$newStroke = [
    'color' => $color,
    'width' => (float) $width,
    'erase' => $erase,
    'points' => $validatedPoints,
];
$result = updateRoom($current['code'], function (&$state) use ($current, $newStroke) {
    if (($state['status'] ?? '') !== 'playing' || ($state['drawer_id'] ?? null) !== $current['player_id']) {
        return 'Solo quien dibuja puede añadir trazos';
    }
    if (!isset($state['canvas']) || !is_array($state['canvas'])) {
        $state['canvas'] = [];
    }
    if (count($state['canvas']) >= 2000) {
        return 'El lienzo ha alcanzado el límite de trazos';
    }

    $state['canvas'][] = $newStroke;
    return true;
});

if ($result !== true) {
    apiFail(is_string($result) ? $result : 'No se pudo guardar el trazo', 409);
}

apiJson(['ok' => true]);