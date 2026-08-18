<?php

declare(strict_types=1);

namespace App\Validations\Rules\Task;

class FindByTaskStatusRequest
{
    public static function rules(): array
    {
        return [
            'status' => ['required', 'string'],
            'page'   => ['required', 'number'],
        ];
    }
}