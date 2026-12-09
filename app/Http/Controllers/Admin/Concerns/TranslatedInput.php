<?php

namespace App\Http\Controllers\Admin\Concerns;

trait TranslatedInput
{
    /** Validation rules for name_hy, name_en, name_ru (or another prefix) */
    protected function translatedRules(string $prefix = 'name', bool $required = true): array
    {
        $rule = [$required ? 'required' : 'nullable', 'string', 'max:255'];

        return ["{$prefix}_hy" => $rule, "{$prefix}_en" => $rule, "{$prefix}_ru" => $rule];
    }

    /** name_hy/name_en/name_ru → ['hy' => .., 'en' => .., 'ru' => ..] */
    protected function translated(array $data, string $prefix = 'name'): array
    {
        return [
            'hy' => (string) ($data["{$prefix}_hy"] ?? ''),
            'en' => (string) ($data["{$prefix}_en"] ?? ''),
            'ru' => (string) ($data["{$prefix}_ru"] ?? ''),
        ];
    }
}
