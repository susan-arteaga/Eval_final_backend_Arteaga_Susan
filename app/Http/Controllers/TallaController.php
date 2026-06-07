<?php

namespace App\Http\Controllers;

use App\Models\Talla;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

class TallaController extends Controller
{
    #[OA\Get(
        path: "/tallas",
        summary: "Listar tallas",
        tags: ["Tallas"],
        responses: [
            new OA\Response(
                response: 200,
                description: "Listado de tallas"
            )
        ]
    )]
    public function index()
    {
        return response()->json(Talla::all(), 200);
    }

    #[OA\Post(
        path: "/tallas",
        summary: "Crear talla",
        tags: ["Tallas"],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nombre"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "M")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Talla creada correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:tallas,nombre',
        ]);

        $talla = Talla::create([
            'nombre' => $validated['nombre'],
        ]);

        return response()->json($talla, 201);
    }

    #[OA\Get(
        path: "/tallas/{talla}",
        summary: "Obtener talla por ID",
        tags: ["Tallas"],
        parameters: [
            new OA\Parameter(
                name: "talla",
                description: "ID de la talla",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Talla encontrada"),
            new OA\Response(response: 404, description: "Talla no encontrada")
        ]
    )]
    public function show(string $id)
    {
        $talla = Talla::find($id);

        if (!$talla) {
            return response()->json(['message' => 'Talla no encontrada'], 404);
        }

        return response()->json($talla, 200);
    }

    #[OA\Put(
        path: "/tallas/{talla}",
        summary: "Actualizar talla",
        tags: ["Tallas"],
        parameters: [
            new OA\Parameter(
                name: "talla",
                description: "ID de la talla",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["nombre"],
                properties: [
                    new OA\Property(property: "nombre", type: "string", example: "XL")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Talla actualizada correctamente"),
            new OA\Response(response: 404, description: "Talla no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(Request $request, string $id)
    {
        $talla = Talla::find($id);

        if (!$talla) {
            return response()->json(['message' => 'Talla no encontrada'], 404);
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:tallas,nombre,' . $talla->id,
        ]);

        $talla->update([
            'nombre' => $validated['nombre'],
        ]);

        return response()->json($talla, 200);
    }

    #[OA\Delete(
        path: "/tallas/{talla}",
        summary: "Eliminar talla",
        tags: ["Tallas"],
        parameters: [
            new OA\Parameter(
                name: "talla",
                description: "ID de la talla",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer", example: 1)
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Talla eliminada correctamente"),
            new OA\Response(response: 404, description: "Talla no encontrada"),
            new OA\Response(response: 409, description: "La talla está asociada a camisetas")
        ]
    )]
    public function destroy(string $id)
    {
        $talla = Talla::with('camisetas')->find($id);

        if (!$talla) {
            return response()->json(['message' => 'Talla no encontrada'], 404);
        }

        if ($talla->camisetas()->exists()) {
            return response()->json([
                'message' => 'No se puede eliminar la talla porque está asociada a una o más camisetas.'
            ], 409);
        }

        $talla->delete();

        return response()->json(['message' => 'Talla eliminada correctamente'], 200);
    }
}
