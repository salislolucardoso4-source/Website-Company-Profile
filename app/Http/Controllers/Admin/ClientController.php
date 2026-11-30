<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientRequest;
use App\Services\ClientService;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function __construct(
        protected ClientService $clientService
    ) {}

    public function index()
    {
        $clients = $this->clientService->getAllClients();
        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(ClientRequest $request)
    {
        $data = $request->validated();
        $client = $this->clientService->createClient($data);

        return redirect()->route('admin.clients.index')->with('success', "Client '{$client->name}' created successfully.");
    }

    public function edit(int $id)
    {
        $client = $this->clientService->getClientById($id);
        if (!$client) {
            return redirect()->route('admin.clients.index')->with('error', 'Client not found.');
        }

        return view('admin.clients.edit', compact('client'));
    }

    public function update(ClientRequest $request, int $id)
    {
        $data = $request->validated();
        $updated = $this->clientService->updateClient($id, $data);

        if ($updated) {
            return redirect()->route('admin.clients.index')->with('success', 'Client updated successfully.');
        }

        return back()->with('error', 'Failed to update client.');
    }

    public function destroy(int $id)
    {
        $this->clientService->deleteClient($id);
        return redirect()->route('admin.clients.index')->with('success', 'Client deleted successfully.');
    }
}
