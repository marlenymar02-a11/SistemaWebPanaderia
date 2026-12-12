<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Mostrar el panel principal.
     */
    public function index(): View
    {
        return view('dashboard');
    }
}
