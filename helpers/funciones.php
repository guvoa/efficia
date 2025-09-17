<?php

function formatearNombreCompleto($nombre, $apellidoPaterno, $apellidoMaterno) {
    return ucwords(strtolower(trim("$nombre $apellidoPaterno $apellidoMaterno")));
}

function mostrarSemaforo($porcentaje) {
    if ($porcentaje >= 100) {
        return '<span class="badge bg-success">100%</span>';
    } elseif ($porcentaje >= 70) {
        return '<span class="badge bg-warning text-dark">' . $porcentaje . '%</span>';
    } else {
        return '<span class="badge bg-danger">' . $porcentaje . '%</span>';
    }
}

function formatearFecha($fecha) {
    if (!$fecha || $fecha === '0000-00-00') return 'Sin definir';
    return date("d/m/Y", strtotime($fecha));
}

function debugweb($variable, $titulo = 'DEBUG') {
    echo '<div style="
        background-color: #f1f1f1;
        color: #222;
        font-family: monospace;
        border-left: 5px solid #0d6efd;
        padding: 1em;
        margin: 1em 0;
        overflow-x: auto;
    ">';
    echo "<strong>$titulo:</strong><pre>";
    var_dump($variable);
    echo "</pre></div>";
}

function debugconsole($variable, $titulo = 'DEBUG') {
    echo "<script>console.log('$titulo:');</script>";
    echo "<script>console.log('$variable');</script>";
    
}

function debug($variable) {
    var_dump($variable);
}
