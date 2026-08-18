<?php

declare(strict_types=1);

namespace App\Validations\Rules\Task;

class GetAttemptRequest
{
    public static function rules(): array
    {
        return [
            'id'   => ['required', 'number'],
            'page' => ['required', 'number'],
        ];
    }
}