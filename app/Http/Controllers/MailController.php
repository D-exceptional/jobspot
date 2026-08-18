<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Request;
use App\Http\Response;
use App\Services\MailService;

class MailController extends Controller
{ 
    public function __construct(
        protected Response $response,
        protected MailService $service
    ) {}

    // =========================================
    // COUNT INBOX
    // =========================================
    public function countInbox(Request $request): Response
    {
        $email = $request->user()['email'];
        $result = $this->service->countInbox($email);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // COUNT OUTBOX
    // =========================================
    public function countOutbox(Request $request): Response
    {
        $name = $request->user()['name'];
        $result = $this->service->countOutbox($name);

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET INBOX MESSAGES
    // =========================================
    public function getInbox(Request $request): Response
    {
        $email = $request->user()['email'];
        $result = $this->service->getInbox(
            $email, 
            (int) $request->input('page')
        );      

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET OUTBOX MESSAGES
    // =========================================
    public function getOutbox(Request $request): Response
    {
        $name = $request->user()['name'];
        $result = $this->service->getOutbox(
            $name, 
            (int) $request->input('page')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // GET SINGLE MAIL DATA
    // =========================================
    public function getMail(Request $request): Response
    {
        $result = $this->service->getMail(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());                
    }

    // =========================================
    // DELETE MAIL
    // =========================================
    public function deleteMail(Request $request): Response
    {
        $result = $this->service->deleteMail(
            (int) $request->input('id')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // SUBSCRIBE TO MAIL LIST
    // =========================================
    public function subscribeMail(Request $request): Response
    {
        $result = $this->service->subscribeMail(
            $request->input('email')
        );

        return $this->response->json($result->toArray(), $result->status());
    }

    // =========================================
    // SEND BULK MAIL
    // =========================================
    public function sendBulk(Request $request): Response
    {
        $file = $request->file('attachment');
        $hasAttachment = isset($file) && !empty($file);

        $result = $this->service->sendBulk(
            $request->input('recipients'),
            $request->input('subject'),
            $request->input('message'),
            $request->input('sender'),
            $hasAttachment,
            $file
        );

        return $this->response->json($result->toArray(), $result->status());
    }
}
