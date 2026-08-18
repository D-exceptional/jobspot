<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\UserService;

class UserController extends Controller
{
    public function __construct(
        protected Response $response,
        protected UserService $service
    ) {}

    // =========================================
    // REGISTER USER
    // =========================================
    public function register(Request $request): Response
    {
        $result = $this->service->register(
            $request->input('avatar'),
            $request->input('firstname'),
            $request->input('lastname'),
            $request->input('email'),
            $request->input('contact'),
            $request->input('country'),
            $request->input('password'),
            $request->input('membership'),
            $request->input('state'),
            $request->input('lga'),
            $request->input('receipt'),
            (int) $request->input('amount'),
            $request->input('narration'),
            (int) $request->input('id'),
            (int) $request->input('facilitator'),
            $request->input('currency'),
            $request->input('code')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // LOGIN USER
    // =========================================
    public function login(Request $request): Response
    {
        $result = $this->service->login(
            $request->input('email'),
            $request->input('password')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET OTP
    // =========================================
    public function otp(Request $request): Response
    {
        $result = $this->service->sendOtp(
            $request->input('email')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // RESET PASSWORD
    // =========================================
    public function reset(Request $request): Response
    {
        $result = $this->service->reset(
            (int) $request->input('otp'),
            $request->input('password'),
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE BIO
    // =========================================
    public function update(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->update(
            $request->input('bio'),
            $userId
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE SOCIAL HANDLES
    // =========================================
    public function social(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->social(
            $request->input('facebook'),
            $request->input('instagram'),
            $request->input('tiktok'),
            $request->input('twitter'),
            $userId
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE PROFILE PICTURE
    // =========================================
    public function profile(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->profile(
            $request->input('avatar'),
            $userId
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE PASSWORD
    // =========================================
    public function password(Request $request): Response
    {
        $userId = $request->user()['id'];
        $result = $this->service->password(
            $request->input('password'),
            $request->input('newpassword'),
            $userId
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UPDATE STATUS
    // =========================================
    public function status(Request $request): Response
    {
        $result = $this->service->status(
            $request->input('status'),
            (int) $request->input('id'),
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT USERS
    // =========================================
    public function count(Request $request): Response
    { 
        $result = $this->service->count();

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // LOGOUT USER
    // =========================================
    public function logout(Request $request): Response
    {
        $role   = $request->user()['role'] ?? null;
        $result = $this->service->logout($role);

        return $this->response->json($result->toArray(), $result->status());

        // return $this->response->redirect($result->data()['redirect'] ?? '/login');
    }

    // =========================================
    // SEND CONTACT MESSAGE
    // =========================================
    public function contact(Request $request): Response
    {
        $result = $this->service->contact(
            $request->input('name'),
            $request->input('email'),
            $request->input('contact'),
            $request->input('country'),
            $request->input('subject'),
            $request->input('message'),
            $request->input('code')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // SUBSCRIBE FOR PUSH NOTIFICATION
    // =========================================
    public function subscribe(Request $request): Response
    {
        // Get details
        $user = $request->user();
        $userId = $user['id'];
        $userType = ucfirst($user['role']);

        $result = $this->service->subscribe(
            $request->input('token'), 
            $request->input('device_id'),
            $userId, 
            $userType
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // UNSUBSCRIBE FOR PUSH NOTIFICATION
    // =========================================
    public function unsubscribe(Request $request): Response
    {
        $result = $this->service->unsubscribe(
            $request->input('token'), 
            $request->input('device_id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // FETCH USERS BY ROLE
    // =========================================
    public function fetch(Request $request): Response
    { 
        $result = $this->service->fetch(
            $request->input('role'), 
            (int) $request->input('page')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // DELETE USER
    // =========================================
    public function delete(Request $request): Response
    {
        $result = $this->service->delete(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // SWITCH ACCOUNT
    // =========================================
    public function switch(Request $request): Response
    {
        $result = $this->service->switch(
            $request->input('email'), 
            $request->input('role')
        );
        
        return $this->response->json($result->toArray(), $result->status());
    }
}
