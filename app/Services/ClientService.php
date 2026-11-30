<?php

namespace App\Services;

use App\Models\Client;
use App\Repositories\Contracts\ClientRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class ClientService
{
    public function __construct(
        protected ClientRepositoryInterface $clientRepo,
        protected AuditLogService $auditLog
    ) {}

    public function getActiveClients(): Collection
    {
        return $this->clientRepo->getAll(true);
    }

    public function getAllClients(): Collection
    {
        return $this->clientRepo->getAll(false);
    }

    public function getClientById(int $id): ?Client
    {
        return $this->clientRepo->findById($id);
    }

    public function createClient(array $data): Client
    {
        $client = $this->clientRepo->create($data);
        $this->auditLog->log('create', 'clients', "Created client: {$client->name}", Client::class, $client->id, $data);
        return $client;
    }

    public function updateClient(int $id, array $data): bool
    {
        $updated = $this->clientRepo->update($id, $data);
        if ($updated) {
            $this->auditLog->log('update', 'clients', "Updated client ID {$id}", Client::class, $id, $data);
        }
        return $updated;
    }

    public function deleteClient(int $id): bool
    {
        $client = $this->clientRepo->findById($id);
        $deleted = $this->clientRepo->delete($id);
        if ($deleted) {
            $this->auditLog->log('delete', 'clients', "Deleted client: " . ($client->name ?? "ID {$id}"), Client::class, $id);
        }
        return $deleted;
    }
}
