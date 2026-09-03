<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function show(Task $task)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function edit(Task $task)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Task $task)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Task  $task
     * @return \Illuminate\Http\Response
     */
    public function destroy(Task $task)
    {
        //
    }
    public function getTasksByClient($clienteId)
    {
        $tareas = Task::where('id_cliente', $clienteId)->whereNull('tasks.task_Principal')->get();
        return response()->json(['tareas' => $tareas]);
    }

    public function getTaskDetails($id)
    {
        $tarea = Task::where('task_Principal', $id)
        ->leftJoin('contacto_clientes', 'contacto_clientes.id', '=', 'tasks.id_contact')
        ->leftJoin('users', 'users.id', '=', 'tasks.id_asesor')
        ->select('tasks.*', 'contacto_clientes.name as nombre_contacto','users.name as created_by') // Ajusta según los campos que necesites
        ->latest('tasks.created_at') // Ordena por fecha de creación (o usa otro campo si es necesario)
        ->first(); // Obtiene solo el último registro
    

        return response()->json(['tarea' => $tarea]);
    }
}
