<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Result;
use App\Contracts\SessionInterface;
use App\Support\TextManager;
use App\Events\User\UserRegistered;
use App\Events\User\OtpRequested;
use App\Events\User\ProfileUpdated;
use App\Events\User\UserStatusUpdated;
use App\Events\User\ContactMessageReceived;
use App\Events\EventDispatcher;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Push;
use App\Database\Database;


class UserService
{
    private string $condition = 'leader';
    private string $baseUrl;

    public function __construct(
        protected Result $result,
        protected SessionInterface $session,
        protected TextManager $textProcessor, 
        protected EventDispatcher $eventDispatcher,
        protected User $userModel, 
        protected Wallet $walletModel, 
        protected Push $pushModel,
        protected Database $dbConnection
    ) {
        $this->baseUrl = config('app.base_path', '/projects/showcase/jobspot'); 
    }

    // =========================================
    // REGISTER USER
    // =========================================
    public function register(
        string $avatar,
        string $firstname,
        string $lastname,
        string $email,
        string $contact,
        string $country,
        string $password,
        string $membership,
        string $state,
        string $lga,
        string $receipt,
        int $amount,
        string $narration,
        int $id,
        int $facilitator,
        string $currency,
        string $code
    ): Result {

        $acceptedRoles = ['Dermatologist', 'Doctor', 'Freelancer', 'Lawyer', 'Therapist', 'Vendor'];
        if (!in_array($membership, $acceptedRoles)) {
            return $this->result->error('Role not supported', 409);
        }

        $hasRegistered = $this->userModel->findByEmail($email);
        if ($hasRegistered === true) {
            return $this->result->error('Email already registered', 409);
        }

        $firstname     = $this->textProcessor->formatUserName($firstname);
        $lastname      = $this->textProcessor->formatUserName($lastname);
        $fullName      = $firstname . ' ' . $lastname;
        $contact       = $code . ltrim($contact, '0');
        $password      = password_hash($password, PASSWORD_BCRYPT ?? PASSWORD_ARGON2ID);
        $defaultStatus = 'Pending';
        $defaultBio    = 'N/A';

        $this->dbConnection->beginTransaction();

        try {

            $userId = $this->userModel->createAccount($avatar, $fullName, $email, $contact, $country, $defaultBio, $state, $password, $membership, $defaultStatus);

            if (!$userId) {
                throw new \Exception("User creation failed");
            }

            $identifier = $this->getIdentifier($facilitator);
            $reference  = $this->walletModel->createPayment($amount, $facilitator, $id, $userId, $identifier, $narration, $receipt);

            $this->walletModel->createWallet(0, $userId);
            $this->walletModel->createDetails(0, 'None', 'None', 'None', $currency, $userId);

            $this->userModel->trackReferral($id, $userId, $this->condition);

            $this->dbConnection->commit();

        } catch (\Throwable $e) {

            $this->dbConnection->rollBack();

            return $this->result->error('Registration failed: ' . $e->getMessage(), 500);
        }

        $this->eventDispatcher->dispatch(
            new UserRegistered(
                fullName: $fullName,
                email: $email,
                contact: $contact,
                membership: $membership,
                reference: $narration === 'Auto' ? $reference : null,
            )
        );

        $data = [
            'user' => [
                'name'  => $fullName, 
                'email' => $email, 
                'phone' => $contact
            ],
            'reference' => $narration === 'Auto' ? $reference : null
        ];

        return $this->result->success('Registration successful', 201, $data);
    }

    // =========================================
    // LOGIN USER
    // =========================================
    public function login(
        string $email,
        string $password
    ): Result {

        $user = $this->userModel->findByEmail($email);
        if (!$user) {
            return $this->result->error('User not found', 404);
        }

        if (in_array(strtolower($user['user_role']), ['leader'])) {
            return $this->result->error('Access denied', 403);
        }
        
        if (in_array(strtolower($user['user_status']), ['deactivated', 'pending'])) {
            return $this->result->error('Cannot login at this time', 403);
        }

        if (!password_verify($password, $user['user_password']) || $email !== $user['email']) {
            return $this->result->error('Invalid credentials', 401);
        }

        $data = [
            'id'    => $user['user_id'],
            'name'  => $user['fullname'],
            'email' => $user['email'],
            'role'  => strtolower($user['user_role'])
        ];

        // Basic session login (can be switched to JWT or other token-based auth)
        $this->session->basicLogin($data);

        $dadhboardPath = $this->getPath($data['role']);

        return $this->result->success('Login successful', ['dashboard' => $dadhboardPath, 'user' => $data]);
    }

