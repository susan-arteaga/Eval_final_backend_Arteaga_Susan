<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Camiseta;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: "/clientes",
        summary: "Listar clientes",
        tags: ["Clientes"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Listado de clientes"
            )
        ]
    )]
    public function index()
    {
        return response()->json(Cliente::all(), 200);
    }

    #[OA\Post(
        path: "/clientes",
        summary: "Crear cliente",
        tags: ["Clientes"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nombre_comercial", "rut_comercial", "direccion", "categoria", "contacto_nombre", "contacto_email"],
                properties: [
                    new OA\Property(property: "nombre_comercial", type: "string", example: "90minutos"),
                    new OA\Property(property: "rut_comercial", type: "string", example: "76123456-7"),
                    new OA\Property(property: "direccion", type: "string", example: "Providencia, Santiago"),
                    new OA\Property(property: "categoria", type: "string", example: "Preferencial"),
                    new OA\Property(property: "contacto_nombre", type: "string", example: "Juan Perez"),
                    new OA\Property(property: "contacto_email", type: "string", format: "email", example: "compras@90minutos.cl"),
                    new OA\Property(property: "porcentaje_oferta", type: "number", format: "float", example: 10)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Cliente creado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre_comercial' => 'required|string|max:255',
            'rut_comercial' => 'required|string|max:255|unique:clientes,rut_comercial',
            'direccion' => 'required|string|max:255',
            'categoria' => 'required|in:Regular,Preferencial',
            'contacto_nombre' => 'required|string|max:255',
            'contacto_email' => 'required|email|max:255',
            'porcentaje_oferta' => 'nullable|numeric|min:0|max:100',
        ]);

        $cliente = Cliente::create([
            'nombre_comercial' => $validated['nombre_comercial'],
            'rut_comercial' => $validated['rut_comercial'],
            'direccion' => $validated['direccion'],
            'categoria' => $validated['categoria'],
            'contacto_nombre' => $validated['contacto_nombre'],
            'contacto_email' => $validated['contacto_email'],
            'porcentaje_oferta' => $validated['porcentaje_oferta'] ?? 0,
        ]);

        return response()->json($cliente, 201);
    }

    #[OA\Get(
        path: "/clientes/{cliente}",
        summary: "Obtener cliente por ID",
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                description: "ID del cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Cliente encontrado"),
            new OA\Response(response: 404, description: "Cliente no encontrado")
        ]
    )]
    public function show(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        return response()->json($cliente, 200);
    }

    #[OA\Put(
        path: "/clientes/{cliente}",
        summary: "Actualizar cliente",
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                description: "ID del cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "nombre_comercial", type: "string", example: "90minutos"),
                    new OA\Property(property: "rut_comercial", type: "string", example: "76123456-7"),
                    new OA\Property(property: "direccion", type: "string", example: "Providencia, Santiago"),
                    new OA\Property(property: "categoria", type: "string", example: "Preferencial"),
                    new OA\Property(property: "contacto_nombre", type: "string", example: "Juan Perez"),
                    new OA\Property(property: "contacto_email", type: "string", format: "email", example: "compras@90minutos.cl"),
                    new OA\Property(property: "porcentaje_oferta", type: "number", format: "float", example: 15)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Cliente actualizado correctamente"),
            new OA\Response(response: 404, description: "Cliente no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(Request $request, string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $validated = $request->validate([
            'nombre_comercial' => 'sometimes|required|string|max:255',
            'rut_comercial' => 'sometimes|required|string|max:255|unique:clientes,rut_comercial,' . $cliente->id,
            'direccion' => 'sometimes|required|string|max:255',
            'categoria' => 'sometimes|required|in:Regular,Preferencial',
            'contacto_nombre' => 'sometimes|required|string|max:255',
            'contacto_email' => 'sometimes|required|email|max:255',
            'porcentaje_oferta' => 'nullable|numeric|min:0|max:100',
        ]);

        $cliente->update([
            'nombre_comercial' => $validated['nombre_comercial'] ?? $cliente->nombre_comercial,
            'rut_comercial' => $validated['rut_comercial'] ?? $cliente->rut_comercial,
            'direccion' => $validated['direccion'] ?? $cliente->direccion,
            'categoria' => $validated['categoria'] ?? $cliente->categoria,
            'contacto_nombre' => $validated['contacto_nombre'] ?? $cliente->contacto_nombre,
            'contacto_email' => $validated['contacto_email'] ?? $cliente->contacto_email,
            'porcentaje_oferta' => array_key_exists('porcentaje_oferta', $validated)
                ? $validated['porcentaje_oferta']
                : $cliente->porcentaje_oferta,
        ]);

        return response()->json($cliente, 200);
    }

    #[OA\Delete(
        path: "/clientes/{cliente}",
        summary: "Eliminar cliente",
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                description: "ID del cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Cliente eliminado correctamente"),
            new OA\Response(response: 404, description: "Cliente no encontrado")
        ]
    )]
    public function destroy(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $cliente->delete();

        return response()->json(['message' => 'Cliente eliminado correctamente'], 200);
    }

    #[OA\Get(
        path: "/clientes/{cliente}/camisetas",
        summary: "Listar camisetas para un cliente con precio final",
        tags: ["Clientes"],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                description: "ID del cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Listado de camisetas para el cliente"),
            new OA\Response(response: 404, description: "Cliente no encontrado")
        ]
    )]
    public function camisetas(string $id)
    {
        $cliente = Cliente::find($id);

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $camisetas = Camiseta::with('tallas')->get()->map(function ($camiseta) use ($cliente) {
            $precioFinal = $camiseta->precio;

            if (
                strtolower($cliente->nombre_comercial) === '90minutos' &&
                $cliente->categoria === 'Preferencial' &&
                !is_null($camiseta->precio_oferta)
            ) {
                $precioFinal = $camiseta->precio_oferta;
            }

            return [
                'id' => $camiseta->id,
                'titulo' => $camiseta->titulo,
                'club' => $camiseta->club,
                'pais' => $camiseta->pais,
                'tipo' => $camiseta->tipo,
                'color' => $camiseta->color,
                'precio' => $camiseta->precio,
                'precio_oferta' => $camiseta->precio_oferta,
                'precio_final' => $precioFinal,
                'detalles' => $camiseta->detalles,
                'codigo_producto' => $camiseta->codigo_producto,
                'tallas' => $camiseta->tallas,
            ];
        });

        return response()->json([
            'cliente' => $cliente,
            'camisetas' => $camisetas,
        ], 200);
    }
}
