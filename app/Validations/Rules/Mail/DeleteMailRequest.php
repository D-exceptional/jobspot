<?php

declare(strict_types=1);

namespace App\Validations\Rules\Mail;

class DeleteMailRequest
{
    public static function rules(): array
    {
        return [
           'id'  => ['required', 'number'],
        ];
    }
}