<?php

namespace App\Http\Controllers;

use App\Models\ParkingSpace;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $featuredSpaces = ParkingSpace::approved()
            ->with(['photos', 'owner'])
            ->orderByDesc('avg_rating')
            ->limit(10)
            ->get();

        return view('landing', compact('featuredSpaces'));
    }
}
