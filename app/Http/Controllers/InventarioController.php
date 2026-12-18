<?php

namespace App\Http\Controllers;

use App\Http\Requests\Inventario\ActualizarAnimalRequest;
use App\Http\Requests\Inventario\GuardarAnimalRequest;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InventarioController extends Controller
{
    public function index(Request $request): View
    {
        $consulta = Animal::query();

        if ($request->filled('buscar')) {
            $termino = $request->input('buscar');
            $consulta->where(function ($q) use ($termino) {
                $q->where('arete', 'ilike', "%{$termino}%")
                  ->orWhere('nombre', 'ilike', "%{$termino}%");
            });
        }

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->input('estado'));
        }

        if ($request->filled('raza')) {
            $consulta->where('raza', $request->input('raza'));
        }

        $animales = $consulta->latest()->paginate(12)->withQueryString();

        $estadisticas = [
            'total'      => Animal::count(),
            'en_ordena'  => Animal::whereIn('estado', ['En Ordeña', 'Lactante'])->count(),
            'gestantes'  => Animal::where('estado', 'Gestante')->count(),
            'becerros'   => Animal::where('estado', 'Becerro/a')->count(),
        ];

        $razasDisponibles = ['Holstein', 'Jersey', 'Suizo', 'Brahman', 'Angus', 'Charolais', 'Cruza'];
        $estadosDisponibles = ['En Ordeña', 'Lactante', 'Gestante', 'Seca', 'Becerro/a', 'Toro'];

        return view('inventario.index', compact(
            'animales',
            'estadisticas',
            'razasDisponibles',
            'estadosDisponibles'
        ));
    }

    public function store(GuardarAnimalRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        if ($request->hasFile('foto')) {
            $datos['foto'] = $request->file('foto')->store('animales', 'public');
        }

        Animal::create($datos);

        return redirect()->route('inventario.index')
            ->with('exito', 'Animal registrado correctamente en el inventario.');
    }

    public function update(ActualizarAnimalRequest $request, Animal $animal): RedirectResponse
    {
        $datos = $request->validated();

        if ($request->hasFile('foto')) {
            if ($animal->foto) {
                Storage::disk('public')->delete($animal->foto);
            }
            $datos['foto'] = $request->file('foto')->store('animales', 'public');
        }

        $animal->update($datos);

        return redirect()->route('inventario.index')
            ->with('exito', 'Registro del animal actualizado correctamente.');
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        if ($animal->foto) {
            Storage::disk('public')->delete($animal->foto);
        }

        $animal->delete();

        return redirect()->route('inventario.index')
            ->with('exito', 'Animal eliminado del inventario.');
    }
}
