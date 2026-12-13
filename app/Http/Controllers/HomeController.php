<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';
        $positions = Position::withCount('employees')->get();

        $ageLabels = ['20–29', '30–39', '40–50'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', [
            'pageTitle' => $pageTitle,
            'labels' => $positions->pluck('name'),
            'counts' => $positions->pluck('employees_count'),
            'ageLabels' => $ageLabels,
            'ageCounts' => $ageCounts,
        ]);
    }
}
