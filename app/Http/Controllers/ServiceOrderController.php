<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Equipment;
use App\Models\ServiceOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceOrderController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ServiceOrder::class);

        $orders = ServiceOrder::query()
            ->with(['client', 'equipment', 'technician'])
            ->when(
                ! $request->user()->isAdmin(),
                fn ($query) => $query->where('technician_id', $request->user()->id)
            )
            ->latest()
            ->paginate(15);
        $technicians = $request->user()->isAdmin()
            ? User::query()->where('role', 'technician')->orderBy('name')->get()
            : collect();

        return view('service-orders.index', compact('orders', 'technicians'));
    }

    public function show(ServiceOrder $serviceOrder): View
    {
        $this->authorize('view', $serviceOrder);
        $serviceOrder->load(['client', 'equipment', 'technician']);

        return view('service-orders.show', compact('serviceOrder'));
    }

    public function create(): View
    {
        $this->authorize('create', ServiceOrder::class);

        $clients = Client::query()->orderBy('name')->get();
        $equipments = Equipment::query()->with('client')->orderBy('model')->get();
        $technicians = User::query()->where('role', 'technician')->orderBy('name')->get();

        return view('service-orders.create', compact('clients', 'equipments', 'technicians'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ServiceOrder::class);

        $validated = $request->validate([
            'client_id' => ['required', 'integer', 'exists:clients,id'],
            'equipment_id' => [
                'required',
                'integer',
                Rule::exists('equipments', 'id')->where('client_id', $request->input('client_id')),
            ],
            'issue_description' => ['required', 'string', 'max:10000'],
            'technician_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'technician'),
            ],
        ], [
            'equipment_id.exists' => 'Selecione um equipamento pertencente ao cliente informado.',
            'technician_id.exists' => 'Selecione um usuário com perfil técnico.',
        ]);

        $validated['code'] = 'OS-'.Str::upper((string) Str::uuid());
        $validated['status'] = 'open';

        ServiceOrder::create($validated);

        return redirect()
            ->route('service-orders.index')
            ->with('status', 'Ordem de serviço criada com sucesso.');
    }

    public function update(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $this->authorize('update', $serviceOrder);

        $validated = $request->validate([
            'diagnosis' => ['nullable', 'string', 'max:10000'],
            'solution' => ['nullable', 'string', 'max:10000'],
            'status' => ['required', Rule::in(ServiceOrder::STATUSES)],
        ]);

        $serviceOrder->update($validated);

        return redirect()
            ->route('service-orders.index')
            ->with('status', 'Ordem de serviço atualizada.');
    }

    public function assign(Request $request, ServiceOrder $serviceOrder): RedirectResponse
    {
        $this->authorize('assign', $serviceOrder);

        $validated = $request->validate([
            'technician_id' => [
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where('role', 'technician'),
            ],
        ], [
            'technician_id.exists' => 'Selecione um usuário com perfil técnico.',
        ]);

        $serviceOrder->update($validated);

        return redirect()
            ->route('service-orders.index')
            ->with('status', 'Técnico da ordem atualizado.');
    }
}
