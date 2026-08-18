<?php

declare(strict_types=1);

namespace App\Validations\Rules\Mail;

class GetMailRequest
{
    public static function rules(): array
    {
        return [
           'id'  => ['required', 'number'],
        ];
    }
}