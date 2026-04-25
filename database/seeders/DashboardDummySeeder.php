<?php

namespace Database\Seeders;

use App\Models\PrivateNote;
use App\Models\User;
use App\Models\Announcement;
use Illuminate\Database\Seeder;

class DashboardDummySeeder extends Seeder
{
    /**
     * Seed dashboard-friendly notices and private notes for demo environments.
     */
    public function run(): void
    {
        $admin = User::query()->orderBy('id')->first();

        if (! $admin) {
            return;
        }

        $announcements = [
            [
                'title' => 'Monthly Payroll Processing Window',
                'body' => 'Payroll processing for this month is open through the 28th. Department approvals should be completed by the 25th.',
                'announcement_type' => 'announcement',
                'priority' => 'high',
            ],
            [
                'title' => 'Recruitment Drive for Engineering Team',
                'body' => 'Screening and interview slots for software and QA roles are now available in the recruitment module.',
                'announcement_type' => 'notice',
                'priority' => 'normal',
            ],
            [
                'title' => 'Annual Policy Handbook Updated',
                'body' => 'Please review the revised leave and attendance policy documents under HRMS Documents and Policies.',
                'announcement_type' => 'notice',
                'priority' => 'normal',
            ],
            [
                'title' => 'Quarterly Performance Review Cycle',
                'body' => 'Managers should complete pending performance reviews for all direct reports before quarter close.',
                'announcement_type' => 'announcement',
                'priority' => 'high',
            ],
        ];

        foreach ($announcements as $item) {
            Announcement::query()->firstOrCreate(
                ['title' => $item['title']],
                [
                    'body' => $item['body'],
                    'announcement_type' => $item['announcement_type'],
                    'priority' => $item['priority'],
                    'audience_type' => 'all',
                    'audience_employee_ids' => null,
                    'is_active' => true,
                    'approval_status' => 'approved',
                    'created_by' => $admin->id,
                    'approved_by' => $admin->id,
                    'approved_at' => now()->subDays(2),
                    'published_by' => $admin->id,
                    'publish_at' => now()->subDay(),
                    'expires_at' => now()->addMonths(2),
                ]
            );
        }

        $notes = [
            'Follow up with department heads on pending leave approvals.',
            'Review expense claims above policy threshold before Friday.',
            'Validate attendance anomalies before payroll lock date.',
            'Complete onboarding checklist audit for new hires this week.',
        ];

        foreach ($notes as $index => $text) {
            PrivateNote::query()->firstOrCreate(
                [
                    'user_id' => $admin->id,
                    'title' => 'Dashboard Task '.($index + 1),
                ],
                [
                    'note_body' => $text,
                    'is_pinned' => $index === 0,
                    'is_completed' => false,
                ]
            );
        }
    }
}
