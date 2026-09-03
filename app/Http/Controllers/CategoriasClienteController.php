<?php

namespace App\Http\Controllers;

use App\Models\CategoriaCliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriasClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('categorias_cliente.index');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string'
            ]);

            \Log::info('Creando categoría', $request->all());

            $categoria = new CategoriaCliente();
            $categoria->nombre = $request->nombre;
            $categoria->descripcion = $request->descripcion;
            $categoria->save();

            \Log::info('Categoría creada', ['id' => $categoria->id]);

            return response()->json(['success' => true, 'message' => 'Categoría creada exitosamente']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Error de validación', ['errors' => $e->errors()]);
            return response()->json(['success' => false, 'message' => 'Error de validación', 'errors' => $e->errors()], 422);
        } catch (\Exception $e) {
            \Log::error('Error al crear categoría', ['message' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['success' => false, 'message' => 'Error al crear la categoría: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try {
            $categoria = CategoriaCliente::findOrFail($id);
            return response()->json(['success' => true, 'data' => $categoria]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener la categoría'], 500);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        try {
            $categoria = CategoriaCliente::findOrFail($id);
            return response()->json(['success' => true, 'data' => $categoria]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al obtener la categoría'], 500);
        }
    }

    /**
     * List all categories
     *
     * @return \Illuminate\Http\Response
     */
    public function list()
    {
        try {
            // Debug: verificar conexión y tabla
            \Log::info('=== INICIO DEBUG CATEGORIAS ===');
            \Log::info('Tabla del modelo: ' . (new CategoriaCliente())->getTable());

            // Contar registros directamente en la tabla
            $countDirect = DB::table('categorias')->count();
            \Log::info('Registros en tabla categorias (directo): ' . $countDirect);

            // Obtener con el modelo
            $categorias = CategoriaCliente::orderBy('nombre', 'asc')->get();
            \Log::info('Registros obtenidos con modelo: ' . $categorias->count());
            \Log::info('Datos: ' . $categorias->toJson());
            \Log::info('=== FIN DEBUG CATEGORIAS ===');

            return response()->json(['success' => true, 'data' => $categorias]);
        } catch (\Exception $e) {
            \Log::error('Error al obtener categorías: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            return response()->json(['success' => false, 'message' => 'Error al obtener las categorías: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        try {
            $request->validate([
                'nombre' => 'required|string|max:255',
                'descripcion' => 'nullable|string'
            ]);

            $categoria = CategoriaCliente::findOrFail($id);
            $categoria->nombre = $request->nombre;
            $categoria->descripcion = $request->descripcion;
            $categoria->save();

            return response()->json(['success' => true, 'message' => 'Categoría actualizada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al actualizar la categoría: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $categoria = CategoriaCliente::findOrFail($id);

            // Verificar si tiene clientes asociados
            $clientesCount = DB::table('categoria_client')
                ->where('categoria_id', $id)
                ->count();

            if ($clientesCount > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar. Esta categoría está asignada a ' . $clientesCount . ' cliente(s).'
                ], 400);
            }

            $categoria->delete();
            return response()->json(['success' => true, 'message' => 'Categoría eliminada exitosamente']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error al eliminar la categoría: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Get data for DataTable
     *
     * @return \Illuminate\Http\Response
     */
    public function getData(Request $request)
    {
        $categorias = CategoriaCliente::select('id', 'nombre', 'descripcion', 'created_at')
            ->orderBy('nombre', 'asc');

        $datatables = app('datatables')->of($categorias)
            ->addColumn('clientes_count', function ($categoria) {
                $count = DB::table('categoria_client')
                    ->where('categoria_id', $categoria->id)
                    ->count();
                return $count;
            })
            ->addColumn('date_created', function ($categoria) {
                return $categoria->created_at ? $categoria->created_at->format('d-m-Y') : '';
            })
            ->addColumn('actions', function ($categoria) {
                return view('categorias_cliente.actions', ['id' => $categoria->id]);
            })
            ->rawColumns(['actions']);

        return $datatables->make(true);
    }
}
