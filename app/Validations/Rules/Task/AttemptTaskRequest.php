<?php

declare(strict_types=1);

namespace App\Validations\Rules\Task;

class AttemptTaskRequest
{
    public static function rules(): array
    {
        return [
            'link' => ['required', 'string'],
            'id'   => ['required', 'number'],
        ];
    }
}