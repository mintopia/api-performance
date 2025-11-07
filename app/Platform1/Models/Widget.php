<?php

namespace App\Platform1\Models;

use App\Platform1\Factories\WidgetFactory;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Support\Arrayable;

class Widget implements Arrayable
{
    public function __construct(protected WidgetFactory $factory)
    {

    }

    protected array $props = [
        'id' => null,
        'name' => null,
        'description' => null,
        'inventor' => null,
        'created_at' => null,
    ];

    static array $casts = [
        'id' => 'int',
        'created_at' => 'datetime',
    ];

    static array $propertyMap = [];

    protected static function cast(mixed $value, ?string $cast): mixed
    {
        switch ($cast) {
            case 'int':
                return (int) $value;
            case 'datetime':
                return CarbonImmutable::parse($value);
            default:
                return $value;
        }
    }

    public function populateFromApi(object $apiData): self
    {
        foreach ($this->props as $name => $value) {
            $apiPropName = static::$propertyMap[$name] ?? $name;
            if (!property_exists($apiData, $apiPropName)) {
                continue;
            }
            $cast = static::$casts[$name] ?? null;
            $this->props[$name] = static::cast($apiData->$apiPropName, $cast);
        }
        return $this;
    }

    public function toArray()
    {
        return $this->props;
    }
}
