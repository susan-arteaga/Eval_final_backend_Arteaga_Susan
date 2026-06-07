<?php

namespace App\Http\Controllers;

use App\Models\Camiseta;
use App\Models\Cliente;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class CamisetaController extends Controller
{
    #[OA\Get(
        path: "/camisetas",
        summary: "Listar camisetas",
        tags: ["Camisetas"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Listado de camisetas"
            )
        ]
    )]
    public function index()
    {
        return response()->json(Camiseta::with('tallas')->get(), 200);
    }

    #[OA\Post(
        path: "/camisetas",
        summary: "Crear camiseta",
        tags: ["Camisetas"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["titulo", "club", "pais", "tipo", "color", "precio", "codigo_producto"],
                properties: [
                    new OA\Property(property: "titulo", type: "string", example: "Camiseta Local 2025 - Selección Chilena"),
                    new OA\Property(property: "club", type: "string", example: "Selección Chilena"),
                    new OA\Property(property: "pais", type: "string", example: "Chile"),
                    new OA\Property(property: "tipo", type: "string", example: "Local"),
                    new OA\Property(property: "color", type: "string", example: "Rojo"),
                    new OA\Property(property: "precio", type: "number", format: "float", example: 45000),
                    new OA\Property(property: "precio_oferta", type: "number", format: "float", nullable: true, example: 39990),
                    new OA\Property(property: "detalles", type: "string", nullable: true, example: "Edición aniversario 2025"),
                    new OA\Property(property: "codigo_producto", type: "string", example: "SCL2025L"),
                    new OA\Property(
                        property: "tallas",
                        type: "array",
                        items: new OA\Items(type: "integer"),
                        example: [1, 2, 3, 4]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Camiseta creada correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'club' => 'required|string|max:255',
            'pais' => 'required|string|max:255',
            'tipo' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'precio' => 'required|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0',
            'detalles' => 'nullable|string',
            'codigo_producto' => 'required|string|max:255|unique:camisetas,codigo_producto',
            'tallas' => 'nullable|array',
            'tallas.*' => 'exists:tallas,id',
        ]);

        $camiseta = Camiseta::create([
            'titulo' => $validated['titulo'],
            'club' => $validated['club'],
            'pais' => $validated['pais'],
            'tipo' => $validated['tipo'],
            'color' => $validated['color'],
            'precio' => $validated['precio'],
            'precio_oferta' => $validated['precio_oferta'] ?? null,
            'detalles' => $validated['detalles'] ?? null,
            'codigo_producto' => $validated['codigo_producto'],
        ]);

        if (!empty($validated['tallas'])) {
            $camiseta->tallas()->attach($validated['tallas']);
        }

        return response()->json($camiseta->load('tallas'), 201);
    }

    #[OA\Get(
        path: "/camisetas/{camiseta}",
        summary: "Obtener camiseta por ID",
        tags: ["Camisetas"],
        parameters: [
            new OA\Parameter(
                name: "camiseta",
                description: "ID de la camiseta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Camiseta encontrada"),
            new OA\Response(response: 404, description: "Camiseta no encontrada")
        ]
    )]
    public function show(string $id)
    {
        $camiseta = Camiseta::with('tallas')->find($id);

        if (!$camiseta) {
            return response()->json(['message' => 'Camiseta no encontrada'], 404);
        }

        return response()->json($camiseta, 200);
    }

    #[OA\Put(
        path: "/camisetas/{camiseta}",
        summary: "Actualizar camiseta",
        tags: ["Camisetas"],
        parameters: [
            new OA\Parameter(
                name: "camiseta",
                description: "ID de la camiseta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "titulo", type: "string", example: "Camiseta Visita 2025 - Selección Chilena"),
                    new OA\Property(property: "club", type: "string", example: "Selección Chilena"),
                    new OA\Property(property: "pais", type: "string", example: "Chile"),
                    new OA\Property(property: "tipo", type: "string", example: "Visita"),
                    new OA\Property(property: "color", type: "string", example: "Blanco"),
                    new OA\Property(property: "precio", type: "number", format: "float", example: 47000),
                    new OA\Property(property: "precio_oferta", type: "number", format: "float", nullable: true, example: 41990),
                    new OA\Property(property: "detalles", type: "string", nullable: true, example: "Nueva edición"),
                    new OA\Property(property: "codigo_producto", type: "string", example: "SCL2025V"),
                    new OA\Property(
                        property: "tallas",
                        type: "array",
                        items: new OA\Items(type: "integer"),
                        example: [1, 2]
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Camiseta actualizada correctamente"),
            new OA\Response(response: 404, description: "Camiseta no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(Request $request, string $id)
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            return response()->json(['message' => 'Camiseta no encontrada'], 404);
        }

        $validated = $request->validate([
            'titulo' => 'sometimes|required|string|max:255',
            'club' => 'sometimes|required|string|max:255',
            'pais' => 'sometimes|required|string|max:255',
            'tipo' => 'sometimes|required|string|max:255',
            'color' => 'sometimes|required|string|max:255',
            'precio' => 'sometimes|required|numeric|min:0',
            'precio_oferta' => 'nullable|numeric|min:0',
            'detalles' => 'nullable|string',
            'codigo_producto' => 'sometimes|required|string|max:255|unique:camisetas,codigo_producto,' . $camiseta->id,
            'tallas' => 'nullable|array',
            'tallas.*' => 'exists:tallas,id',
        ]);

        $camiseta->update([
            'titulo' => $validated['titulo'] ?? $camiseta->titulo,
            'club' => $validated['club'] ?? $camiseta->club,
            'pais' => $validated['pais'] ?? $camiseta->pais,
            'tipo' => $validated['tipo'] ?? $camiseta->tipo,
            'color' => $validated['color'] ?? $camiseta->color,
            'precio' => $validated['precio'] ?? $camiseta->precio,
            'precio_oferta' => array_key_exists('precio_oferta', $validated) ? $validated['precio_oferta'] : $camiseta->precio_oferta,
            'detalles' => array_key_exists('detalles', $validated) ? $validated['detalles'] : $camiseta->detalles,
            'codigo_producto' => $validated['codigo_producto'] ?? $camiseta->codigo_producto,
        ]);

        if (array_key_exists('tallas', $validated)) {
            $camiseta->tallas()->sync($validated['tallas'] ?? []);
        }

        return response()->json($camiseta->load('tallas'), 200);
    }

    #[OA\Delete(
        path: "/camisetas/{camiseta}",
        summary: "Eliminar camiseta",
        tags: ["Camisetas"],
        parameters: [
            new OA\Parameter(
                name: "camiseta",
                description: "ID de la camiseta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Camiseta eliminada correctamente"),
            new OA\Response(response: 404, description: "Camiseta no encontrada")
        ]
    )]
    public function destroy(string $id)
    {
        $camiseta = Camiseta::find($id);

        if (!$camiseta) {
            return response()->json(['message' => 'Camiseta no encontrada'], 404);
        }

        $camiseta->tallas()->detach();
        $camiseta->delete();

        return response()->json(['message' => 'Camiseta eliminada correctamente'], 200);
    }

    #[OA\Get(
        path: "/camisetas/{camiseta}/precio-final/{cliente}",
        summary: "Obtener precio final de una camiseta según cliente",
        tags: ["Camisetas"],
        parameters: [
            new OA\Parameter(
                name: "camiseta",
                description: "ID de la camiseta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            ),
            new OA\Parameter(
                name: "cliente",
                description: "ID del cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Precio final calculado correctamente"),
            new OA\Response(response: 404, description: "Camiseta o cliente no encontrado")
        ]
    )]
    public function precioFinal(string $camisetaId, string $clienteId)
    {
        $camiseta = Camiseta::with('tallas')->find($camisetaId);
        $cliente = Cliente::find($clienteId);

        if (!$camiseta) {
            return response()->json(['message' => 'Camiseta no encontrada'], 404);
        }

        if (!$cliente) {
            return response()->json(['message' => 'Cliente no encontrado'], 404);
        }

        $precioFinal = $camiseta->precio;

        if (
            strtolower($cliente->nombre_comercial) === '90minutos' &&
            $cliente->categoria === 'Preferencial' &&
            !is_null($camiseta->precio_oferta)
        ) {
            $precioFinal = $camiseta->precio_oferta;
        }

        return response()->json([
            'camiseta' => $camiseta,
            'cliente' => $cliente,
            'precio_base' => $camiseta->precio,
            'precio_oferta' => $camiseta->precio_oferta,
            'precio_final' => $precioFinal,
        ], 200);
    }
}
