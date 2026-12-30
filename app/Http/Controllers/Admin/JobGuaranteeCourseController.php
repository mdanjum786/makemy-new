<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobGuaranteeCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class JobGuaranteeCourseController extends Controller
{
	/**
	 * Display a listing of the resource.
	 */
	public function index()
	{
		$courses = JobGuaranteeCourse::ordered()->paginate(15);
		return view('admin.job-guarantee-course.index', compact('courses'));
	}

	/**
	 * Show the form for creating a new resource.
	 */
	public function create()
	{
		return view('admin.job-guarantee-course.create');
	}

	/**
	 * Store a newly created resource in storage.
	 */
	public function store(Request $request)
	{
		$request->merge([
			'slug' => $request->filled('slug') ? Str::slug($request->slug) : null,
		]);

		$validated = $request->validate([
			'name' => ['required', 'string', 'max:255', $this->uniqueInType('name')],
			'slug' => ['nullable', 'string', 'max:255', $this->uniqueInType('slug')],
			'description' => 'nullable|string',
			'features' => 'nullable|string',
			'duration_days' => 'nullable|string',
			'salary_range_min' => 'nullable|numeric|min:0',
			'salary_range_max' => 'nullable|numeric|min:0',
			'fees' => 'nullable|numeric|min:0',
			'online_fees' => 'nullable|numeric|min:0',
			'offline_fees' => 'nullable|numeric|min:0',
			'is_refundable' => 'nullable|boolean',
			'refund_condition' => 'nullable|string',
			'target_audience' => 'nullable|string',
			'placement_guarantee' => 'nullable|boolean',
			'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'status' => 'nullable|boolean',
			'sort_order' => 'nullable|integer',
			'meta_title' => 'nullable|string|max:255',
			'meta_keywords' => 'nullable|string|max:255',
			'meta_description' => 'nullable|string|max:500',
			'student_placements' => 'nullable|string',
			'company_logos' => 'nullable|string',
			'placement_highlights' => 'nullable|string',
		]);

		$validated['slug'] = $validated['slug'] ?: $this->generateUniqueSlug($validated['name']);

		// Handle feature image upload
		if ($request->hasFile('feature_image')) {
			$imageName = time() . '_' . Str::slug($validated['name']) . '.' . $request->file('feature_image')->getClientOriginalExtension();
			$request->file('feature_image')->move(public_path('assets/images/job-guarantee-courses'), $imageName);
			$validated['feature_image'] = $imageName;
		}

		// Convert newline-separated strings to arrays
		foreach (['features', 'student_placements', 'company_logos', 'placement_highlights'] as $field) {
			$validated[$field] = !empty($validated[$field])
				? array_values(array_filter(array_map('trim', explode("\n", $validated[$field]))))
				: [];
		}

		// Set default values for checkboxes
		$validated['is_refundable'] = $request->has('is_refundable');
		$validated['placement_guarantee'] = $request->has('placement_guarantee');
		$validated['status'] = $request->has('status');

		JobGuaranteeCourse::create($validated);

		if ($request->ajax()) {
			return response()->json([
				'status' => true,
				'msg' => 'Job Guarantee Course created successfully!',
				'redirect' => route('admin.job-guarantee-course.index'),
			]);
		}

		return redirect()->route('admin.job-guarantee-course.index')->with('success', 'Job Guarantee Course created successfully!');
	}

	/**
	 * Display the specified resource.
	 */
	public function show($id)
	{
		$jobGuaranteeCourse = JobGuaranteeCourse::findOrFail($id);
		return view('admin.job-guarantee-course.show', compact('jobGuaranteeCourse'));
	}

	/**
	 * Show the form for editing the specified resource.
	 */
	public function edit($id)
	{
		$jobGuaranteeCourse = JobGuaranteeCourse::findOrFail($id);
		return view('admin.job-guarantee-course.edit', compact('jobGuaranteeCourse'));
	}

	/**
	 * Update the specified resource in storage.
	 */
	public function update(Request $request, $id)
	{
		$jobGuaranteeCourse = JobGuaranteeCourse::findOrFail($id);

		$request->merge([
			'slug' => $request->filled('slug') ? Str::slug($request->slug) : null,
		]);

		$validated = $request->validate([
			'name' => 'required',
			'slug' => [
				'nullable',
				'string',
				'max:255',
				$this->uniqueInType('slug')->ignore($jobGuaranteeCourse->id),
			],
			'description' => 'nullable|string',
			'features' => 'nullable|string',
			'duration_days' => 'nullable|string',
			'salary_range_min' => 'nullable|numeric|min:0',
			'salary_range_max' => 'nullable|numeric|min:0',
			'fees' => 'nullable|numeric|min:0',
			'online_fees' => 'nullable|numeric|min:0',
			'offline_fees' => 'nullable|numeric|min:0',
			'is_refundable' => 'nullable|boolean',
			'refund_condition' => 'nullable|string',
			'target_audience' => 'nullable|string',
			'placement_guarantee' => 'nullable|boolean',
			'feature_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
			'status' => 'nullable|boolean',
			'sort_order' => 'nullable|integer',
			'meta_title' => 'nullable|string|max:255',
			'meta_keywords' => 'nullable|string|max:255',
			'meta_description' => 'nullable|string|max:500',
			'student_placements' => 'nullable|string',
			'company_logos' => 'nullable|string',
			'placement_highlights' => 'nullable|string',
		]);

		$validated['slug'] = $validated['slug'] ?: $this->generateUniqueSlug($validated['name'], $jobGuaranteeCourse->id);

		// Handle feature image upload
		if ($request->hasFile('feature_image')) {
			// Delete old image if exists
			if ($jobGuaranteeCourse->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image))) {
				unlink(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image));
			}

			$imageName = time() . '_' . Str::slug($validated['name']) . '.' . $request->file('feature_image')->getClientOriginalExtension();
			$request->file('feature_image')->move(public_path('assets/images/job-guarantee-courses'), $imageName);
			$validated['feature_image'] = $imageName;
		}

		// Convert newline-separated strings to arrays
		foreach (['features', 'student_placements', 'company_logos', 'placement_highlights'] as $field) {
			$validated[$field] = !empty($validated[$field])
				? array_values(array_filter(array_map('trim', explode("\n", $validated[$field]))))
				: [];
		}

		// Set default values for checkboxes
		$validated['is_refundable'] = $request->has('is_refundable');
		$validated['placement_guarantee'] = $request->has('placement_guarantee');
		$validated['status'] = $request->has('status');

		$jobGuaranteeCourse->update($validated);

		if ($request->ajax()) {
			return response()->json([
				'status' => true,
				'msg' => 'Job Guarantee Course updated successfully!',
				'redirect' => route('admin.job-guarantee-course.index'),
			]);
		}

		return redirect()->route('admin.job-guarantee-course.index')->with('success', 'Job Guarantee Course updated successfully!');
	}

	/**
	 * Remove the specified resource from storage.
	 */
	public function destroy($id)
	{
		$jobGuaranteeCourse = JobGuaranteeCourse::findOrFail($id);

		// Delete image if exists
		if ($jobGuaranteeCourse->feature_image && file_exists(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image))) {
			unlink(public_path('assets/images/job-guarantee-courses/' . $jobGuaranteeCourse->feature_image));
		}

		$jobGuaranteeCourse->delete();

		return redirect()->route('admin.job-guarantee-course.index')->with('success', 'Job Guarantee Course deleted successfully!');
	}

	/**
	 * Restore a soft-deleted resource.
	 */
	public function restore($id)
	{
		$course = JobGuaranteeCourse::withTrashed()->find($id);
		if ($course) {
			$course->restore();
			return redirect()->route('admin.job-guarantee-course.index')->with('success', 'Job Guarantee Course restored successfully!');
		}
		return redirect()->route('admin.job-guarantee-course.index')->with('error', 'Course not found!');
	}

	/**
	 * Get all active courses (for frontend)
	 */
	public function getActiveCourses()
	{
		return JobGuaranteeCourse::active()->ordered()->get();
	}

	private function uniqueInType(string $column)
	{
		return Rule::unique('courses', $column)->where('type', JobGuaranteeCourse::TYPE);
	}

	private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
	{
		$baseSlug = Str::slug($name);
		$slug = $baseSlug;
		$counter = 2;

		while (JobGuaranteeCourse::withTrashed()
			->where('slug', $slug)
			->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
			->exists()) {
			$slug = $baseSlug . '-' . $counter;
			$counter++;
		}

		return $slug;
	}
}
