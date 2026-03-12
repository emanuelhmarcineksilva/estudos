<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalculoDeCombustivel extends Model
{
    public function calcular() {

    $distancia = $_GET['distancia'];
    $autonomia = $_GET['autonomia'];

    $valorGasolina = 6.00;

    $consumoGasolina = ($distancia / $autonomia) * $valorGasolina;

    return $consumoGasolina;
    }
}
