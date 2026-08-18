<?php

declare(strict_types=1);

namespace App\Services;

use Predis\Client;

use App\Core\Result;
use App\Core\Redis;

class TestService
{
    public function __construct(
        protected Result $result,
        protected Client $redisClient,
        protected Redis $redisManager
    ) {
        $this->redisClient = $this->redisManager->cache();
    }

    // =========================================
    // CHECK API WORKING STATUS
    // =========================================
    public function ping(): Result 
    {
        return $this->result->success('API connected successfully!');
    }

    // =========================================
    // TEST REDIS CONNECTION
    // =========================================
    public function redis(): Result
    {
        try {

            $ping = (string) $this->redisClient->ping(); // PONG
            $this->redisClient->setex('test:key', 60, 'Hello Redis!');
            $value = $this->redisClient->get('test:key');
            $ttl   = $this->redisClient->ttl('test:key');

            return $this->result->success(
                'Redis connection successful',
                [
                    'ping' => $ping,
                    'value' => $value,
                    'ttl' => $ttl
                ]
            );

        } catch (\Throwable $e) {
            
            return $this->result->error(
                'Redis connection failed',
                500,
                $e->getMessage()
            );
        }
    }

    // =========================================
    // TEST EVENT DISPATCHER
    // =========================================
    public function event(): Result
    {
        try {

            $events = app()->container()->get(
                \App\Events\EventDispatcher::class
            );

            $events->dispatch(
                new \App\Events\UserRegistered(
                    123,
                    'Test User',
                    'test@example.com',
                    '08000000000',
                    'Doctor'
                )
            );

            return $this->result->success(
                'Event dispatched successfully',
                [
                    'message' => 'Event dispatched successfully.',
                    'result' => 'Check your email for the registration notification.'
                ]
            );

        } catch (\Throwable $e) {

            return $this->result->error(
                'Event dispatching failed',
                500,
                $e->getMessage()
            );
        }
    }
}