    // =========================================
    // GET OTP
    // =========================================
    public function sendOtp(
        string $email
    ): Result {

        $user = $this->userModel->findByEmail($email);
        if ($user === false) {
            return $this->result->error('User not found', 404);
        }

        $otp = rand(100000, 999999);

        $data = [
            'code'       => $otp,
            'email'      => $email,
            'expires_at' => time() + 300
        ];

        $this->session->store('otp', $data);

        $this->eventDispatcher->dispatch(
            new OtpRequested(
                name: $user['fullname'],
                email: $email,
                otp: $otp,
            )
        );

        return $this->result->success('OTP sent to your email');
    }

    // =========================================
    // RESET PASSWORD
    // =========================================
    public function reset(
        int $otp,
        string $password
    ): Result {

        $sessionOtp = $this->session->retrieve('otp');

        if (!$sessionOtp || time() > $sessionOtp['expires_at']) {
            return $this->result->error('OTP expired or not set', 400);
        }

        if ($payload['otp'] != $sessionOtp['code']) {
            return $this->result->error('Invalid OTP', 401);
        }

        $email          = $sessionOtp['email'];
        $hashedPassword = password_hash($payload['password'], PASSWORD_BCRYPT);

        $success = $this->userModel->updatePassword($email, $hashedPassword);
        if ($success === false) {
            return $this->result->error('Failed to reset password', 500);
        } 

        $this->session->terminate('otp');

        return $this->result->success('Password reset successful');
    }

    // =========================================
    // UPDATE BIO
    // =========================================
    public function update(
        string $bio, 
        int $userId
    ): Result {

        $updated = $this->userModel->updateDetails($bio, $userId);
        if ($updated === false) {
            return $this->result->error('Update failed', 500);
        } 

        return $this->result->success('Details updated successfully');
    }

    // =========================================
    // UPDATE SOCIAL HANDLES
    // =========================================
    public function social(
        string $facebook,
        string $instagram,
        string $tiktok,
        string $twitter, 
        int $userId
    ): Result {

        $updated = $this->userModel->updateSocials($facebook, $instagram, $tiktok, $twitter, $userId);
        if ($updated === false) {
            return $this->result->error('Update failed', 500);
        } 
        
        return $this->result->success('Socials updated successfully');
    }

    // =========================================
    // UPDATE PROFILE PICTURE
    // =========================================
    public function profile(
        string $avatar, 
        int $userId
    ): Result {

        $profile = $this->userModel->getProfile($userId);
        if ($profile === null) {
            return $this->result->error('Profile not found', 404);
        }

        $updated = $this->userModel->updateProfile($avatar, $userId);
        if ($updated === false) {
            return $this->result->error('Failed to update profile', 500);
        }

        if ($profile !== 'None') {

            $this->eventDispatcher->dispatch(
                new ProfileUpdated(
                    oldAvatar: $profile,
                    newAvatar: $avatar,
                )
            );

        }

        return $this->result->success('Profile updated successfully');
    }

    // =========================================
    // UPDATE PASSWORD
    // =========================================
    public function password(
        string $currentPassword, 
        string $newPassword,
        int $userId
    ): Result {

        $user = $this->userModel->findById($userId);
        if ($user === false) {
            return $this->result->error('User not found', 404);
        }

        $email      = $user['email'];
        $dbPassword = $user['user_password'];

        if (password_hash($newPassword, PASSWORD_BCRYPT) === $dbPassword) {
            return $this->result->error('New password cannot be the same as the old password', 400);
        }

        if (password_verify($currentPassword, $dbPassword)) {

            $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

            $success = $this->userModel->updatePassword($email, $hashedPassword);
            if ($success === false) {
                return $this->result->error('Failed to change password', 500);
            } 

            return $this->result->success('Password changed successfully');
        } else {
           return $this->result->error('Failed to verify password', 500);
        }
    }

    // =========================================
    // UPDATE STATUS
    // =========================================
    public function status(
        string $status,
        int $id
    ): Result {

        $status = $this->userModel->updateStatus($status, $id);
        if ($status === false) {
            return $this->result->error('Failed to update status', 500);
        }

        $userDetails = $this->userModel->findById($id);
        $userName    = $userDetails['fullname'];
        $userEmail   = $userDetails['email'];

        $this->eventDispatcher->dispatch(
            new UserStatusUpdated(
                name: $userName,
                email: $userEmail,
                status: $status,
            )
        );

        return $this->result->success('Account status updated successfully');
    }

