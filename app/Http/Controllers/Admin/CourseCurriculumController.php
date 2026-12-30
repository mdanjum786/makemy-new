<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCurriculum;
use Illuminate\Http\Request;

class CourseCurriculumController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $courseId = $request->get('course_id');
        
        if ($courseId) {
            $course = Course::findOrFail($courseId);
            $curriculums = CourseCurriculum::where('course_id', $courseId)
                ->ordered()
                ->paginate(10);
        } else {
            $course = null;
            $curriculums = CourseCurriculum::with('course')
                ->ordered()
                ->paginate(10);
        }
        
        return view('admin.course-curriculum.index', compact('curriculums', 'course'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $courseId = $request->get('course_id');
        $courses = Course::ofType(Course::COURSE)->where('status', 1)->get();
        
        return view('admin.course-curriculum.create', compact('courses', 'courseId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle additional data as JSON
        $additionalData = [];
        if ($request->has('additional_fields')) {
            foreach ($request->additional_fields as $key => $value) {
                if (!empty($value)) {
                    $additionalData[$key] = $value;
                }
            }
        }
        $data['additional_data'] = !empty($additionalData) ? $additionalData : null;
        
        // Set default sort order if not provided
        if (empty($data['sort_order'])) {
            $maxOrder = CourseCurriculum::where('course_id', $data['course_id'])->max('sort_order');
            $data['sort_order'] = ($maxOrder ?? 0) + 1;
        }

        CourseCurriculum::create($data);

        return redirect()->route('admin.course-curriculum.index', ['course_id' => $data['course_id']])
            ->with('success', 'Course curriculum created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CourseCurriculum $courseCurriculum)
    {
        $courseCurriculum->load('course');
        return view('admin.course-curriculum.show', compact('courseCurriculum'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CourseCurriculum $courseCurriculum)
    {
        $courses = Course::ofType(Course::COURSE)->where('status', 1)->get();
        return view('admin.course-curriculum.edit', compact('courseCurriculum', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CourseCurriculum $courseCurriculum)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean'
        ]);

        $data = $request->all();
        
        // Handle additional data as JSON
        $additionalData = [];
        if ($request->has('additional_fields')) {
            foreach ($request->additional_fields as $key => $value) {
                if (!empty($value)) {
                    $additionalData[$key] = $value;
                }
            }
        }
        $data['additional_data'] = !empty($additionalData) ? $additionalData : null;

        $courseCurriculum->update($data);

        return redirect()->route('admin.course-curriculum.index', ['course_id' => $data['course_id']])
            ->with('success', 'Course curriculum updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CourseCurriculum $courseCurriculum)
    {
        $courseId = $courseCurriculum->course_id;
        $courseCurriculum->delete();

        return redirect()->route('admin.course-curriculum.index', ['course_id' => $courseId])
            ->with('success', 'Course curriculum deleted successfully.');
    }
    
    /**
     * Update the status of the specified resource.
     */
    public function update_status(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:course_curriculums,id'
        ]);

        $curriculum = CourseCurriculum::findOrFail($request->id);
        $curriculum->is_active = !$curriculum->is_active;
        $curriculum->save();

        return response()->json([
            'status' => $curriculum->is_active,
            'msg' => 'Curriculum status updated successfully.'
        ]);
    }
}
