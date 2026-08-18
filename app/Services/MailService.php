<?php

declare(strict_types=1);

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;  
use PHPMailer\PHPMailer\SMTP;

use App\Core\Result;
use App\Support\TextManager;
use App\Events\Mail\MailSent;
use App\Events\EventDispatcher;
use App\Models\Mail;

class MailService
{
    private array $smtpConfig = [];
    private string $baseUrl;

    public function __construct(
        protected Result $result,
        protected TextManager $textProcessor,
        protected EventDispatcher $eventDispatcher,
        protected Mail $mailModel,
    ) {
        $this->smtpConfig = [
            'host'      => env('MAIL_HOST'),
            'username'  => env('MAIL_USERNAME'),
            'password'  => env('MAIL_PASSWORD'),
            'fromEmail' => env('MAIL_ADDRESS'),
            'fromName'  => env('MAIL_SENDER'),
            'port'      => env('MAIL_PORT'),
            'secure'    => env('MAIL_SECURE')
        ];

        $this->baseUrl = config('app.base_path', '/projects/showcase/jobspot'); 
    }

    // =========================================
    // COUNT INBOX
    // =========================================
    public function countInbox(
        string $email
    ): Result {

        $count = $this->mailModel->countInbox($email);
        if ($count === null) return $this->result->error('Failed to get count', 500);

        return $this->result->success('Inbox counted', ['count' => $count]);
    }

    // =========================================
    // COUNT OUTBOX
    // =========================================
    public function countOutbox(
        string $name
    ): Result {

        $count = $this->mailModel->countOutbox($name);
        if ($count === null) return $this->result->error('Failed to get count', 500);

        return $this->result->success('Outbox counted', ['count' => $count]);
    }

    // =========================================
    // GET INBOX MESSAGES
    // =========================================
    public function getInbox(
        string $email, 
        int $page
    ): Result {

        $inbox = $this->mailModel->getInbox($email, $page);
        // if (count($inbox['mails']) === 0) return $this->response->fail('No inbox to fetch', 200);

        return $this->result->success('Inbox fetched', $inbox);
    }

    // =========================================
    // GET OUTBOX MESSAGES
    // =========================================
    public function getOutbox(
        string $name, 
        int $page
    ): Result {

        $outbox = $this->mailModel->getOutbox($name, $page);
        // if (count($outbox['mails']) === 0) return $this->response->fail('No outbox to fetch', 200);

        return $this->result->success('Outbox fetched', $outbox);
    }

    // =========================================
    // GET SINGLE MAIL
    // =========================================
    public function getMail(
        int $id
    ): Result {

        $mail = $this->mailModel->getMail($id);
        if ($mail === false) return $this->result->error('Failed to fetch mail', 500);

        return $this->result->success('Mail fetched', ['mail' => $mail]);
    }

    // =========================================
    // DELETE MAIL
    // =========================================
    public function deleteMail(
        int $id
    ): Result { 

        $deleted = $this->mailModel->deleteMail($id);
        if ($deleted === false) return $this->result->error('Failed to delete mail', 500);
        
        return $this->result->success('Mail deleted successfully');
    }

    // =========================================
    // SUBSCRIBE TO MAIL LIST
    // =========================================
    public function subscribeMail(
        string $email
    ): Result {  

        $check = $this->mailModel->checkMail($email);
        if ($check === false) {
           $subscribed = $this->mailModel->subscribeMail($email);

           if ($subscribed === false) {
             return $this->result->error('Failed to subscribe mail', 500);
           }
           else {
            return $this->result->success('Mail subscribed successfully');
           }
        }
        else {
            return $this->result->success('Mail already subscribed');
        }
    }

    // =========================================
    // SEND BULK MAIL (ENTRY POINT)
    // =========================================
    public function sendBulk(
        array $recipients,
        string $subject,
        string $message,
        string $sender,
        bool $hasAttachment = false, 
        array $file = []
    ): mixed {

        if (empty($subject) || empty($message) || empty($sender)) {
            return $this->result->error('Some fields are empty. Check all entries and try again.', 400);
        }

        if (empty($recipients)) {
            return $this->result->error('No recipients specified for this process.', 400);
        }

        return $this->processBulkMail($recipients, $subject, $message, $sender, $hasAttachment, $file);
    }

    // =========================================
    // PROCESS BULK MAIL DATA
    // =========================================
    private function processBulkMail(
        array $recipients,
        string $subject,
        string $message,
        string $sender,
        bool $hasAttachment = false, 
        array $file = []
    ): Result {

        $type     = $hasAttachment ? 'Multimedia' : 'Text';
        $filename = null;
        $file_ext = null;
        $filePath = null;

        // Handle file upload if exists
        if ($hasAttachment && !empty($file['name'])) {
            $targetDir = dirname(__DIR__) . "/../attachments/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $filename = basename($file['name']);
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            $tmp_name = $file['tmp_name'];

            $allowed_exts = ["jpeg", "png", "jpg", "pdf", "mp3", "mp4", "docx"];
            if (!in_array($file_ext, $allowed_exts)) {

                return $this->result->error('Invalid file type. Allowed: .jpg, .jpeg, .png, .pdf, .mp3, .mp4, .docx', 400);
            }

            $filePath = $targetDir . $filename;
            if (!move_uploaded_file($tmp_name, $filePath)) {

                return $this->result->error('Failed to upload attachment', 500); 
            }
        }

        // Prepare messages
        $mailRecipients = [];

        foreach ($recipients as $receiver) {
            $fullname    = $receiver['name'] ?? 'User';
            $email       = $receiver['email'] ?? '';
            $recipientId = (int) $receiver['id'] ?? null;
            $member      = $receiver['member'] ?? null;
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) continue;

            $fullMessage = "
                <b style='font-size: 20px;'>Dear {$fullname}, </b>
                <br>
                <hr style='opacity:0;'>
                {$message}
            ";

            $mailRecipients[] = [
                "mail_type"      => $type,
                "mail_subject"   => $subject,
                "mail_sender"    => $sender,
                "mail_receiver"  => $email,
                "mail_message"   => $this->textProcessor->formatMailMessage($fullMessage),
                "mail_filename"  => $filename,
                "mail_extension" => $file_ext,
                "userId"         => $recipientId,
                "member"         => $member,
            ];
        }

        $this->eventDispatcher->dispatch(
            new MailSent(
                recipients: $mailRecipients,
                hasAttachment: $hasAttachment,
                type: $type,
            )
        );

        return $this->result->success('Message queued successfully');
    }
}
