<?php

namespace App\Http\Controllers;

use App\Models\Componente;
use App\Models\CategoriaReparacion;
use Illuminate\Http\Request;

class ComponenteController extends Controller
{
    public function index()
    {
        $categorias = CategoriaReparacion::select('id','nombre')->orderBy('nombre')->get();
        return view('componentes.index', compact('categorias'));
    }

    public function anyData(Request $request)
    {
        $q = Componente::with('categoria')->select('componentes.*');
        if ($request->filled('categoria')) {
            $q->where('categoria_id', $request->input('categoria'));
        }
        return datatables()->eloquent($q)
            ->addColumn('categoria', function ($row) {
                return $row->categoria ? $row->categoria->nombre : '-';
            })
            ->addColumn('actions', function ($row) {
                return view('componentes.partials.actions', ['id' => $row->id])->render();
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias_reparaciones,id',
        ]);
        $comp = Componente::create($data);
        return response()->json(['success' => true, 'id' => $comp->id]);
    }

    public function edit($id)
    {
        $comp = Componente::findOrFail($id);
        return response()->json(['success' => true, 'data' => $comp]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'categoria_id' => 'required|exists:categorias_reparaciones,id',
        ]);
        $comp = Componente::findOrFail($id);
        $comp->update($data);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $comp = Componente::findOrFail($id);
        $comp->delete();
        return response()->json(['success' => true]);
    }
}
