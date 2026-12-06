<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::query()
            ->withCount(['equipments', 'serviceOrders'])
            ->orderBy('name')
            ->paginate(15);

        return view('clients.index', compact('clients'));
    }

    public function create(): View
    {
        return view('clients.create', ['client' => new Client]);
    }

    public function store(Request $request): RedirectResponse
    {
        Client::create($this->validatedData($request));

        return redirect()->route('clients.index')->with('status', 'Cliente cadastrado com sucesso.');
    }

    public function edit(Client $client): View
    {
        return view('clients.edit', compact('client'));
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $client->update($this->validatedData($request));

        return redirect()->route('clients.index')->with('status', 'Cliente atualizado com sucesso.');
    }

    public function destroy(Client $client): RedirectResponse
    {
        if ($client->equipments()->exists() || $client->serviceOrders()->exists()) {
            return back()->withErrors([
                'client' => 'Não é possível excluir um cliente que possui equipamentos ou ordens de serviço.',
            ]);
        }

        $client->delete();

        return redirect()->route('clients.index')->with('status', 'Cliente excluído com sucesso.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
