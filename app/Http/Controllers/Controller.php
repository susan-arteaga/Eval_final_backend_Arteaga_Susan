<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "TodoCamisetas API",
    description: "API REST para gestión de camisetas, clientes y tallas de TodoCamisetas."
)]
#[OA\Server(
    url: "http://localhost:8080/api",
    description: "Servidor local Docker"
)]
abstract class Controller
{
    //
}
