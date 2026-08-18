<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Result;
use App\Models\Category;

class CategoryService
{
    public function __construct(
        protected Result $result,
        protected Category $categoryModel
    ) {}

    // =========================================
    // GET ALL CATEGORIES
    // =========================================
    public function all(): Result
    {
        $categories = $this->categoryModel->all();

        // Empty cart is NOT an error
        return $this->result->success('All categories fetched', ['categories' => $categories]);
    }

    // =========================================
    // CREATE CATEGORY
    // =========================================
    public function create(
        string $category
    ): Result {

        $created = $this->categoryModel->create($category);
        if ($created === false) {
            return $this->result->error('Failed to create category', 500);
        }

        return $this->result->success('Category created successfully', [], 201);
    }

    // =========================================
    // UPDATE CATEGORY
    // =========================================
    public function update(
        string $name, 
        int $id
    ): Result {

        $updated = $this->categoryModel->update($name, $id);
        if ($updated === false) {
            return $this->result->error('Failed to update category', 500);
        }

        return $this->result->success('Category updated successfully');
    }

    // =========================================
    // DELETE CATEGORY
    // =========================================
    public function delete(
        int $id
    ): Result { 

        $deleted = $this->categoryModel->delete($id);
        if ($deleted === false) {
            return $this->result->error('Failed to delete category', 500);
        }
        
        return $this->result->success('Category deleted successfully');
    }

    // =========================================
    // COUNT CATEGORIES
    // =========================================
    public function count(): Result
    { 
        $count = $this->categoryModel->count();
        
        return $this->result->success('Categories counted', ['count' => $count]);
    }
}