    // =========================================
    // COUNT USERS
    // =========================================
    public function count(): Result
    { 
        $counts = $this->userModel->countAllRoles();
        /*if (count($counts) === 0) {
            return $this->response->fail('Counts failed', 500);
        }*/
        
        return $this->result->success('Counts fetched successfully', ['counts' => $counts]);
    }

    // =========================================
    // LOGOUT USER
    // =========================================
    public function logout(
        ?string $role
    ): Result {

        if (!isset($role) || is_null($role)) {
            return $this->result->error('User role not found', 400);
        }

        $loginPath = $this->baseUrl . (strtolower($role) === 'admin' ? '/admin' : '/login');

        $this->session->terminate('user');
        $this->session->destroy();

        return $this->result->success('Logout successful', ['redirect' => $loginPath]);
    }

    // =========================================
    // SEND CONTACT MESSAGE
    // =========================================
    public function contact(
        string $name,
        string $email,
        string $contact,
        string $country,
        string $subject,
        string $message,
        string $code
    ): Result {

        $contact = $code . ltrim($contact, '0');

        $this->eventDispatcher->dispatch(
            new ContactMessageReceived(
                name: $name,
                email: $email,
                contact: $contact,
                country: $country,
                subject: $subject,
                message: $message,
            )
        );

        return $this->result->success('Message sent successfully');
    }

    // =========================================
    // SUBSCRIBE TO PUSH NOTIFICATION
    // =========================================
    public function subscribe(
        string $token, 
        string $deviceId,
        int $userId, 
        string $userType
    ): Result {

        $subscribed = $this->pushModel->saveToken($token, $deviceId, $userId, $userType);
        if ($subscribed) {
            return $this->result->success('Sync successful');
        } else {
            return $this->result->error('Sync failed');
        }
    }

    // =========================================
    // UNSUBSCRIBE TO PUSH NOTIFICATION
    // =========================================
    public function unsubscribe(
        string $token, 
        string $deviceId
    ): Result {

        $deleted = $this->pushModel->deactivateToken($token, $deviceId);
        if ($deleted === false) {
            return $this->result->error('Failed to disable notifications', 500);
        }
        return $this->result->success('Notifications disabled successfully');
    }

    // =========================================
    // GET USERS BY ROLE
    // =========================================
    public function fetch(
        string $role, 
        int $page
    ): Result { 

        $users = $this->userModel->getByRole($role, $page);
        /*if (count($users['users']) === 0) {
            return $this->result->error('Failed to fetch users', 500);
        }*/
        
        return $this->result->success('Users fetched successfully', $users);
    }

    // =========================================
    // DELETE USER
    // =========================================
    public function delete(
        int $id
    ): Result {

        $deleted = $this->userModel->deleteUser($id);
        if ($deleted === false) {
            return $this->result->error('Failed to delete user', 500);
        } 
        
        return $this->result->success('User deleted successfully');
    }

    // =========================================
    // SWITCH USER ROLE
    // =========================================
    public function switch(
        string $email, 
        string $role
    ): Result {

        $allowedEmail = 'chukwuebukaokeke09@gmail.com';

        if ($email !== $allowedEmail) {
            return $this->result->error('Email invalid', 401);
        }

        $user = $this->userModel->findByEmail($email);
        if ($user === false) {
            return $this->result->error('User not found', 404);
        }

        $updated = $this->userModel->updateRole($email, $role);
        if ($updated === false) {
            return $this->result->error('Failed to update role', 500);
        } 

        $loginPath = $this->baseUrl . (strtolower($role) === 'admin' ? '/admin' : '/login');

        return $this->result->success('Role switched successfully', ['redirect' => $loginPath, 'base_path' => config('app.base_path')]);
    }

    // =========================================
    // GET IDENTIFIER
    // =========================================
    private function getIdentifier(
        string $channel
    ): string {

        $maps = [
            'Admin'  => 'ADM',
            'User'   => 'USR',
            'Leader' => 'LDR'
        ];

        return $maps[$channel];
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

    // =========================================
    // GET DASHBOARD PATH
    // =========================================
    private function getPath(
        string $role
    ): string {

        $paths = [

            'admin'  => '/dashboard',

            'worker' => '/dashboard',
        ];

        $url = rtrim($this->baseUrl, '/') . '/' . ltrim($paths[strtolower($role)] ?? 'user', '/');

        return $url;

    }
}
