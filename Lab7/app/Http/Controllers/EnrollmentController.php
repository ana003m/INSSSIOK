<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enrollment;
use App\Http\Requests\Enrollment\EnrollmentStoreRequest;
use App\Http\Requests\Enrollment\EnrollmentUpdateRequest;
use App\Actions\ApproveEnrollmentAction;
class EnrollmentController extends Controller
{

    public function index(){
        return Enrollment::all();
    }
    /**
     * POST /enrollments
     */
    public function store(EnrollmentStoreRequest $request)
    {
        $data = $request->validated();
        $data['status'] = 'pending';

        return Enrollment::create($data);

    }

    /**
     * PUT /enrollments/{enrollment}/approve
     */
    public function approve(Enrollment $enrollment, ApproveEnrollmentAction $action) {
        $action->execute($enrollment);
        return $enrollment;
    }

    /**
     * PUT /enrollments/{enrollment}/drop
     */
    public function drop(Enrollment $enrollment)
    {
        abort_if(
            $enrollment->status !== 'approved',
            400,
            'Only approved enrollments can be dropped'
        );

        $enrollment->update([
            'status' => 'dropped'
        ]);

        return $enrollment;
    }


    public function update(EnrollmentUpdateRequest $request, Enrollment $enrollment) {
        $enrollment->update($request->validated());
        return $enrollment;
    }
}
