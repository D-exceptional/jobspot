<?php

declare(strict_types=1);

namespace App\Validations\Rules\Blog;

class FindByBlogStatusRequest
{
    public static function rules(): array
    {
        return [
           'status' => ['required', 'string'],
           'page'   => ['required', 'number'],
        ];
    }
}