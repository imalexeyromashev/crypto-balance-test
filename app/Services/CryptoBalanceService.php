<?php

namespace App\Services;

use App\Models\User;
use App\Models\CryptoTransaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CryptoBalanceService
{
    public function deposit(User $user, float $amount, string $txid): array
    {
        DB::beginTransaction();

        try {
            $exists = CryptoTransaction::where('txid', $txid)->exists();
            if ($exists) {
                throw new \Exception('txid already exists');
            }

            $oldBalance = $user->crypto_balance;
            $newBalance = $oldBalance + $amount;

            $user->crypto_balance = $newBalance;
            $user->save();

            CryptoTransaction::create([
                'user_id' => $user->id,
                'txid' => $txid,
                'type' => 'deposit',
                'amount' => $amount,
                'old_balance' => $oldBalance,
                'new_balance' => $newBalance,
            ]);

            DB::commit();

            return ['success' => true, 'balance' => $newBalance];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function withdraw(User $user, float $amount, string $description = ''): array
    {
        DB::beginTransaction();

        try {
            if ($user->crypto_balance < $amount) {
                throw new \Exception('insufficient funds');
            }

            if ($amount > 50000) {
                throw new \Exception('withdrawal limit exceeded');
            }

            if ($amount > 10000) {
                Log::warning('large withdrawal', [
                    'user' => $user->id,
                    'amount' => $amount
                ]);
            }

            $oldBalance = $user->crypto_balance;
            $newBalance = $oldBalance - $amount;

            $user->crypto_balance = $newBalance;
            $user->save();

            CryptoTransaction::create([
                'user_id' => $user->id,
                'type' => 'withdraw',
                'amount' => -$amount,
                'old_balance' => $oldBalance,
                'new_balance' => $newBalance,
                'description' => $description,
            ]);

            DB::commit();

            return ['success' => true, 'balance' => $newBalance];

        } catch (\Exception $e) {
            DB::rollBack();
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
