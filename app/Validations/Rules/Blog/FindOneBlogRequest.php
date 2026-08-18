<?php

declare(strict_types=1);

namespace App\Validations\Rules\Blog;

class FindOneBlogRequest
{
    public static function rules(): array
    {
        return [
           'id' => ['required', 'number'],
        ];
    }
}