<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Cost;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProjectController extends Controller
{

    public function exportProjectCostsPdf($project_id)
    {
        $costs = Cost::where('project_id', $project_id)
            ->orderBy('category') // Ordenar por categoría primero
            ->orderBy('date', 'asc') // Luego ordenar por fecha dentro de cada categoría
            ->get();

        // Agrupar los costos por categoría
        $groupedCosts = $costs->groupBy('category');

        // Calcular los totales por categoría
        $totalsByCategory = $groupedCosts->map(function ($costsInCategory) {
            return $costsInCategory->sum('value'); // Sumar los valores de cada categoría
        });
        $grandTotalCost = $costs->sum('value');

        // Obtener información del proyecto
        $project = Project::findOrFail($project_id);
        $projectName = $project->name;
        $clientName ="";
        if($project->clients){

            $clientName = $project->clients->name;
        }

        $totalProjectIncome=$project->total_value;
        $grandTotalCost=$project->total_cost;
        // Calcular la rentabilidad
        $profitability = $project->profit;


        // Obtener la fecha actual
        $currentDate = Carbon::now()->format('d/m/Y');

        // Generar el PDF
        $pdf = Pdf::loadView('pdf.project_costs', compact('groupedCosts', 'totalsByCategory', 'projectName', 'currentDate', 'clientName','grandTotalCost','profitability','totalProjectIncome'));

        // Retornar el PDF para su descarga
        return $pdf->download('Costos_Proyecto_' . $projectName . '.pdf');
    }
}
