<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InternshipProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InternshipProgramController extends Controller
{
    public function index()
    {
        $programs = InternshipProgram::withTrashed(false)->ordered()->paginate(15);
        return view('admin.internship-program.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.internship-program.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateRequest($request);

        $validated['slug'] = $validated['slug']
            ? Str::slug($validated['slug'])
            : $this->uniqueSlug($validated['title']);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $this->uploadBanner($request);
        }

        $validated = $this->parseArrayFields($validated);
        $validated['status'] = $request->has('status');

        InternshipProgram::create($validated);

        return redirect()->route('admin.internship-program.index')
            ->with('success', 'Internship Program created successfully!');
    }

    public function edit($id)
    {
        $program = InternshipProgram::findOrFail($id);
        return view('admin.internship-program.edit', compact('program'));
    }

    public function update(Request $request, $id)
    {
        $program  = InternshipProgram::findOrFail($id);
        $validated = $this->validateRequest($request, $id);

        $validated['slug'] = $validated['slug']
            ? Str::slug($validated['slug'])
            : $this->uniqueSlug($validated['title'], $id);

        if ($request->hasFile('banner_image')) {
            // Delete old banner
            if ($program->banner_image) {
                $old = public_path('assets/images/internship/' . $program->banner_image);
                if (file_exists($old)) unlink($old);
            }
            $validated['banner_image'] = $this->uploadBanner($request);
        }

        $validated = $this->parseArrayFields($validated);
        $validated['status'] = $request->has('status');

        $program->update($validated);

        return redirect()->route('admin.internship-program.index')
            ->with('success', 'Internship Program updated successfully!');
    }

    public function destroy($id)
    {
        $program = InternshipProgram::findOrFail($id);

        if ($program->banner_image) {
            $path = public_path('assets/images/internship/' . $program->banner_image);
            if (file_exists($path)) unlink($path);
        }

        $program->delete();

        return redirect()->route('admin.internship-program.index')
            ->with('success', 'Internship Program deleted successfully!');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    private function validateRequest(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title'             => 'required|string|max:255',
            'slug'              => 'nullable|string|max:255',
            'subtitle'          => 'nullable|string|max:255',
            'description'       => 'nullable|string',
            'banner_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:4096',
            'features'          => 'nullable|string',
            'benefits'          => 'nullable|string',
            'faqs'              => 'nullable|string',
            'internship_types'  => 'nullable|string',
            'interns_trained'   => 'nullable|string|max:50',
            'placement_rate'    => 'nullable|string|max:50',
            'partner_companies' => 'nullable|string|max:50',
            'avg_rating'        => 'nullable|string|max:50',
            'fee'               => 'nullable|numeric|min:0',
            'fee_label'         => 'nullable|string|max:100',
            'meta_title'        => 'nullable|string|max:255',
            'meta_keywords'     => 'nullable|string|max:255',
            'meta_description'  => 'nullable|string|max:500',
            'status'            => 'nullable|boolean',
            'sort_order'        => 'nullable|integer|min:0',
        ]);
    }

    private function uploadBanner(Request $request): string
    {
        $dir  = public_path('assets/images/internship');
        if (!file_exists($dir)) mkdir($dir, 0755, true);

        $ext  = $request->file('banner_image')->getClientOriginalExtension();
        $name = time() . '_internship-banner.' . $ext;
        $request->file('banner_image')->move($dir, $name);
        return $name;
    }

    private function parseArrayFields(array $validated): array
    {
        // features: one per line
        foreach (['features', 'benefits', 'internship_types'] as $field) {
            if (!empty($validated[$field])) {
                $validated[$field] = array_values(
                    array_filter(array_map('trim', explode("\n", $validated[$field])))
                );
            } else {
                $validated[$field] = [];
            }
        }

        // faqs: "Question | Answer" one per line
        if (!empty($validated['faqs'])) {
            $rows = array_filter(array_map('trim', explode("\n", $validated['faqs'])));
            $faqs = [];
            foreach ($rows as $row) {
                $parts = array_map('trim', explode('|', $row, 2));
                if (count($parts) === 2 && $parts[0] && $parts[1]) {
                    $faqs[] = ['question' => $parts[0], 'answer' => $parts[1]];
                }
            }
            $validated['faqs'] = $faqs;
        } else {
            $validated['faqs'] = [];
        }

        return $validated;
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base    = Str::slug($title);
        $slug    = $base;
        $counter = 2;

        while (InternshipProgram::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $counter++;
        }
        return $slug;
    }
}
