<?php

namespace App\Http\Controllers;

use App\Models\Alternative;
use App\Models\Criterion;
use App\Models\Score;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'criteriaCount' => Criterion::count(),
            'alternativesCount' => Alternative::count(),
            'scoresCount' => Score::count(),
            'totalWeight' => (float) Criterion::sum('weight'),
            'criteria' => Criterion::orderBy('code')->get(),
            'alternatives' => Alternative::orderBy('code')->get(),
        ]);
    }
}
