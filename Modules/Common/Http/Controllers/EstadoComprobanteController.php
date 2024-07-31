<?php

namespace Modules\Common\Http\Controllers;

use Modules\Common\Models\EstadoComprobante;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;

class EstadoComprobanteController extends Controller
{
    public function index(Request $request)
    {
        $itemsperPage = $request->input('itemsPerPage', 10); // Puedes ajustar el número de elementos por página
        $estadoComprobantes = EstadoComprobante::paginate($itemsperPage);

        return response()->json($estadoComprobantes);

    }


    public function create()
    {
        return view('common::create');
    }

    public function store(Request $request)
    {
         $request->validate([
             'descripcion' => 'required|string|max:255',
         ]);

         $estadoComprobante = EstadoComprobante::create([
            'descripcion' => $request->descripcion,
         ]);

         return response()->json($estadoComprobante, 201);
     }


    public function show($id)
            {
                return view('common::show');
            }

            /**
             * Show the form for editing the specified resource.
             * @param int $id
             * @return Renderable
             */
    public function edit($id)
            {
                return view('common::edit');
            }

     public function update(Request $request, $id)
     {
         $request->validate([
             'descripcion' => 'required|string|max:255',
         ]);

         $estadoComprobante = EstadoComprobante::findOrFail($id);
         $estadoComprobante->update([
             'descripcion' => $request->descripcion,
         ]);

         return response()->json([
            'success' => true,
            'data' => $estadoComprobante,
            'message' => 'Registro actualizado correctamente.',
        ], 200);
     }


    public function destroy($id)
    {
        try {
            // Encuentra el registro a eliminar. Si no se encuentra, se lanzará una excepción.
            $estadoComprobante = EstadoComprobante::findOrFail($id);

            // Elimina el registro
            $estadoComprobante->delete();

            // Retorna una respuesta JSON indicando éxito
            return response()->json([
                'success' => true,
                'message' => 'Registro eliminado correctamente.',
            ], 200);
        } catch (\Exception $e) {
            // Captura cualquier excepción y retorna un error JSON
            return response()->json([
                'success' => false,
                'message' => 'No se pudo eliminar el registro.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
