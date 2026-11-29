<?php

namespace ERP\Models\Client\Actions;

use ERP\Models\Client\Client;

final readonly class DestroyAction
{
    public function __construct(protected Client $model) {}

    public function handle(string $uuid): bool
    {
        return $this->model->where('uuid', $uuid)->firstOrFail()->update(['active' => false]);
    }
}
