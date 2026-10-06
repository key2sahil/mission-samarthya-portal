<?php

namespace App\Services;

use App\Models\Batch;
use App\Models\Center;
use App\Models\Course;
use App\Models\Participant;
use App\Models\Attendance;
use Illuminate\Support\Facades\Cache;

class PublicStatisticsService
{
    /**
     * Cache TTL in seconds (5 minutes).
     */
    protected int $cacheTtl = 300;

    /**
     * Get aggregated live portal statistics following portal business rules.
     * Portal is the single source of truth for live operational data.
     *
     * @return array
     */
    public function getLiveStats(): array
    {
        return Cache::remember('public_portal_live_stats', $this->cacheTtl, function () {
            // Live queries adhering to portal soft-delete & status rules
            $activeCenters = Center::where('is_deleted', 0)
                ->where('status', 'active')
                ->count();

            $totalParticipants = Participant::whereIn('registration_status', ['Submitted', 'Approved'])
                ->count();

            // If no participants are in Submitted/Approved yet, also check total participants
            if ($totalParticipants === 0) {
                $totalParticipants = Participant::count();
            }

            $activeCourses = Course::where('is_deleted', 0)
                ->where('status', 'active')
                ->count();

            $activeBatches = Batch::where('is_deleted', 0)
                ->where('status', 'active')
                ->count();

            $classesCount = Attendance::count();

            return [
                'registered_centers'   => $activeCenters,
                'registered_students'  => $totalParticipants,
                'active_courses'       => $activeCourses,
                'active_batches'       => $activeBatches,
                'classes_conducted'    => $classesCount,
                'last_updated'         => now()->toIso8601String(),
            ];
        });
    }

    /**
     * Documented milestones verified from official District Administration reports.
     * Clearly labeled as progress report milestones.
     *
     * @return array
     */
    public function getDocumentedMilestones(): array
    {
        return [
            'swastha_bachpan' => [
                'children_screened'   => '4,917',
                'target_rescreening'  => '7,164',
                'deworming_status'    => '100% Completed',
                'b12_course'          => '6-Week Completed',
                'ifa_supplementation' => 'Daily Ongoing',
                'coverage_blocks'     => 'Kishanganj & Shahbad',
            ],
            'samarth_yuva' => [
                'pilot_centers'       => '12',
                'blocks_covered'      => '8 Blocks',
                'daily_participants'  => '275+',
                'target_coaching'     => '2,000 Students',
                'target_counselling'  => '2,000 Students',
                'target_youth'        => '1,000 Youth',
            ],
            'saksham_sakhi' => [
                'vdvk_verified'       => '33 VDVKs',
                'processing_units'    => '18 Units',
                'retail_outlet'       => 'Gram Shri Mart (Active)',
                'institutional_sales' => 'Mid-Day Meal Supply',
                'target_turnover'     => '₹10 Lakh → ₹1 Crore',
            ],
        ];
    }
}
