<?php

declare(strict_types=1);

namespace App\Validations\Rules\Category;

class DeleteCategoryRequest
{
    public static function rules(): array
    {
        return [
           'id' => ['required', 'number'],
        ];
    }
}