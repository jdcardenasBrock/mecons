<?php

namespace App\Http\Controllers;

use App\Models\clients;
use App\Models\CategoriaCliente;
use Illuminate\Http\Request;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('clients.index');
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $client=new clients();
        $client->name=$request->fullnameClient;
        $client->typeID=$request->typeId;
        $client->numID=$request->identificationClient;
        $client->direccion=$request->directionClient;
        $client->telefono=$request->phoneClient;
        $client->web=$request->webClient;
        $client->created_by=$request->id_user_create;
        $client->save();
        return json_encode(['success' => true]);
    }



    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\clients  $clients
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data = clients::where('id', $id)->first();
        $categorias = $data->categorias->pluck('id')->toArray();
        return json_encode(['success' => true, 'data' => $data, 'categorias' => $categorias]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\clients  $clients
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $client= clients::findOrFail($id);
        $client->name=$request->edit_fullnameClient;
        $client->typeID=$request->edit_typeId;
        $client->numID=$request->edit_identificationClient;
        $client->direccion=$request->edit_directionClient;
        $client->telefono=$request->edit_phoneClient;
        $client->web=$request->edit_webClient;
        $client->modified_by=$request->id_user_edit;
        $client->save();

        // Actualizar categorías si se enviaron
        if ($request->has('edit_categoria_id')) {
            $categorias = $request->edit_categoria_id;
            // Si categorias es null o un array vacío, eliminar todas las categorías
            if (is_array($categorias)) {
                $client->categorias()->sync($categorias);
            } else {
                $client->categorias()->sync([]);
            }
        }

        return json_encode(['success' => true]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\clients  $clients
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $reg = clients::find($id)->delete();

        if ($reg) {
            return json_encode(['success' => true]);
        } else {
            return json_encode(['success' => false, 'data' => 'No se puede eliminar, hace parte de otro modulo.']);
        }
    }
    public function getData(Request $request)
    {
        $Client = clients::select('id','name', 'typeID', 'numID', 'direccion', 'telefono', 'margen', 'web','created_at')
        ->with('categorias')
        ->orderBy('id', 'asc');

        $datatables =  app('datatables')->of($Client)

            ->addColumn('date_created', function ($Client) {
                $timestamp = strtotime($Client->created_at);
                $newDate = date("m-d-Y", $timestamp);
                return $newDate;
            })
            ->addColumn('typeNumID', function ($Client) {
                return $Client->typeID.'-'.$Client->numID;
            })
            ->addColumn('categoria', function ($Client) {
                if ($Client->categorias && $Client->categorias->count() > 0) {
                    return $Client->categorias->pluck('nombre')->join(', ');
                }
                return 'Sin categoría';
            })
            ->addColumn('actions', function ($Client) {
                return view('clients.edit', ['id' => $Client->id]);
            })
            ->addColumn('marginPorc', function ($Client) {
                return $Client->margen.'%';
            })
            ->rawColumns(['actions']);

        return $datatables->make(true);
    }

    /**
     * Obtener las categorías de un cliente
     */
    public function getCategorias($id)
    {
        $client = clients::findOrFail($id);
        $categorias = $client->categorias;
        return json_encode(['success' => true, 'data' => $categorias]);
    }

    /**
     * Obtener todas las categorías disponibles
     */
    public function getAllCategorias()
    {
        $categorias = CategoriaCliente::select('id', 'nombre', 'descripcion')
            ->orderBy('nombre', 'asc')
            ->get();
        return json_encode(['success' => true, 'data' => $categorias]);
    }

    /**
     * Asignar categorías a un cliente
     */
    public function assignCategorias(Request $request, $id)
    {
        $client = clients::findOrFail($id);

        // $request->categorias debe ser un array de IDs de categorías
        $categoriaIds = $request->categorias ?? [];

        // sync() reemplaza todas las categorías existentes con las nuevas
        $client->categorias()->sync($categoriaIds);

        return json_encode(['success' => true, 'message' => 'Categorías actualizadas correctamente']);
    }

    /**
     * Agregar una categoría a un cliente (sin eliminar las existentes)
     */
    public function addCategoria(Request $request, $id)
    {
        $client = clients::findOrFail($id);
        $categoriaId = $request->categoria_id;

        // attach() agrega sin eliminar las existentes
        // Si ya existe, no hace nada (evita duplicados)
        if (!$client->categorias()->where('categoria_id', $categoriaId)->exists()) {
            $client->categorias()->attach($categoriaId);
            return json_encode(['success' => true, 'message' => 'Categoría agregada correctamente']);
        }

        return json_encode(['success' => false, 'message' => 'El cliente ya tiene esta categoría']);
    }

    /**
     * Remover una categoría de un cliente
     */
    public function removeCategoria(Request $request, $id)
    {
        $client = clients::findOrFail($id);
        $categoriaId = $request->categoria_id;

        // detach() elimina la relación
        $client->categorias()->detach($categoriaId);

        return json_encode(['success' => true, 'message' => 'Categoría removida correctamente']);
    }

}
