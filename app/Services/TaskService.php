<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Result;
use App\Support\TextManager;
use App\Events\Task\TaskCreated;
use App\Events\Task\TaskStatusUpdated;
use App\Events\EventDispatcher;
use App\Support\CurrencyManager;
use App\Models\Task;
use App\Models\User;
use App\Models\Wallet;
use Exception;

class TaskService
{
    private string $baseUrl;

    public function __construct(
        protected Result $result,
        protected TextManager $textProcessor, 
        protected EventDispatcher $eventDispatcher,
        protected CurrencyManager $transaction,
        protected Task $taskModel, 
        protected User $userModel, 
        protected Wallet $walletModel
    ) {
        $this->baseUrl = config('app.base_path', '/projects/showcase/jobspot'); 
    }

    // =========================================
    // CREATE TASK
    // =========================================
    public function createTask(
        string $name,
        string $description,
        int $reward,
        string $start,
        string $end
    ): Result {

        $name = $this->textProcessor->formatTitle($name);

        $created = $this->taskModel->createTask($name, $description, $reward, $start, $end);
        if ($created === false) {
            return $this->result->error('Failed to create task', 500);
        }

        $this->eventDispatcher->dispatch(
            new TaskCreated()
        );

        return $this->result->success('Task created successfully', [], 201);
    }

    // =========================================
    // UPDATE TASK DETAILS
    // =========================================
    public function updateDetails(
        int $id,
        string $name,
        string $description,
        int $reward,
        string $start,
        string $end,
        string $status
    ): Result {

        $updated = $this->taskModel->updateDetails($id, $name, $description, $reward, $start, $end, $status);
        if ($updated === false) {
            return $this->result->error('Failed to update task', 500);
        }

        return $this->result->success('Details updated successfully');
    }

    // =========================================
    // UPDATE TASK STATUS
    // =========================================
    public function updateStatus(
        string $status,
        int $id
    ): Result {

        $updated = $this->taskModel->updateStatus($status, $id);
        if ($updated === false) {
            return $this->result->error('Failed to update status', 500);
        }

        return $this->result->success('Status updated successfully');
    }

    // =========================================
    // UPDATE MATCHING TASKS STATUS
    // =========================================
    public function updateAll(
        string $status
    ): Result {

        $date = date('Y-m-d H:i:s');

        $updated = $this->taskModel->updateAll($status, $date);
        if ($updated === false) {
            return $this->result->error('Failed to update status', 500);
        }

        return $this->result->success('Status updated successfully');
    }

    // =========================================
    // DELETE TASK
    // =========================================
    public function deleteTask(
        int $id
    ): Result {

        $deleted = $this->taskModel->deleteTask($id);
        if ($deleted === false) {
            return $this->result->error('Failed to delete task', 505);
        }

        return $this->result->success('Task deleted successfully');
    }

    // =========================================
    // GET SINGLE TASK
    // =========================================
    public function findOne(
        int $id
    ): Result { 

        $task = $this->taskModel->findOne($id);
        if ($task === false) {
            return $this->result->error('Failed to fetch task', 505);
        }
        
        return $this->result->success('Task fetched successfully', ['task' => $task]);
    }

    // =========================================
    // LOAD TASKS
    // =========================================
    public function loadTask(
        int $userId, 
        int $page
    ): Result {

        $tasks = $this->taskModel->fetchTasks($userId, $page);
        if ($tasks === false) {
            return $this->result->error('Failed to fetch tasks', 505);
        }
        
        return $this->result->success('Tasks fetched successfully', ['tasks' => $tasks]);
    }

    // =========================================
    // GET TASKS BY STATUS
    // =========================================
    public function findByStatus(
        string $status, 
        int $page
    ): Result { 

        $tasks = $this->taskModel->findByStatus($status, $page);
        if ($tasks === false) {
            return $this->result->error('Failed to fetch tasks', 505);
        }
       
        return $this->result->success('Tasks fetched successfully', ['tasks' => $tasks]);
    }

    // =========================================
    // ATTEMPT TASK
    // =========================================
    public function attemptTask(
        string $link, 
        int $taskId, 
        int $userId
    ): Result { 

        $saved = $this->taskModel->attemptTask($link, $taskId, $userId);
        if ($saved === false) {
            return $this->result->error('Failed to save attempt', 500);
        }
        
        return $this->result->success('Attempt saved successfully');
    }

    // =========================================
    // FINALIZE TASK ATTEMPT
    // =========================================
    public function finalizeAttempt(
        int $taskId, 
        int $userId, 
        string $status
    ): Result {

        $updated = $this->taskModel->finalizeAttempt($taskId, $userId, $status);
        if ($updated === false) {
            return $this->result->error('Failed to update status', 500);
        }

        $taskDetails = $this->taskModel->findOne($taskId);
        $taskReward = $taskDetails['task_reward'];

        $processedReward = $this->transaction->format((float)$taskReward);

        $taskWallets = ['wallet_task', 'wallet_task_backup'];

        foreach ($taskWallets as $table) {
            $this->walletModel->creditWallet($table, $taskReward, $userId);
        }

        $userDetails = $this->userModel->findById($userId);
        $userName    = $userDetails['fullname'];
        $userEmail   = $userDetails['email'];
        $userRole    = $userDetails['user_role'];

        $this->eventDispatcher->dispatch(
            new TaskStatusUpdated(
                userId: $userId,
                name: $userName,
                email: $userEmail,
                role: $userRole,
                status: $status,
                amount: $processedReward,
            )
        );

        return $this->result->success('Task approved successfully');
    }

    // =========================================
    // GET TASK ATTEMPTS
    // =========================================
    public function getAttempt(
        int $taskId, 
        int $page
    ): Result { 

        $attempts = $this->taskModel->getAttempt($taskId, $page);
        if ($attempts === false) {
            return $this->result->error('Failed to get attempts', 500);
        }
        
        return $this->result->success('Attempts fetched successfully', $attempts);
    }

    // =========================================
    // GET TASK DESCRIPTION
    // =========================================
    public function getDescription(
        int $taskId
    ): Result { 

        $description = $this->taskModel->getDescription($taskId);
        if ($description === false) {
            return $this->result->error('Failed to get description', 500);
        }
        
        return $this->result->success('Description fetched successfully', ['description' => $description]);
    }

    // =========================================
    // LOG ERROR MESSAGES
    // =========================================
    private function logError(
        string $message
    ): void {
        
        $logFile   = dirname(__DIR__, 2) . '/storage/logs/php-error.log';
        $timestamp = date('Y-m-d H:i:s');
        $entry     = "[{$timestamp}] {$message}\n";
        
        error_log($entry, 3, $logFile);
    }
}
