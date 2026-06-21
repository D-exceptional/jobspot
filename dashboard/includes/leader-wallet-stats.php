<tr>
    <td>#</td>
    <td>Referral Earnings</td>
    <td>
        <?= $currencyManager->format((float)$walletStats['referral_total'] ?? 0); ?>
    </td>
    <td class="balance">
        <?= $currencyManager->format((float)$walletStats['referral_balance'] ?? 0); ?>
    </td>
    <td>
        <?php
            $referralBalance = $walletStats['referral_balance'] ?? 0;
        ?>

        <?php if ($referralBalance > 500): ?>

            <?php if ($currentDay === $payDay): ?>
                <button type="button" class="btn-success btn-referral-withdraw btn-sm" data-description="Referral Withdrawal">Withdraw</button>
            <?php else: ?>
                <button type="button" class="btn-error btn-sm" disabled>Withdraw</button>
            <?php endif; ?>

        <?php else: ?>
            <button type="button" class="btn-error btn-sm" disabled>Insufficient Balance</button>
        <?php endif; ?>

    </td>
</tr>
<tr>
    <td>#</td>
    <td>Task Earnings</td>
    <td>
        <?= $currencyManager->format((float)$walletStats['task_total'] ?? 0); ?>
    </td>
    <td class="balance">
        <?= $currencyManager->format((float)$walletStats['task_balance'] ?? 0); ?>
    </td>
    <td>
        <?php
            $taskBalance = $walletStats['task_balance'] ?? 0;
        ?>

        <?php if ($taskBalance > 0): ?>

            <?php if ($taskBalance >= 15000): ?>

                <?php if ($currentDay === $payDay): ?>
                    <button type="button" class="btn-success btn-task-withdraw btn-sm" data-description="Task Withdrawal">Withdraw</button>
                <?php else: ?>
                    <button type="button" class="btn-error btn-sm" disabled>Withdraw</button>
                <?php endif; ?>

            <?php else: ?>
                <button type="button" class="btn-error btn-sm" disabled>
                    ₦15,000.00 and above required to enable withdrawal
                </button>
            <?php endif; ?>

        <?php else: ?>
            <button type="button" class="btn-error btn-sm" disabled>Insufficient Balance</button>
        <?php endif; ?>

    </td>
</tr>
<!------ TOP LEADER DATA SECTION ------>
<?php if ($rank === 'Top'): ?>
    <tr>
        <td>#</td>
        <td>Bonus Earnings</td>
        <td>
            <?= $currencyManager->format((float)$walletStats['bonus_total'] ?? 0); ?>
        </td>
        <td class="balance">
            <?= $currencyManager->format((float)$walletStats['bonus_balance'] ?? 0); ?>
        </td>
        <td>
            <?php
                $bonusBalance = $walletStats['bonus_balance'] ?? 0;
            ?>

            <?php if ($bonusBalance > 0): ?>

                <?php if ($bonusBalance >= 15000): ?>

                    <?php if ($currentDay === $payDay): ?>
                        <button type="button" class="btn-success btn-bonus-withdraw btn-sm" data-description="Bonus Withdrawal">Withdraw</button>
                    <?php else: ?>
                        <button type="button" class="btn-error btn-sm" disabled>Withdraw</button>
                    <?php endif; ?>

                <?php else: ?>
                    <button type="button" class="btn-error btn-sm" disabled>
                        ₦15,000.00 and above required to enable withdrawal
                    </button>
                <?php endif; ?>

            <?php else: ?>
                <button type="button" class="btn-error btn-sm" disabled>Insufficient Balance</button>
            <?php endif; ?>
        </td>
    </tr>
<?php endif; ?>
<!------ TOP LEADER DATA SECTION ENDS ------>