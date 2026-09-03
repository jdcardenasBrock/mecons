<?php

namespace App\Http\Controllers;

use App\Models\CategoriaReparacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('categorias.index');
    }

    public function anyData(Request $request)
    {
        $q = CategoriaReparacion::query()->select('categorias_reparaciones.*');
        return datatables()->eloquent($q)
            ->addColumn('actions', function ($row) {
                return view('categorias.partials.actions', ['id' => $row->id])->render();
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);
        $cat = CategoriaReparacion::create($data);
        return response()->json(['success' => true, 'id' => $cat->id]);
    }

    public function edit($id)
    {
        $cat = CategoriaReparacion::findOrFail($id);
        return response()->json(['success' => true, 'data' => $cat]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ]);
        $cat = CategoriaReparacion::findOrFail($id);
        $cat->update($data);
        return response()->json(['success' => true]);
    }

    public function destroy($id)
    {
        $cat = CategoriaReparacion::withCount('componentes')->findOrFail($id);
        if ($cat->componentes_count > 0) {
            return response()->json(['success' => false, 'message' => 'No se puede eliminar: tiene componentes asociados.'], 422);
        }
        $cat->delete();
        return response()->json(['success' => true]);
    }
}
