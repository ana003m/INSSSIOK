<?php
namespace App\Actions;
use App\Models\Enrollment;
use App\Models\Course;

class ApproveEnrollmentAction
{
    public function execute(Enrollment $enrollment)
    {
        abort_if(
            $enrollment->status !== 'pending',
            400,
            'Only pending enrollments can be approved'
        );

        $course = $enrollment->course;

        abort_if(
            $course->seats < $enrollment->seats_requested,
            400,
            'Not enough available seats'
        );

        $course->decrement('seats', $enrollment->seats_requested);

        $enrollment->update([
            'status' => 'approved'
        ]);
    }
}
