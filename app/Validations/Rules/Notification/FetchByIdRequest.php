<?php

declare(strict_types=1);

namespace App\Validations\Rules\Notification;

class FetchByIdRequest
{
    public static function rules(): array
    {
        return [
            'limit'  => ['number'],
            'offset' => ['number'],
        ];
    }
}