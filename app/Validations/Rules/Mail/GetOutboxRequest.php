<?php

declare(strict_types=1);

namespace App\Validations\Rules\Mail;

class GetOutboxRequest
{
    public static function rules(): array
    {
        return [
           'page'  => ['required', 'number'],
        ];
    }
}