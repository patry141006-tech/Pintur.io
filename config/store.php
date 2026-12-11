<?php

function rutaEstado(): string
{
    return __DIR__.'/../data/room_state.json';
}

function readRoomState(): array
{
    $texto = @file_get_contents(rutaEstado());
    $estado = json_decode($texto ?: '', true);
    if (!is_array($estado)) {
        $estado = [];
    }
    if (!isset($estado['players'])) {
        $estado['players'] = [];
    }

    return $estado;
}

function writeRoomState(array $estado): void
{
    file_put_contents(rutaEstado(), json_encode($estado, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}
function removePlayer(string $id): void
{
    $estado = readRoomState();
    unset($estado['players'][$id]);

    // Si la sala se queda vacía, reiniciamos la partida
    if (count($estado['players']) === 0) {
        $estado = ['players' => []];
    }
    writeRoomState($estado);
}
