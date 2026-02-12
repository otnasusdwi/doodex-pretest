<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return view('project.index');
    }
    public function calculateTotalBudget(Request $request)
    {
        $projects = $request->input('projects');
        $totalBudget = $this->calculateBudgetRecursive($projects);
        return response()->json(['totalBudget' => $totalBudget]);
    }

    // menghitung anggaran secara rekursif
    private function calculateBudgetRecursive($projects)
    {
        $totalBudget = 0;

        foreach ($projects as $project) {
            $totalBudget += $project['budget'];

            if (isset($project['sub_projects']) && !empty($project['sub_projects'])) {
                $totalBudget += $this->calculateBudgetRecursive($project['sub_projects']);
            }
        }

        return $totalBudget;
    }
}
