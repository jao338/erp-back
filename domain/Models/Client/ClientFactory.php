<?php

namespace ERP\Models\Client;

use ERP\Models\Person\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected static ?string $password;
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'person_id' => Person::factory(),
        ];
    }
}
