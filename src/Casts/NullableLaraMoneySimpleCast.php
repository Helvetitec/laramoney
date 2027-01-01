<?php

namespace LaraMoney\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use LaraMoney\Casts\LaraMoneySimpleCast;
use Money\Money;

/**
 * @implements CastsAttributes<Money|null, Money|null>
 */
final class NullableLaraMoneySimpleCast extends LaraMoneySimpleCast
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function get(Model $model, string $key, mixed $value, array $attributes): ?Money
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        return parent::get($model, $key, $value, $attributes);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>|null
     */
    public function set(Model $model, string $key, mixed $value, array $attributes): ?array
    {
        if ($value === null) {
            return [$key => null];
        }

        return parent::set($model, $key, $value, $attributes);
    }
}
