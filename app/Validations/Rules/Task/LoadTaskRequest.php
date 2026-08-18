<?php

declare(strict_types=1);

namespace App\Validations\Rules\Task;

class LoadTaskRequest
{
    public static function rules(): array
    {
        return [
            'page' => ['required', 'number'],
        ];
    }
}