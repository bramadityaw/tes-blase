<?php

namespace App;

use Illuminate\Support\Str;

trait DatabaseEnum
{
    abstract public static function cases(): array;
    abstract public static function from(string $name): self;

    public static function dbNames(): array
    {
        return collect(self::names())->map(fn ($key, $value) => Str::lower($key))->toArray();
    }

    public static function fromDb(string $name): self
    {
        return self::from(Str::title($name));
    }

    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function asArray(): array
    {
        if (empty(self::values())) {
            return self::names();
        }

        if (empty(self::names())) {
            return self::values();
        }

        return array_column(self::cases(), 'value', 'name');
    }
}
