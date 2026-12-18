<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function __construct(private DashboardService $dashboardService) {}

    public function index(Request $request): View
    {
        $rol = $request->user()->role;

        $datos = match ($rol) {
            'admin'       => $this->dashboardService->datosAdmin(),
            'veterinario' => $this->dashboardService->datosVeterinario(),
            default       => $this->dashboardService->datosVaquero(),
        };

        return view('panel.index', [
            'rol'   => $rol,
            'datos' => $datos,
        ]);
    }
}
