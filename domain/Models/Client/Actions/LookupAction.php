<?php

namespace ERP\Models\Client\Actions;

use ERP\Models\Client\Client;
use Illuminate\Support\Collection;

final readonly class LookupAction {

    public function __construct(protected Client $model) {}

    public function handle(): Collection
    {
        return $this->model
            ->select('client.uuid as value', 'person.name as label')
            ->join('person', 'person.id', '=', 'client.person_id')
            ->where('client.active', true)
            ->get();
    }
}
