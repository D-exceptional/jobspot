<?php

declare(strict_types=1);

namespace App\Validations\Rules\Task;

class FinalizeAttemptRequest
{
    public static function rules(): array
    {
        return [
            'id'     => ['required', 'number'],
            'user'   => ['required', 'number'],
            'status' => ['required', 'string'],
        ];
    }
}