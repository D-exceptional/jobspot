<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Result;
use App\Support\TextManager;
use App\Events\Wallet\RequestPlaced;
use App\Events\Wallet\PaymentProcessed;
use App\Events\Wallet\RegistrationPaymentFinalized;
use App\Events\EventDispatcher;
use App\Support\CurrencyManager;
use App\Models\Wallet;
use App\Models\User;

class WalletService 
{
    protected string $secretKey;
    protected string $currency;
    private string $baseUrl;

    public function __construct(
        protected Result $result,
        protected TextManager $textProcessor,
        protected EventDispatcher $eventDispatcher,
        protected CurrencyManager $currencyManager,
        protected Wallet $walletModel, 
        protected User $userModel, 
    ) {
        $this->secretKey  = env('FLW_SECRET_KEY'); 
        $this->currency   = env('BASE_CURRENCY'); 
        $this->baseUrl    = config('app.base_path', '/projects/showcase/jobspot'); 
    }

    // =========================================
    // CREATE PAYMENT
    // =========================================
    public function createPayment(
        float $amount, 
        string $channel, 
        int $facilitatorId, 
        int $userId, 
        string $identifier, 
        string $narration, 
        string $receipt
    ): Result { 

        $reference = $this->walletModel->createPayment($amount, $channel, $facilitatorId, $userId, $identifier, $narration, $receipt);
        if ($reference === null) {
            return $this->result->error('Failed to generate reference', 500);
        }

        $userDetails = $this->userModel->findById($userId);

        $data = [
            'reference' => $reference, 
            'user' => [
                'name'  => $userDetails['fullname'], 
                'email' => $userDetails['email'], 
                'phone' => $userDetails['contact']
            ]
        ];
        
        return $this->result->success('Payment reference generated', $data);
    }

    // =========================================
    // UPDATE PAYMENT DETAILS
    // =========================================
    public function updateDetails(
        int $account, 
        string $bank, 
        string $code, 
        int $userId
    ): Result { 

        $updated = $this->walletModel->updateDetails($account, $bank, $code, $userId);
        if ($updated === false) {
            return $this->result->error('Failed to update details', 400);
        }

        return $this->result->success('Details updated successfully');
    }

    // =========================================
    // REQUEST WITHDRAWAL
    // =========================================
    public function requestFunds(
        int $amount, 
        string $description,
        string $narration,  
        array $user
    ): Result {

        $userId    = $user['id'];
        $userName  = $user['name'];
        $userEmail = $user['email'];
        $userRole  = ucfirst($user['role']);

        $bankDetails     = $this->walletModel->getBankDetails($userId);
        $bank            = $bankDetails['bank_name'];
        $account         = $bankDetails['account_number'];
        $withdrawalTable = $this->getWithdrawalTable($description);

        if (!$bank || $bank === 'None' || !$account || $account === 0) {
            return $this->result->error('Bank details not available. Enter bank details via the profile page to proceed', 400);
        }

        $balance = $this->walletModel->getBalance($withdrawalTable, $userId);
        if ($balance === false) {
           return $this->result->error('Failed to get balance', 500);
        }

        if ($balance === 0 || $amount > $balance) {
            return $this->result->error('Insufficient balance', 400);
        }

        $processedWithdrawal = $this->currencyManager->format((float) $amount); // In Naira

        $request = $this->walletModel->requestFunds($amount, $bank, $account, $narration, $userId);
        if ($request === false) {
           return $this->result->error('Failed to place withdrawal', 500);
        }

        $this->walletModel->debitWallet($withdrawalTable, $amount, $userId);

        $this->eventDispatcher->dispatch(
            new RequestPlaced(
                userId: $userId,
                name: $userName,
                email: $userEmail,
                role: $userRole,
                amount: $processedWithdrawal
            )
        );

        return $this->result->success('Withdrawal successful');
    }

