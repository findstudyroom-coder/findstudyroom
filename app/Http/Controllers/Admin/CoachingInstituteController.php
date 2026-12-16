<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoachingInstitute;
use App\Models\CoachingInstituteEnquiry;
use App\Models\CoachingInstituteReview;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CoachingInstituteController extends Controller
{
    /**
     * List all separated Coaching Institutes.
     */
    public function index(Request $request)
    {
        CoachingInstitute::ensureReady();
        $query = CoachingInstitute::withCount(['enquiries', 'reviews']);

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('city', 'LIKE', "%{$s}%")
                  ->orWhere('state', 'LIKE', "%{$s}%")
                  ->orWhere('slug', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', (int) $request->status);
        }

        $institutes = $query->orderByDesc('is_featured')->latest()->paginate(15)->withQueryString();

        $stats = [
            'total' => CoachingInstitute::count(),
            'active' => CoachingInstitute::where('status', true)->count(),
            'enquiries' => CoachingInstituteEnquiry::count(),
            'new_enquiries' => CoachingInstituteEnquiry::where('status', 'New')->count(),
        ];

        return view('admin.coaching_institutes.index', compact('institutes', 'stats'));
    }

    /**
     * Open Create form for a new separated Coaching Institute.
     */
    public function create()
    {
        $institute = new CoachingInstitute([
            'is_verified' => true,
            'status' => true,
            'rating' => 4.8,
            'review_count' => 0,
            'rating_breakdown' => ['5' => 80, '4' => 15, '3' => 3, '2' => 1, '1' => 1],
            'exam_tags' => ['UPSC & RPSC', 'SSC CGL & CHSL'],
            'quick_metrics' => [
                ['icon' => 'school', 'label' => 'Courses Available', 'value' => '10+ Programs', 'color' => 'primary'],
                ['icon' => 'currency_rupee', 'label' => 'Fees Starting From', 'value' => '₹12,000', 'color' => 'secondary'],
                ['icon' => 'workspace_premium', 'label' => 'Experience', 'value' => '10+ Years', 'color' => 'accent'],
                ['icon' => 'groups', 'label' => 'Students Enrolled', 'value' => '2,500+', 'color' => 'primary'],
            ],
            'about_cards' => [
                ['icon' => 'psychology', 'title' => 'Teaching Methodology', 'description' => 'Concept-first classroom lectures paired with weekly OMR/CBT mock tests and 1-on-1 mentor feedback.'],
                ['icon' => 'verified_user', 'title' => 'Why Students Choose Us', 'description' => 'Small focused batch sizes, bilingual notes, and dedicated doubt counters.'],
            ],
            'facility_tags' => [
                ['icon' => 'ac_unit', 'label' => 'Air Conditioning'],
                ['icon' => 'wifi', 'label' => 'High-Speed WiFi'],
                ['icon' => 'menu_book', 'label' => 'Printed Study Material'],
                ['icon' => 'computer', 'label' => 'Online Test Series'],
            ],
            'faculty' => [
                [
                    'name' => 'Dr. Rajesh Sharma',
                    'role' => 'Senior Faculty & Academic Head',
                    'experience' => '12+ Years',
                    'qualification' => 'Ph.D., Subject Specialist',
                    'bio' => 'Mentors foundation and target batches with structured daily practice sheets and doubt clinics.',
                    'photo' => 'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?q=80&w=400&auto=format&fit=crop',
                ],
            ],
            'featured_facilities' => [
                [
                    'badge' => 'Academic Block',
                    'title' => 'Smart Air-Conditioned Classrooms',
                    'description' => 'Ergonomic seating, acoustic clarity, and high-visibility projector setup for uninterrupted lectures.',
                    'image' => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            'gallery' => [
                [
                    'title' => 'Main Lecture Hall',
                    'category' => 'Classroom',
                    'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=900&q=80',
                ],
                [
                    'title' => 'Silent Reading Library',
                    'category' => 'Reading Room',
                    'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=900&q=80',
                ],
            ],
            'result_stats' => [
                ['value' => '100+', 'label' => 'Total Selections', 'color' => 'primary'],
                ['value' => '35', 'label' => 'State PCS Ranks', 'color' => 'secondary'],
                ['value' => '65', 'label' => 'SSC & Banking Offers', 'color' => 'accent'],
            ],
        ]);

        return view('admin.coaching_institutes.form', compact('institute'));
    }

    /**
     * Store a newly created Coaching Institute.
     */
    public function store(Request $request)
    {
        $data = $this->validateAndBuildPayload($request);
        $institute = CoachingInstitute::create($data);

        if ($institute->is_featured) {
            CoachingInstitute::where('id', '!=', $institute->id)->update(['is_featured' => false]);
        }

        return redirect()->route('coaching-institutes.index')
            ->with('success', "Coaching Institute \"{$institute->name}\" created successfully.");
    }

    /**
     * Open Edit form for an existing Coaching Institute.
     */
    public function edit($id)
    {
        $institute = CoachingInstitute::findOrFail($id);
        return view('admin.coaching_institutes.form', compact('institute'));
    }

    /**
     * Update an existing Coaching Institute.
     */
    public function update(Request $request, $id)
    {
        $institute = CoachingInstitute::findOrFail($id);
        $data = $this->validateAndBuildPayload($request, $institute);
        $institute->update($data);

        if ($institute->is_featured) {
            CoachingInstitute::where('id', '!=', $institute->id)->update(['is_featured' => false]);
        }

        return redirect()->route('coaching-institutes.index')
            ->with('success', "Coaching Institute \"{$institute->name}\" updated successfully.");
    }

    /**
     * Delete a Coaching Institute.
     */
    public function destroy($id)
    {
        $institute = CoachingInstitute::findOrFail($id);
        $name = $institute->name;
        $institute->delete();

        return redirect()->route('coaching-institutes.index')
            ->with('success', "Coaching Institute \"{$name}\" deleted.");
    }

    /**
     * Toggle active/inactive status.
     */
    public function toggleStatus($id)
    {
        $institute = CoachingInstitute::findOrFail($id);
        $institute->status = !$institute->status;
        $institute->save();

        return back()->with('success', "{$institute->name} is now " . ($institute->status ? 'Active' : 'Inactive') . '.');
    }

    /**
     * View enquiries submitted to separated Coaching Institutes.
     */
    public function enquiries(Request $request)
    {
        $query = CoachingInstituteEnquiry::with('institute:id,name,slug');

        if ($request->filled('institute_id')) {
            $query->where('coaching_institute_id', $request->institute_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('student_name', 'LIKE', "%{$s}%")
                  ->orWhere('phone', 'LIKE', "%{$s}%")
                  ->orWhere('interested_course', 'LIKE', "%{$s}%");
            });
        }

        $enquiries = $query->latest()->paginate(20)->withQueryString();
        $institutes = CoachingInstitute::orderBy('name')->get(['id', 'name']);

        return view('admin.coaching_institutes.enquiries', compact('enquiries', 'institutes'));
    }

    /**
     * Update an enquiry status.
     */
    public function updateEnquiryStatus(Request $request, $id)
    {
        $enquiry = CoachingInstituteEnquiry::findOrFail($id);
        $request->validate(['status' => 'required|in:' . implode(',', CoachingInstituteEnquiry::STATUSES)]);
        $enquiry->update(['status' => $request->status]);

        return back()->with('success', 'Enquiry status updated.');
    }

    /**
     * Delete an enquiry.
     */
    public function destroyEnquiry($id)
    {
        CoachingInstituteEnquiry::findOrFail($id)->delete();
        return back()->with('success', 'Enquiry deleted.');
    }

    /**
     * Export enquiries CSV cleanly.
     */
    public function exportEnquiriesCsv(Request $request)
    {
        $enquiries = CoachingInstituteEnquiry::with('institute:id,name')
            ->when($request->filled('institute_id'), fn ($q) => $q->where('coaching_institute_id', $request->institute_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest()->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="coaching-institute-enquiries-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function () use ($enquiries) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Institute', 'Student Name', 'Phone', 'Interested Course', 'Mode', 'Status', 'Source', 'Message', 'Custom Answers', 'Date']);
            foreach ($enquiries as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->institute->name ?? '-',
                    $row->student_name,
                    $row->phone,
                    $row->interested_course,
                    $row->learning_mode,
                    $row->status,
                    $row->source,
                    $row->message,
                    $row->custom_answers ? json_encode($row->custom_answers, JSON_UNESCAPED_UNICODE) : '',
                    $row->created_at?->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Manage student reviews with filters and full CRUD actions.
     */
    public function reviews(Request $request)
    {
        $filtered = CoachingInstituteReview::query()
            ->when($request->filled('institute_id'), fn ($q) => $q->where('coaching_institute_id', $request->institute_id))
            ->when($request->filled('status') && in_array($request->status, ['0', '1'], true), fn ($q) => $q->where('status', (bool) (int) $request->status))
            ->when($request->filled('verified') && in_array($request->verified, ['0', '1'], true), fn ($q) => $q->where('is_verified', (bool) (int) $request->verified))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = trim((string) $request->search);
                $q->where(function ($sub) use ($s) {
                    $sub->where('student_name', 'LIKE', "%{$s}%")
                        ->orWhere('batch_label', 'LIKE', "%{$s}%")
                        ->orWhere('comment', 'LIKE', "%{$s}%");
                });
            });

        $stats = [
            'total' => (clone $filtered)->count(),
            'visible' => (clone $filtered)->where('status', true)->count(),
            'verified' => (clone $filtered)->where('is_verified', true)->count(),
            'avg_rating' => round((float) ((clone $filtered)->avg('rating') ?? 0), 1),
        ];

        $reviews = $filtered->with('institute:id,name,slug')
            ->latest()
            ->paginate(20)
            ->withQueryString();
        $institutes = CoachingInstitute::orderBy('name')->get(['id', 'name']);

        return view('admin.coaching_institutes.reviews', compact('reviews', 'institutes', 'stats'));
    }

    /**
     * Create a new student review from admin panel.
     */
    public function storeReview(Request $request)
    {
        $data = $this->validateReviewPayload($request);
        $review = CoachingInstituteReview::create($data);

        if ($review->status) {
            $this->adjustInstituteReviewCount((int) $review->coaching_institute_id, 1);
        }

        return back()->with('success', "Review by \"{$review->student_name}\" added successfully.");
    }

    /**
     * Update an existing student review.
     */
    public function updateReview(Request $request, $id)
    {
        $review = CoachingInstituteReview::findOrFail($id);
        $oldInstituteId = (int) $review->coaching_institute_id;
        $wasVisible = (bool) $review->status;

        $data = $this->validateReviewPayload($request);
        $review->update($data);

        $newInstituteId = (int) $review->coaching_institute_id;
        $isVisible = (bool) $review->status;

        if ($oldInstituteId === $newInstituteId) {
            if ($wasVisible !== $isVisible) {
                $this->adjustInstituteReviewCount($newInstituteId, $isVisible ? 1 : -1);
            }
        } else {
            if ($wasVisible) {
                $this->adjustInstituteReviewCount($oldInstituteId, -1);
            }
            if ($isVisible) {
                $this->adjustInstituteReviewCount($newInstituteId, 1);
            }
        }

        return back()->with('success', "Review by \"{$review->student_name}\" updated successfully.");
    }

    /**
     * Toggle public visibility of a student review.
     */
    public function toggleReviewStatus($id)
    {
        $review = CoachingInstituteReview::findOrFail($id);
        $review->status = !$review->status;
        $review->save();

        $this->adjustInstituteReviewCount((int) $review->coaching_institute_id, $review->status ? 1 : -1);

        return back()->with('success', 'Review visibility updated.');
    }

    /**
     * Toggle verified-student badge on a review.
     */
    public function toggleReviewVerified($id)
    {
        $review = CoachingInstituteReview::findOrFail($id);
        $review->is_verified = !$review->is_verified;
        $review->save();

        return back()->with('success', 'Review verification status updated.');
    }

    /**
     * Delete a student review.
     */
    public function destroyReview($id)
    {
        $review = CoachingInstituteReview::findOrFail($id);
        if ($review->status) {
            $this->adjustInstituteReviewCount((int) $review->coaching_institute_id, -1);
        }
        $review->delete();

        return back()->with('success', 'Review deleted.');
    }

    /**
     * Validate and normalize student review inputs shared by create & update actions.
     */
    protected function validateReviewPayload(Request $request): array
    {
        $validated = $request->validate([
            'coaching_institute_id' => 'required|exists:coaching_institutes,id',
            'student_name' => 'required|string|max:120',
            'batch_label' => 'nullable|string|max:120',
            'review_date_label' => 'nullable|string|max:60',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string|max:2000',
        ]);

        return [
            'coaching_institute_id' => (int) $validated['coaching_institute_id'],
            'student_name' => trim($validated['student_name']),
            'batch_label' => trim((string) ($validated['batch_label'] ?? '')) ?: 'Student Review',
            'review_date_label' => trim((string) ($validated['review_date_label'] ?? '')) ?: now()->format('d M Y'),
            'rating' => round((float) $validated['rating'], 1),
            'comment' => trim($validated['comment']),
            'is_verified' => $request->boolean('is_verified'),
            'status' => $request->boolean('status'),
        ];
    }

    /**
     * Adjust cached review_count safely without dropping below zero.
     */
    protected function adjustInstituteReviewCount(int $instituteId, int $delta): void
    {
        $institute = CoachingInstitute::find($instituteId);
        if (!$institute || $delta === 0) {
            return;
        }
        if ($delta > 0) {
            $institute->increment('review_count', $delta);
        } elseif ((int) $institute->review_count > 0) {
            $institute->decrement('review_count', min((int) $institute->review_count, abs($delta)));
        }
    }

    /**
     * Validate and normalize institute fields + dynamic JSON sections + uploaded media.
     */
    protected function validateAndBuildPayload(Request $request, ?CoachingInstitute $existing = null): array
    {
        $id = $existing?->id;

        $validated = $request->validate(array_merge([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:coaching_institutes,slug' . ($id ? ',' . $id : ''),
            'rating' => 'nullable|numeric|min:0|max:5',
            'review_count' => 'nullable|integer|min:0',
            'city' => 'nullable|string|max:120',
            'state' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'landmark' => 'nullable|string|max:255',
            'pincode' => 'nullable|string|max:20',
            'map_area_label' => 'nullable|string|max:255',
            'google_map_url' => 'nullable|string',
            'established_year' => 'nullable|string|max:20',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'website' => 'nullable|string|max:255',
            'opening_hours' => 'nullable|string|max:255',
            'cover_image' => 'nullable|string|max:500',
            'cover_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'logo' => 'nullable|string|max:500',
            'logo_file' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:3072',
            'enquiry_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'tagline' => 'nullable|string',
            'about_heading' => 'nullable|string|max:255',
            'about_intro' => 'nullable|string',
            'about_specialization' => 'nullable|string',
            'results_subtitle' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ], CoachingInstitute::dateRangeValidationRules($request)));

        $validated = CoachingInstitute::normalizeDateRangeInput($request, $validated);

        // Unique slug generation
        $baseSlug = $request->filled('slug') ? Str::slug($request->slug) : Str::slug($request->name);
        $slug = $baseSlug ?: 'institute';
        $counter = 1;
        while (CoachingInstitute::where('slug', $slug)->when($id, fn ($q) => $q->where('id', '!=', $id))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }
        $validated['slug'] = $slug;
        $validated['is_verified'] = $request->has('is_verified');
        $validated['is_featured'] = $request->has('is_featured');
        $validated['status'] = $request->has('status');
        $validated['rating'] = $request->filled('rating') ? round((float) $request->rating, 1) : ($existing->rating ?? 4.8);
        $validated['review_count'] = $request->filled('review_count') ? (int) $request->review_count : ($existing->review_count ?? 0);

        if ($cover = $this->uploadImage($request->file('cover_file'), 'covers')) {
            $validated['cover_image'] = $cover;
        }
        if ($logo = $this->uploadImage($request->file('logo_file'), 'logos')) {
            $validated['logo'] = $logo;
        }
        unset($validated['cover_file'], $validated['logo_file']);

        // Exam tags (comma-separated)
        $tags = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('exam_tags_text')))));
        $validated['exam_tags'] = $tags;

        // Rating breakdown
        $validated['rating_breakdown'] = [
            '5' => (int) ($request->input('breakdown.5', 78)),
            '4' => (int) ($request->input('breakdown.4', 16)),
            '3' => (int) ($request->input('breakdown.3', 4)),
            '2' => (int) ($request->input('breakdown.2', 1)),
            '1' => (int) ($request->input('breakdown.1', 1)),
        ];

        $validated['quick_metrics'] = $this->filterRows($request->input('quick_metrics', []), ['label', 'value']);
        $validated['about_cards'] = $this->filterRows($request->input('about_cards', []), ['title', 'description']);
        $validated['courses'] = $this->filterRows($request->input('courses', []), ['title'], function ($row) {
            $catLabel = trim((string) ($row['category_label'] ?? 'General'));
            $row['category'] = Str::slug(($row['category'] ?? '') ?: $catLabel) ?: 'general';
            $row['category_label'] = $catLabel;
            return $row;
        });

        // Faculty (supports optional photo upload per index)
        $facultyFiles = $request->file('faculty_files', []);
        $validated['faculty'] = $this->filterRows($request->input('faculty', []), ['name'], function ($row, $idx) use ($facultyFiles) {
            if (!empty($facultyFiles[$idx])) {
                if ($uploaded = $this->uploadImage($facultyFiles[$idx], 'faculty')) {
                    $row['photo'] = $uploaded;
                }
            }
            return $row;
        });

        // Featured facilities (supports optional image upload per index)
        $facilityFiles = $request->file('facility_files', []);
        $validated['featured_facilities'] = $this->filterRows($request->input('featured_facilities', []), ['title'], function ($row, $idx) use ($facilityFiles) {
            if (!empty($facilityFiles[$idx])) {
                if ($uploaded = $this->uploadImage($facilityFiles[$idx], 'facilities')) {
                    $row['image'] = $uploaded;
                }
            }
            return $row;
        });

        $validated['facility_tags'] = $this->filterRows($request->input('facility_tags', []), ['label']);

        // Gallery (supports optional image upload per index)
        $galleryFiles = $request->file('gallery_files', []);
        $validated['gallery'] = $this->filterRows($request->input('gallery', []), ['title', 'image'], function ($row, $idx) use ($galleryFiles) {
            $row['is_video'] = !empty($row['is_video']);
            if (!empty($galleryFiles[$idx])) {
                if ($uploaded = $this->uploadImage($galleryFiles[$idx], 'gallery')) {
                    $row['image'] = $uploaded;
                }
            }
            return $row;
        });

        $validated['result_stats'] = $this->filterRows($request->input('result_stats', []), ['value', 'label']);

        // Toppers (supports optional photo upload per index)
        $topperFiles = $request->file('topper_files', []);
        $validated['toppers'] = $this->filterRows($request->input('toppers', []), ['name'], function ($row, $idx) use ($topperFiles) {
            if (!empty($topperFiles[$idx])) {
                if ($uploaded = $this->uploadImage($topperFiles[$idx], 'toppers')) {
                    $row['photo'] = $uploaded;
                }
            }
            return $row;
        });

        // Dynamic Enquiry / Counselling Form Settings & Image
        $enqInput = $request->input('enquiry_settings', []);
        $enqImg = trim((string) ($enqInput['image'] ?? ($existing->enquiry_settings['image'] ?? '')));
        if ($uploadedEnqImg = $this->uploadImage($request->file('enquiry_image_file'), 'enquiry')) {
            $enqImg = $uploadedEnqImg;
        }
        unset($validated['enquiry_image_file']);

        $modesRaw = array_values(array_filter(array_map('trim', explode(',', (string) ($enqInput['learning_modes_text'] ?? 'Offline, Online, Hybrid')))));
        $customFields = $this->filterRows($enqInput['custom_fields'] ?? [], ['label'], function ($row) {
            $row['name'] = Str::slug($row['label'] ?? '', '_') ?: ('field_' . uniqid());
            $row['type'] = in_array($row['type'] ?? 'text', ['text', 'email', 'number', 'select'], true) ? $row['type'] : 'text';
            $row['required'] = !empty($row['required']);
            return $row;
        });

        $validated['enquiry_settings'] = [
            'badge_text' => trim((string) ($enqInput['badge_text'] ?? '')) ?: 'Free Academic Counselling',
            'heading' => trim((string) ($enqInput['heading'] ?? '')) ?: 'Get Free Counselling / Enquire Now',
            'subtitle' => trim((string) ($enqInput['subtitle'] ?? '')) ?: 'Get course details and batch information directly from the institute.',
            'button_text' => trim((string) ($enqInput['button_text'] ?? '')) ?: 'Submit Enquiry',
            'success_message' => trim((string) ($enqInput['success_message'] ?? '')),
            'image' => $enqImg ?: null,
            'learning_modes' => !empty($modesRaw) ? $modesRaw : ['Offline', 'Online', 'Hybrid'],
            'show_message' => !empty($enqInput['show_message']),
            'custom_fields' => $customFields,
        ];

        $sectionInput = $request->input('section_meta', []);
        $sectionMeta = [];
        foreach (['courses', 'faculty', 'facilities', 'gallery', 'results', 'reviews', 'location'] as $secKey) {
            $heading = trim((string) ($sectionInput[$secKey]['heading'] ?? ''));
            $subtitle = trim((string) ($sectionInput[$secKey]['subtitle'] ?? ''));
            if ($heading !== '' || $subtitle !== '') {
                $sectionMeta[$secKey] = [
                    'heading' => $heading,
                    'subtitle' => $subtitle,
                ];
            }
        }
        $validated['section_meta'] = $sectionMeta ?: null;

        return $validated;
    }

    /**
     * Filter repeatable form rows so empty rows are dropped and optional transformations apply cleanly.
     */
    protected function filterRows($rows, array $nonEmptyKeys, ?callable $transform = null): array
    {
        if (!is_array($rows)) {
            return [];
        }

        $out = [];
        foreach ($rows as $idx => $row) {
            if (!is_array($row)) {
                continue;
            }
            if ($transform) {
                $row = $transform($row, $idx);
            }
            $hasValue = false;
            foreach ($nonEmptyKeys as $k) {
                if (trim((string) ($row[$k] ?? '')) !== '') {
                    $hasValue = true;
                    break;
                }
            }
            if ($hasValue) {
                $out[] = $row;
            }
        }

        return array_values($out);
    }

    protected function uploadImage($file, string $folder): ?string
    {
        if (!$file || !$file->isValid()) {
            return null;
        }
        $filename = time() . '_' . uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $dest = public_path('uploads/coaching-institutes/' . $folder);
        if (!file_exists($dest)) {
            mkdir($dest, 0777, true);
        }
        $file->move($dest, $filename);

        return 'uploads/coaching-institutes/' . $folder . '/' . $filename;
    }
}
