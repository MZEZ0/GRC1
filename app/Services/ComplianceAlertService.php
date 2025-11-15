<?php

namespace App\Services;

use App\Models\Assessments;
use App\Models\Notifications;
use App\Models\Risks;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class ComplianceAlertService
{
    public function run(): void
    {
        $this->createOverdueRiskAlerts();
        $this->createPendingAssessmentAlerts();
    }

    protected function createOverdueRiskAlerts(): void
    {
        $overdueRisks = Risks::overdue()->get();

        if ($overdueRisks->isEmpty()) {
            return;
        }

        $admins = User::role('Admin')->get();

        foreach ($overdueRisks as $risk) {
            $this->notifyUsers($admins, [
                'type' => 'risk_overdue',
                'context_id' => $risk->id,
                'context_type' => Risks::class,
                'title' => "Risk treatment overdue: {$risk->title}",
                'message' => "Risk {$risk->risk_code} is past its treatment due date.",
            ]);

            if ($risk->owner) {
                $this->notifyUsers(collect([$risk->owner]), [
                    'type' => 'risk_overdue',
                    'context_id' => $risk->id,
                    'context_type' => Risks::class,
                    'title' => "Action required: {$risk->title}",
                    'message' => 'Please update the mitigation plan or close the risk.',
                ]);
            }
        }
    }

    protected function createPendingAssessmentAlerts(): void
    {
        $pendingAssessments = Assessments::where('status', '!=', 'Closed')
            ->whereDate('assessment_date', '<', now()->toDateString())
            ->with('auditor')
            ->get();

        if ($pendingAssessments->isEmpty()) {
            return;
        }

        $admins = User::role('Admin')->get();

        foreach ($pendingAssessments as $assessment) {
            $this->notifyUsers($admins, [
                'type' => 'assessment_overdue',
                'context_id' => $assessment->id,
                'context_type' => Assessments::class,
                'title' => "Assessment overdue: {$assessment->title}",
                'message' => 'The assessment is pending completion past the scheduled date.',
            ]);

            if ($assessment->auditor) {
                $this->notifyUsers(collect([$assessment->auditor]), [
                    'type' => 'assessment_overdue',
                    'context_id' => $assessment->id,
                    'context_type' => Assessments::class,
                    'title' => "Assessment pending: {$assessment->title}",
                    'message' => 'Please review and update the assessment status.',
                ]);
            }
        }
    }

    protected function notifyUsers($users, array $payload): void
    {
        foreach ($users as $user) {
            Notifications::updateOrCreate([
                'user_id' => $user->id,
                'type' => $payload['type'],
                'context_id' => $payload['context_id'],
            ], array_merge($payload, ['user_id' => $user->id]));
        }
    }
}
