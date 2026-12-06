<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Equipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function index(): View
    {
        $equipments = Equipment::query()
            ->with('client')
            ->orderBy('brand')
            ->orderBy('model')
            ->paginate(15);

        return view('equipments.index', compact('equipments'));
    }

    public function create(): View
    {
        $clients = Client::query()->orderBy('name')->get();

        return view('equipments.create', ['equipment' => new Equipment, 'clients' => $clients]);
    }

    public function store(Request $request): RedirectResponse
    {
        Equipment::create($this->validatedData($request));

        return redirect()->route('equipments.index')->with('status', 'Equipamento cadastrado com sucesso.');
    }

    public function edit(Equipment $equipment): View
    {
        $clients = Client::query()->orderBy('name')->get();

        return view('equipments.edit', compact('equipment', 'clients'));
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($this->validatedData($request));

        return redirect()->route('equipments.index')->with('status', 'Equipamento atualizado com sucesso.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->serviceOrders()->exists()) {
            return back()->withErrors([
                'equipment' => 'Não é possível excluir um equipamento vinculado a uma ordem de serviço.',
            ]);
        }

        $equipment->delete();

        return redirect()->route('equipments.index')->with('status', 'Equipamento excluído com sucesso.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'category' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'model' => ['required', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
