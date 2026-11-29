<?php

namespace ERP\Models\Client\Actions;

use ERP\Models\Client\Client;
use ERP\Models\Client\ClientDTO;
use ERP\Models\Person\Person;
use Illuminate\Support\Facades\DB;

final readonly class CreateAction
{
    public function __construct(
        protected Client $model,
        protected Person $person
    ) {}

    public function handle(array $data): Client
    {
        $dto = ClientDTO::fromArray($data);

        return DB::transaction(function () use ($dto): Client {
            $person = $this->person->create($dto->toPersonArray());

            return $this->model->create($dto->toClientArray($person->id))->load('person');
        });
    }
}
