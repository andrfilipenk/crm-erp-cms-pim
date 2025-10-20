<?php

namespace Modules\CRM\Services;

use Modules\CRM\Models\Account;
use Modules\CRM\Models\Activity;
use App\Services\AuditService;

/**
 * Account Management Service
 */
class AccountService
{
    /**
     * Create account
     */
    public function create(array $data, ?int $userId = null): Account
    {
        $account = Account::create($data);
        
        AuditService::logCreate('Account', $account->id, $data, $userId);
        
        $this->logActivity($account->id, 'created', 'Account created', $userId);
        
        return $account;
    }
    
    /**
     * Update account
     */
    public function update(int $accountId, array $data, ?int $userId = null): Account
    {
        $account = Account::findOrFail($accountId);
        $oldData = $account->toArray();
        
        $account->update($data);
        
        AuditService::logUpdate('Account', $accountId, $oldData, $data, $userId);
        
        $this->logActivity($accountId, 'updated', 'Account updated', $userId);
        
        return $account;
    }
    
    /**
     * Get account revenue summary
     */
    public function getRevenueSummary(int $accountId): array
    {
        $opportunities = \Modules\CRM\Models\Opportunity::query()
            ->where('account_id', '=', $accountId)
            ->get();
        
        $summary = [
            'total_opportunities' => count($opportunities),
            'won_count' => 0,
            'lost_count' => 0,
            'open_count' => 0,
            'total_won_value' => 0,
            'total_pipeline_value' => 0,
        ];
        
        foreach ($opportunities as $opp) {
            if ($opp->stage === 'closed_won') {
                $summary['won_count']++;
                $summary['total_won_value'] += $opp->amount;
            } elseif ($opp->stage === 'closed_lost') {
                $summary['lost_count']++;
            } else {
                $summary['open_count']++;
                $summary['total_pipeline_value'] += $opp->amount;
            }
        }
        
        return $summary;
    }
    
    /**
     * Log activity
     */
    private function logActivity(int $accountId, string $type, string $description, ?int $userId = null): void
    {
        Activity::create([
            'type' => $type,
            'subject' => $description,
            'description' => $description,
            'related_type' => 'Account',
            'related_id' => $accountId,
            'user_id' => $userId,
            'activity_date' => date('Y-m-d H:i:s'),
        ]);
    }
}
