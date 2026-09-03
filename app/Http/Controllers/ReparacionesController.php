<?php

namespace App\Http\Controllers;

use App\Models\Reparacion;
use App\Models\RepuestoReparacion;
use App\Models\marcas;
use App\Models\modelos;
use App\Models\nombre_modelos;
use App\Models\CategoriaReparacion;
use App\Models\Componente;
use Illuminate\Http\Request;
// Use the global datatables() helper or the Facade. We'll prefer the helper to avoid static calls on the instance class.
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ReparacionesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $marcas = marcas::all();
        $categorias = CategoriaReparacion::all();
        return view('reparaciones.index', compact('marcas', 'categorias'));
    }

    /**
     * Get models by marca
     */
    public function getModelos($marca_id)
    {
        $modelos = modelos::where('marca_id', $marca_id)->get();
        return response()->json(['success' => true, 'data' => $modelos]);
    }

    /**
     * Get nombres by modelo
     */
    public function getNombres($modelo_id)
    {
        $nombres = nombre_modelos::where('modelo_id', $modelo_id)->get();
        return response()->json(['success' => true, 'data' => $nombres]);
    }

    /**
     * Get componentes by categoria
     */
    public function getComponentes($categoria_id = null)
    {
        $query = Componente::query();
        if (!empty($categoria_id) && $categoria_id !== '0') {
            $query->where('categoria_id', $categoria_id);
        }
        $componentes = $query->get();
        return response()->json(['success' => true, 'data' => $componentes]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validar solo los campos mínimos requeridos
        $validator = Validator::make($request->all(), [
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'nombre_modelo_id' => 'required|exists:nombre_modelos,id',
            'prefijo_serie' => 'nullable|string|max:255',
            'rango_serie' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categorias_reparaciones,id',
            'componente_id' => 'required|exists:componentes,id',
            'referencia' => 'nullable|string|max:255',
            'es_reparacion' => 'required|boolean',
            'tipo_componente' => 'required|in:Empaquetadura,Componente',
            'repuestos' => 'nullable|array',
            'repuestos.*.referencia' => 'required_with:repuestos|string|max:255',
            'repuestos.*.descripcion' => 'nullable|string',
            'repuestos.*.cantidad' => 'nullable|integer|min:1',
            'repuestos.*.notas' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'data' => $validator->errors()]);
        }

        DB::beginTransaction();
        try {
            $reparacion = new Reparacion();
            $reparacion->marca_id = $request->marca_id;
            $reparacion->modelo_id = $request->modelo_id;
            $reparacion->nombre_modelo_id = $request->nombre_modelo_id;
            $reparacion->prefijo_serie = $request->prefijo_serie;
            $reparacion->rango_serie = $request->rango_serie;
            $reparacion->categoria_id = $request->categoria_id;
            $reparacion->componente_id = $request->componente_id;
            $reparacion->referencia = $request->referencia;
            $reparacion->es_reparacion = $request->es_reparacion;
            $reparacion->tipo_componente = $request->tipo_componente;
            $reparacion->save();

            // Guardar repuestos si existen
            if ($request->has('repuestos') && is_array($request->repuestos)) {
                foreach ($request->repuestos as $repuesto) {
                    if (!empty($repuesto['referencia'])) {
                        RepuestoReparacion::create([
                            'reparacion_id' => $reparacion->id,
                            'referencia' => $repuesto['referencia'],
                            'descripcion' => $repuesto['descripcion'] ?? null,
                            'cantidad' => $repuesto['cantidad'] ?? 1,
                            'notas' => $repuesto['notas'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'id' => $reparacion->id]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'data' => 'Error al guardar: ' . $e->getMessage()]);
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
        $data = Reparacion::where('id', $id)->first();
        return json_encode(['success' => true, 'data' => $data]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = Reparacion::with('repuestos')->where('id', $id)->first();
        return json_encode(['success' => true, 'data' => $data]);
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
        // Validar solo los campos mínimos requeridos
        $validator = Validator::make($request->all(), [
            'marca_id' => 'required|exists:marcas,id',
            'modelo_id' => 'required|exists:modelos,id',
            'nombre_modelo_id' => 'required|exists:nombre_modelos,id',
            'prefijo_serie' => 'nullable|string|max:255',
            'rango_serie' => 'nullable|string|max:255',
            'categoria_id' => 'required|exists:categorias_reparaciones,id',
            'componente_id' => 'required|exists:componentes,id',
            'referencia' => 'nullable|string|max:255',
            'es_reparacion' => 'required|boolean',
            'tipo_componente' => 'required|in:Empaquetadura,Componente',
            'repuestos' => 'nullable|array',
            'repuestos.*.referencia' => 'required_with:repuestos|string|max:255',
            'repuestos.*.descripcion' => 'nullable|string',
            'repuestos.*.cantidad' => 'nullable|integer|min:1',
            'repuestos.*.notas' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'data' => $validator->errors()]);
        }

        DB::beginTransaction();
        try {
            $reparacion = Reparacion::findOrFail($id);
            $reparacion->marca_id = $request->marca_id;
            $reparacion->modelo_id = $request->modelo_id;
            $reparacion->nombre_modelo_id = $request->nombre_modelo_id;
            $reparacion->prefijo_serie = $request->prefijo_serie;
            $reparacion->rango_serie = $request->rango_serie;
            $reparacion->categoria_id = $request->categoria_id;
            $reparacion->componente_id = $request->componente_id;
            $reparacion->referencia = $request->referencia;
            $reparacion->es_reparacion = $request->es_reparacion;
            $reparacion->tipo_componente = $request->tipo_componente;
            $reparacion->save();

            // Actualizar repuestos
            RepuestoReparacion::where('reparacion_id', $id)->delete();
            if ($request->has('repuestos') && is_array($request->repuestos)) {
                foreach ($request->repuestos as $repuesto) {
                    if (!empty($repuesto['referencia'])) {
                        RepuestoReparacion::create([
                            'reparacion_id' => $reparacion->id,
                            'referencia' => $repuesto['referencia'],
                            'descripcion' => $repuesto['descripcion'] ?? null,
                            'cantidad' => $repuesto['cantidad'] ?? 1,
                            'notas' => $repuesto['notas'] ?? null,
                        ]);
                    }
                }
            }

            DB::commit();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'data' => 'Error al actualizar: ' . $e->getMessage()]);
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
        $reg = Reparacion::find($id)->delete();

        if ($reg) {
            return json_encode(['success' => true]);
        } else {
            return json_encode(['success' => false, 'data' => 'No se puede eliminar el registro.']);
        }
    }

    /**
     * Get data for datatables
     */
    public function anyData(Request $request)
    {
        // Consulta base simple y segura (sin filtros opcionales que puedan colisionar)
        $reparaciones = Reparacion::with(['marca', 'modelo', 'nombreModelo', 'categoria', 'componente'])
            ->select('reparaciones.*')
            ->orderByDesc('id');

        // Filtros mínimos (solo si vienen y con valores válidos)
        if ($request->filled('marca')) {
            $reparaciones->where('marca_id', $request->input('marca'));
        }
        if ($request->filled('modelo')) {
            $reparaciones->where('modelo_id', $request->input('modelo'));
        }
        if ($request->filled('categoria')) {
            $reparaciones->where('categoria_id', $request->input('categoria'));
        }
        if ($request->filled('componente')) {
            $reparaciones->where('componente_id', $request->input('componente'));
        }

        return datatables()->eloquent($reparaciones)
            ->addColumn('marca', function ($reparacion) {
                return $reparacion->marca ? $reparacion->marca->nombre : '-';
            })
            ->addColumn('modelo', function ($reparacion) {
                return $reparacion->modelo ? $reparacion->modelo->nombre : '-';
            })
            ->addColumn('nombre', function ($reparacion) {
                return $reparacion->nombreModelo ? $reparacion->nombreModelo->nombre : '-';
            })
            ->addColumn('categoria', function ($reparacion) {
                return $reparacion->categoria ? $reparacion->categoria->nombre : '-';
            })
            ->addColumn('componente', function ($reparacion) {
                return $reparacion->componente ? $reparacion->componente->nombre : '-';
            })
            ->addColumn('referencia', function ($reparacion) {
                return $reparacion->referencia ?: '-';
            })
            ->addColumn('es_reparacion', function ($reparacion) {
                return $reparacion->es_reparacion ? 'Sí' : 'No';
            })
            ->addColumn('tipo_componente', function ($reparacion) {
                return $reparacion->tipo_componente ?: '-';
            })
            ->addColumn('actions', function ($reparacion) {
                return view('reparaciones.edit', ['id' => $reparacion->id])->render();
            })
            ->rawColumns(['actions'])
                ->make(true);
    }
}
