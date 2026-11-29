<?php

namespace ERP\Models\Client\Actions;

use ERP\Models\Client\Client;
use ERP\Models\Client\ClientDTO;
use Illuminate\Support\Facades\DB;

final readonly class UpdateAction
{
    public function __construct(protected Client $model) {}

    public function handle(string $uuid, array $data): bool
    {
        $dto = ClientDTO::fromArray($data);

        return DB::transaction(function () use ($uuid, $dto): bool {
            $client = $this->model->with('person')->where('uuid', $uuid)->firstOrFail();

            return $client->person->update($dto->toPersonArray());
        });
    }
}
