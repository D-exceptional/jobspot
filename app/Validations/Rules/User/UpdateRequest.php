<?php

declare(strict_types=1);

namespace App\Validations\Rules\User;

class UpdateRequest
{
    public static function rules(): array
    {
        return [
            'bio' => ['required', 'string'],
        ];
    }
}