<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\CategoryService;

class CategoryController extends Controller
{
    public function __construct(
        protected Response $response,
        protected CategoryService $service
    ) {}

    // =========================================
    // GET ALL CATEGORIES
    // =========================================
    public function all(Request $request): Response
    {
        $result = $this->service->all();

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // CREATE CATEGORY
    // =========================================
    public function create(Request $request): Response
    {
        $result = $this->service->create(
            $request->input('category') 
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE CATEGORY
    // =========================================
    public function update(Request $request): Response
    {
        $result = $this->service->update(
            $request->input('name'),
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // DELETE CATEGORY
    // =========================================
    public function delete(Request $request): Response
    { 
        $result = $this->service->delete(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT CATEGORIES
    // =========================================
    public function count(Request $request): Response
    { 
        $result = $this->service->count();

        return $this->response->json($result->toArray(), $result->status());
    }
}
