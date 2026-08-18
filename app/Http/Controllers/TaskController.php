<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\TaskService;

class TaskController extends Controller
{
    public function __construct(
        protected Response $response,
        protected TaskService $service
    ) {}

    // =========================================
    // CREATE TASK
    // =========================================
    public function createTask(Request $request): Response
    {
        $result = $this->service->createTask(
            $request->input('name'),
            $request->input('description'),
            (int) $request->input('reward'),
            $request->input('start'),
            $request->input('end')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE TASK DETAILS
    // =========================================
    public function updateDetails(Request $request): Response
    {
        $result = $this->service->updateDetails(
            (int) $request->input('id'),
            $request->input('name'),
            $request->input('description'),
            (int) $request->input('reward'),
            $request->input('start'),
            $request->input('end'),
            $request->input('status'),
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE TASK STATUS
    // =========================================
    public function updateStatus(Request $request): Response
    {
        $result = $this->service->updateStatus(
            $request->input('status'),
            (int) $request->input('id'),
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE MATCHING TASKS STATUS
    // =========================================
    public function updateAll(Request $request): Response
    {
        $result = $this->service->updateAll(
           $request->input('status')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // DELETE TASK
    // =========================================
    public function deleteTask(Request $request): Response
    { 
        $result = $this->service->deleteTask(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET SINGLE TASK
    // =========================================
    public function findOne(Request $request): Response
    { 
        $result = $this->service->findOne(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // LOAD USER TASKS
    // =========================================
    public function loadTask(Request $request): Response
    { 
        $userId = $request->user()['id'];
        $result = $this->service->loadTask(
            $userId, 
            (int) $request->input('page')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET TASKS BY STATUS
    // =========================================
    public function findByStatus(Request $request): Response
    { 
        $result = $this->service->findByStatus(
            $request->input('status'), 
            (int) $request->input('page')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // ATTEMPT TASK
    // =========================================
    public function attemptTask(Request $request): Response
    {                                                  
        $userId = $request->user()['id'];
        $result = $this->service->attemptTask(
            $request->input('link'), 
            (int) $request->input('id'),
            $userId
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // FINALIZE TASK ATTEMPT
    // =========================================
    public function finalizeAttempt(Request $request): Response
    { 
        $result = $this->service->finalizeAttempt(
            (int) $request->input('id'), 
            (int) $request->input('user'), 
            $request->input('status')
        );

        return $this->response->json($result->toArray(), $result->status());
    }
 
    // =========================================
    // LOAD TASK ATTEMPTS
    // =========================================
    public function getAttempt(Request $request): Response
    { 
        $result = $this->service->getAttempt(
            (int) $request->input('id'), 
            (int) $request->input('page')
        );

        return $this->response->json($result->toArray(), $result->status());
    }
      
    // =========================================
    // GET TASK DESCRIPTION
    // ========================================= 
    public function getDescription(Request $request): Response
    { 
        $result = $this->service->getDescription(
            (int) $request->input('id')
        );
        
        return $this->response->json($result->toArray(), $result->status());
    }
}
  