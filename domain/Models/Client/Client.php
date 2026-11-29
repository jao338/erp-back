<?php

namespace ERP\Models\Client;

use ERP\Models\Sale\Sale;
use ERP\Models\Person\Person;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Client extends Model {

    use HasFactory;

    protected $table        = 'client';
    protected $primaryKey   = 'id';
    protected $keyType      = 'int';
    public $incrementing    = true;
    public $timestamps      = true;

    protected $casts  = [
        'active' => 'boolean',
    ];

    protected $fillable = [
        'uuid',
        'person_id',
        'active',
    ];

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function sale(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    protected static function newFactory()
    {
        return ClientFactory::new();
    }

    protected static function booted(): void
    {
        static::creating(function (self $client) {
            if (empty($client->uuid)) {
                $client->uuid = (string) Str::uuid();
            }
        });
    }
}
