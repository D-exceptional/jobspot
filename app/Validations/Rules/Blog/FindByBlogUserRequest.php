<?php

declare(strict_types=1);

namespace App\Validations\Rules\Blog;

class FindByBlogUserRequest
{
    public static function rules(): array
    {
        return [
            'id'   => ['required', 'number'],
            'page' => ['required', 'number'],
        ];
    }
}