    // =========================================
    // SINGLE TRANSFER
    // =========================================
    public function singleTransfer(
        string $bank,
        int $account,
        int $amount,
        string $narration,
        string $currency,
        string $reference,
        string $name
    ): Result {

        $url = "https://api.flutterwave.com/v3/transfers";

        $body = [
            "account_bank"     => $bank, // Bank code is used (e.g 044)
            "account_number"   => $account,
            "amount"           => $amount,
            "narration"        => $narration,
            "currency"         => $currency,
            "reference"        => $reference,
            "debit_currency"   => $this->currency, // NGN by default
            "beneficiary_name" => $name,
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->secretKey}",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (isset($result['status']) && $result['status'] === 'success') {
            
            return $this->result->success('Transfer queued successfully', $result);
        } else {
            
            return $this->result->error('Transfer queue failed', 400, $result);
        }
    }

    // =========================================
    // BULK TRANSFER
    // =========================================
    public function bulkTransfer(
        string $title,
        array $payouts
    ): Result {

        $url = "https://api.flutterwave.com/v3/bulk-transfers";

        $body = [
            "title"     => $title,
            "bulk_data" => $payouts
        ];

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Authorization: Bearer {$this->secretKey}",
            "Content-Type: application/json"
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if (isset($result['status']) && $result['status'] === 'success') {
        
            // $totalAmount = array_sum(array_column($payouts, 'amount'));

            return $this->result->success('Bulk transfer queued successfully', $result);
        } else {
            
            return $this->result->error('Bulk transfer queue failed', 400, $result);
        }
    }

    // =========================================
    // GET PAYMENT BY REFERENCE
    // =========================================
    public function getByReference(
        string $type,
        string $reference
    ): Result {

        $payment = $this->walletModel->getOne($type, $reference);
        if ($payment === false) {
            return $this->result->error('Failed to fetch payment', 500);
        }
        
        return $this->result->success('Payment fetched', ['payment' => $payment]);
    }

    // =========================================
    // GET PAYMENTS BY USERS
    // =========================================
    public function getPaymentsByUser(
        string $type, 
        int $userId,
        int $page
    ): Result {

        $payments = $this->walletModel->getPaymentsByUser($type, $userId, $page);
        if ($payments === false) {
            return $this->result->error('Failed to fetch payments', 400);
        }
        
        return $this->result->success('Payments fetched', $payments);
    }

    // =========================================
    // GET PAYMENTS BY TYPE
    // =========================================
    public function getPaymentsByType(
        string $type, 
        int $page
    ): Result {

        $payments = $this->walletModel->getPaymentsByType($type, $page);
        if ($payments === false) {
            return $this->result->error('Failed to fetch payments', 400);
        }
        
        return $this->result->success('Payments fetched', ['payments' => $payments]);
    }

    // =========================================
    // GET PAYMENTS BY STATUS
    // =========================================
    public function getPaymentsByStatus(
        string $type,
        string $status, 
        int $page
    ): Result {

        $payments = $this->walletModel->getPaymentsByStatus($type, $status, $page);
        if ($payments === false) {
            return $this->result->error('Failed to fetch payments', 400);
        }
        
        return $this->result->success('Payments fetched', ['payments' => $payments]);
    }

    // =========================================
    // GET PAYOUTS BY STATUS
    // =========================================
    public function getPayoutsByStatus(
        string $status, 
        int $page
    ): Result {

        $payments = $this->walletModel->getWithdrawalsByStatus($status, $page);
        if (count($payments['payments']) === 0) {
            return $this->result->error('Failed to fetch payments', 400);
        }
        
        return $this->result->success('Payments fetched', $payments);
    }

    // =========================================
    // GET PAYMENTS BY CHANNEL
    // =========================================
    public function getPaymentsByChannel(
        string $channel, 
        string $status, 
        int $page
    ): Result {

        $payments = $this->walletModel->getPaymentsByChannel($channel, $status, $page);
        if (count($payments['payments']) === 0) {
            return $this->result->error('Failed to fetch payments', 400);
        }
        
        return $this->result->success('Payments fetched', $payments);
    }

    // =========================================
    // EXTRACT DATA FROM REFERENCE
    // =========================================
    private function decodeReference(
        string $reference
    ): Result {

        $parts = explode('-', $reference);

        if (count($parts) < 3) {
            return [null, null];
        }

        return [
            'type' => strtoupper($parts[1]),  // WAL or WIT
            'date' => $parts[2]               // optional use
        ];
    }

    // =========================================
    // FINALIZE TRANSACTION
    // =========================================
    private function finalizeTransaction(
        ?string $reference = null, 
        ?string $status = null, 
        ?float $amount = null, 
        ?string $denomination = null
    ): bool {

        $decoded = $this->decodeReference($reference);
        $type = $decoded['type'];

        if ($type === 'REG') {
            return $this->finalizeRegistrationPayment($reference, $status, $amount);
        }

        if ($type === 'WIT') {
            return $this->finalizeWithdrawal($reference, $status);
        }

        return false;
    }

    // =========================================
    // FINALIZE WITHDRAWAL PAYOUT
    // =========================================
    private function finalizeWithdrawal(
        string $reference, 
        string $status
    ): bool {

        $record = $this->walletModel->getByReference('withdrawals', 'reference', $reference, 'withdrawal_status', 'Pending');
        if (!$record) return false;

        if (in_array($record['status'], ['Completed', 'Failed'])) return true;

        $userId      = $record['user_id'];
        $userDetails = $this->userModel->findById($userId);
        $userName    = $userDetails['fullname'];
        $userEmail   = $userDetails['email'];
        $userRole    = $userDetails['user_role'];

        if ($status === 'successful') {

            $amount = $amount ?: $record['amount'];

            $processedAmount = $this->currencyManager->format((float) $amount);

            $this->walletModel->updateWithdrawalStatus('Completed', $reference);

            $this->eventDispatcher->dispatch(
                new PaymentProcessed(
                    userId: $userId,
                    name: $userName,
                    email: $userEmail,
                    role: $userRole,
                    amount: $processedAmount,
                    reference: $reference,
                )
            );

            return true;
        }

        if ($status === 'failed') {
            $this->walletModel->updateWithdrawalStatus('Failed', $reference);
            return true;
        }

        $this->walletModel->updateWithdrawalStatus(ucfirst($status), $reference);
        return false;
    }

    // =========================================
    // PROCESS COMMISSIONS
    // =========================================
    private function processCommissions(
        int $facilitatorId
    ): bool {

        define('TOP_LEVEL_ADMINS', json_encode([1, 3]));
        define('DIRECT_ADMIN_COMMISSION', 9000);
        define('DIRECT_SAVINGS_COMMISSION', 1000);
        define('SHARED_ADMIN_COMMISSION', 5000);  
        define('SHARED_SAVINGS_COMMISSION', 1000);
        define('AFFILIATE_COMMISSION', 4000);

        $topAdmins          = json_decode(TOP_LEVEL_ADMINS);
        $isAdminRegistraion = in_array($facilitatorId, $topAdmins);

        if ($isAdminRegistraion) {

            $this->distributeAdminCommission(DIRECT_ADMIN_COMMISSION, 'Admin');
            $this->walletModel->updateLegacyWallet('wallet_savings', DIRECT_SAVINGS_COMMISSION);

            return true;
        }
        else {

            $this->walletModel->updateLegacyWallet('wallet_savings', SHARED_SAVINGS_COMMISSION);
            $this->walletModel->updateAffiliateWallet(AFFILIATE_COMMISSION, $facilitatorId);
            $this->distributeAdminCommission(SHARED_ADMIN_COMMISSION, 'Leader');

            return true;
        }
    }

    // =========================================
    // DISTRIBUTE ADMIN COMMISSIONS
    // =========================================
    private function distributeAdminCommission(
        float $amount, 
        string $type
    ): void {

        $wisdomCommission   = $type === 'Admin' ? $amount * 0.90 : $amount * 0.90;
        $thompsonCommission = $type === 'Admin' ? $amount * 0.10 : $amount * 0.10;

        $adminCommissions = [
            1 => $wisdomSavings,    
            3 => $thompsonCommission 
        ];

        foreach ($adminCommissions as $adminId => $commission) {
            $this->walletModel->creditWallet('wallet_admin', $commission, $adminId);
        }
    }

    // =========================================
    // FINALIZE REGISTRATION PAYMENT
    // =========================================
    private function finalizeRegistrationPayment(
        ?string $reference = null, 
        ?string $status = null, 
        ?float $amount = null
    ): bool {

        $record = $this->walletModel->getByReference('membership_payment', 'payment_ref', $reference, 'payment_status', 'Pending');
        if (!$record) return false;

        if (in_array($record['status'], ['Completed', 'Failed'])) return true;

        $userId         = $record['user_id'];
        $userDetails    = $this->userModel->findById($userId);
        $userName       = $userDetails['fullname'];
        $userEmail      = $userDetails['email'];
        $userRole       = strtolower($userDetails['user_role']);
        $facilitatorId  = $record['facilitator_id'];

        // Store registration enabler
        $regType = 'Admin';

        // Store affiliate details if any
        $affiliateData = [
            'id' => null,
            'name' => null,
            'email' => null,
            'role' => null,
        ];

        if ($status === 'successful') {

            $amount = $amount ?: $record['amount'];

            $this->userModel->activateAccount($userId);
            $this->processCommissions($facilitatorId);
            $this->walletModel->updatePaymentStatus('Completed', $reference);


            if (!in_array($facilitatorId, [1, 2, 3])) {

                $regType = 'Affiliate';

                $affiliateDetails = $this->userModel->findById($facilitatorId);
                $affiliateName    = $affiliateDetails['fullname'];
                $affiliateEmail   = $affiliateDetails['email'];
                $affiliateRole    = strtolower($affiliateDetails['user_role']);

                // Update affiliate data
                $affiliateData['id']    = $facilitatorId;
                $affiliateData['name']  = $affiliateName;
                $affiliateData['email'] = $affiliateEmail;
                $affiliateData['role']  = $affiliateRole;

            }

            $this->eventDispatcher->dispatch(
                new RegistrationPaymentFinalized(
                    userId: $userId,
                    userEmail: $userEmail,
                    userRole: $userRole,
                    regType: $regType,
                    affiliateId: $affiliateData['id'],
                    affiliateName: $affiliateData['name'],
                    affiliateEmail: $affiliateData['email'],
                    affiliateRole: $affiliateData['role'],
                )
            );

            return true;
        }

        if ($status === 'failed') {
            $this->walletModel->updatePaymentStatus('Failed', $reference);
            return true;
        }

        // Any other state → pending
        $this->walletModel->updatePaymentStatus(ucfirst($status), $reference);
        return false;
    }

    // =========================================
    // AUTO VERIFY PAYMENT
    // =========================================
    public function verifyPaymentAuto(
        int $id,
        string $reference
    ): Result {

        $url = "https://api.flutterwave.com/v3/transactions/{$id}/verify";
        $response = curl_exec(curl_init($url));
        $result = json_decode($response, true);

        if (!isset($result['data']['status'])) {
            return $this->result->success("We are waiting for payment confirmation", ['pending' => true]);
        }

        $status       = strtolower($result['data']['status']);
        $amount       = $result['data']['amount'] ?? null;
        $denomination = $result['data']['currency'] ?? null;

        $done = $this->finalizeTransaction($reference, $status, $amount, $denomination);

        if ($done) {
            return $this->result->success("Transaction processed", ['status' => $status]);
        }

        return $this->result->success("Transaction pending, awaiting webhook...");
    }

    // =========================================
    // MANUALLY VERIFY PAYMENT
    // =========================================
    public function verifyPaymentManual(
        string $reference
    ): Result {

        $record = $this->walletModel->getByReference('membership_payment', 'payment_ref', $reference, 'payment_status', 'Pending');
        if (!$record) {
            return $this->result->error('Payment not found', 404);
        } 

        if (in_array($record['status'], ['Completed', 'Failed'])) {
            return $this->result->error('Payment already processed', 400);
        } 

        $userId        = $record['user_id'];
        $userDetails   = $this->userModel->findById($userId);
        $userName      = $userDetails['fullname'];
        $userEmail     = $userDetails['email'];
        $userType      = $userDetails['user_role'];
        $userRole      = strtolower($userType);
        $facilitatorId = $record['facilitator_id'];

        // Store registration enabler
        $regType = 'Admin';

        // Store affiliate details if any
        $affiliateData = [
            'id' => null,
            'name' => null,
            'email' => null,
            'role' => null,
        ];


        $this->userModel->activateAccount($userId);
        $this->processCommissions($facilitatorId);
        $this->walletModel->updatePaymentStatus('Completed', $reference);


        if (!in_array($facilitatorId, [1, 2, 3])) {

            $regType = 'Affiliate';

            $affiliateDetails = $this->userModel->findById($facilitatorId);
            $affiliateName    = $affiliateDetails['fullname'];
            $affiliateEmail   = $affiliateDetails['email'];
            $affiliateRole    = strtolower($affiliateDetails['user_role']);

            // Update affiliate data
            $affiliateData['id']    = $facilitatorId;
            $affiliateData['name']  = $affiliateName;
            $affiliateData['email'] = $affiliateEmail;
            $affiliateData['role']  = $affiliateRole;

        }

        $this->eventDispatcher->dispatch(
            new RegistrationPaymentFinalized(
                userId: $userId,
                userEmail: $userEmail,
                userRole: $userRole,
                regType: $regType,
                affiliateId: $affiliateData['id'],
                affiliateName: $affiliateData['name'],
                affiliateEmail: $affiliateData['email'],
                affiliateRole: $affiliateData['role'],
            )
        );

        return $this->result->success('Payment processed and completed successfully', 200);
    }

    // =========================================
    // GET PAYMENT SUMMARY
    // =========================================
    public function getPaymentSummary(
        string $view, 
        int $userId, 
        string $period, 
        string $startDate, 
        string $endDate
    ): Result {  

        $stats = $this->walletModel->getPaymentAndRevenueByPeriod($view, $userId, $period, $startDate, $endDate);

        return $this->result->success('Stats fetched', $stats);
    }

    // =========================================
    // GET TABLE
    // =========================================
    private function getWithdrawalTable(
        string $description
    ): string {
        
        $maps = [
            'Admin Withdrawal'    => 'wallet_admin',
            'Task Withdrawal'     => 'wallet_task',
            'Referral Withdrawal' => 'wallet_referrals',
            'Bonus Withdrawal'    => 'wallet_bonus'
        ];

        return $maps[$description];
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
