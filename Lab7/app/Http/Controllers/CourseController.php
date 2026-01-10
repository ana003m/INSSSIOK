<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Requests\Course\CourseStoreRequest;
use App\Http\Requests\Course\CourseUpdateRequest;

class CourseController extends Controller
{
    /**
     * GET /courses
     */
    public function index(Request $request)
    {
        $query = Course::query();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        return $query->get([
            'title',
            'level',
            'start_date',
            'seats'
        ]);
    }

    /**
     * GET /courses/{course}
     */
    public function show(Course $course)
    {
        return $course->load('enrollments');
    }

    /**
     * POST /courses
     */
    public function store(CourseStoreRequest $request)
    {
        return Course::create($request->validated());
    }

    /**
     * PUT /courses/{course}
     */
    public function update(CourseUpdateRequest $request, Course $course)
    {
        $course->update($request->validated());
        return $course;
    }

    /**
     * DELETE /courses/{course}
     */
    public function destroy(Course $course)
    {
        abort_if(
            $course->enrollments()
                ->where('status', 'approved')
                ->exists(),
            400,
            'Cannot delete course with approved enrollments'
        );

        $course->delete();
        return response()->noContent();
    }
}
