<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\CoachingInstitute;
use App\Models\CoachingInstituteEnquiry;
use App\Models\CoachingInstituteReview;
use App\Services\SeoService;
use Illuminate\Http\Request;

class CoachingInstituteController extends Controller
{
    /**
     * Public directory listing of separated Coaching Institutes.
     */
    public function index(Request $request)
    {
        CoachingInstitute::ensureReady();
        $query = CoachingInstitute::active()->withinDateRange();

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'LIKE', "%{$s}%")
                  ->orWhere('city', 'LIKE', "%{$s}%")
                  ->orWhere('state', 'LIKE', "%{$s}%")
                  ->orWhere('address', 'LIKE', "%{$s}%")
                  ->orWhere('tagline', 'LIKE', "%{$s}%");
            });
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        $institutes = $query->orderByDesc('is_featured')->orderByDesc('rating')->paginate(12)->withQueryString();
        $cities = CoachingInstitute::active()->withinDateRange()
            ->whereNotNull('city')->where('city', '!=', '')
            ->distinct()->orderBy('city')->pluck('city');

        $cityClean = trim((string) $request->city);
        $canonical = $cityClean ? route('coaching-institute.index', ['city' => $cityClean]) : route('coaching-institute.index');

        return view('coaching_institutes.index', compact('institutes', 'cities', 'canonical', 'cityClean'));
    }

    /**
     * Render /coaching-institue or /coaching-institute dynamically from featured/default DB record.
     */
    public function showDefault()
    {
        CoachingInstitute::ensureReady();
        $institute = CoachingInstitute::active()
            ->withinDateRange()
            ->orderByDesc('is_featured')
            ->orderBy('id')
            ->firstOrFail();

        return $this->renderShow($institute, true);
    }

    /**
     * Render a separated Coaching Institute page dynamically by slug.
     */
    public function show($slug)
    {
        CoachingInstitute::ensureReady();
        $institute = CoachingInstitute::where('slug', $slug)
            ->active()
            ->withinDateRange()
            ->firstOrFail();

        return $this->renderShow($institute, false);
    }

    /**
     * Shared renderer for separated Coaching Institute profile view.
     */
    protected function renderShow(CoachingInstitute $institute, bool $isLegacyAlias = false)
    {
        $reviews = $institute->activeReviews()->get();

        $similarInstitutes = CoachingInstitute::active()
            ->withinDateRange()
            ->where('id', '!=', $institute->id)
            ->when($institute->city, fn ($q) => $q->orderByRaw('CASE WHEN city = ? THEN 0 ELSE 1 END', [$institute->city]))
            ->orderByDesc('rating')
            ->take(3)
            ->get();

        $canonical = route('coaching-institute.show', $institute->slug);
        $title = SeoService::fitTitle($institute->seo_title ?: "{$institute->name}, {$institute->city} | FindStudyRoom");
        $desc = SeoService::fitDescription($institute->meta_description ?: ($institute->tagline ?: "{$institute->name} in {$institute->city}, {$institute->state}. View courses, fees, faculty, facilities, results, and enquire online."));

        $orgSchema = [
            '@context' => 'https://schema.org',
            '@type' => ['EducationalOrganization', 'LocalBusiness'],
            'name' => $institute->name,
            'description' => $desc,
            'url' => $canonical,
            'image' => $institute->cover_image_url,
            'telephone' => $institute->phone,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $institute->address,
                'addressLocality' => $institute->city,
                'addressRegion' => $institute->state,
                'postalCode' => $institute->pincode,
                'addressCountry' => 'IN',
            ],
        ];

        $breadcrumbSchema = SeoService::breadcrumbSchema([
            ['name' => 'Home', 'url' => url('/')],
            ['name' => 'Coaching Institutes', 'url' => route('coaching-institute.index')],
            ['name' => $institute->name, 'url' => $canonical],
        ]);

        return view('coaching_institutes.show', [
            'institute' => $institute,
            'reviews' => $reviews,
            'similarInstitutes' => $similarInstitutes,
            'isLegacyAlias' => $isLegacyAlias,
            'seoMeta' => [
                'title' => $title,
                'description' => $desc,
                'canonical' => $canonical,
                'robots' => $isLegacyAlias ? 'noindex, follow' : 'index, follow',
                'og_image' => $institute->cover_image_url,
                'schemas' => [$orgSchema, $breadcrumbSchema],
            ],
        ]);
    }

    /**
     * Save student enquiry/lead for a separated Coaching Institute.
     */
    public function submitEnquiry(Request $request, $slug)
    {
        CoachingInstitute::ensureReady();
        $institute = CoachingInstitute::where('slug', $slug)->active()->firstOrFail();

        $validated = $request->validate([
            'student_name' => 'required|string|max:150',
            'phone' => 'required|string|max:30',
            'interested_course' => 'nullable|string|max:255',
            'learning_mode' => 'nullable|string|max:40',
            'message' => 'nullable|string|max:1000',
            'source' => 'nullable|string|max:60',
            'custom_answers' => 'nullable|array',
        ]);

        $cleanAnswers = [];
        foreach (($validated['custom_answers'] ?? []) as $k => $v) {
            $key = trim(strip_tags((string) $k));
            $val = trim(strip_tags((string) $v));
            if ($key !== '' && $val !== '') {
                $cleanAnswers[$key] = $val;
            }
        }

        $enquiry = CoachingInstituteEnquiry::create([
            'coaching_institute_id' => $institute->id,
            'student_name' => $validated['student_name'],
            'phone' => $validated['phone'],
            'interested_course' => $validated['interested_course'] ?? null,
            'learning_mode' => $validated['learning_mode'] ?? ($institute->enquiry_config['learning_modes'][0] ?? 'Offline'),
            'message' => $validated['message'] ?? null,
            'custom_answers' => !empty($cleanAnswers) ? $cleanAnswers : null,
            'source' => $validated['source'] ?? 'website_sidebar',
            'status' => 'New',
        ]);

        return response()->json([
            'success' => true,
            'enquiry_id' => $enquiry->id,
            'message' => $institute->enquiry_config['success_message'],
        ]);
    }

    /**
     * Save student review dynamically for a separated Coaching Institute.
     */
    public function submitReview(Request $request, $slug)
    {
        CoachingInstitute::ensureReady();
        $institute = CoachingInstitute::where('slug', $slug)->active()->firstOrFail();

        $validated = $request->validate([
            'student_name' => 'required|string|max:120',
            'batch_label' => 'nullable|string|max:120',
            'rating' => 'required|numeric|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        $review = CoachingInstituteReview::create([
            'coaching_institute_id' => $institute->id,
            'student_name' => $validated['student_name'],
            'batch_label' => $validated['batch_label'] ?: 'Student Review',
            'review_date_label' => now()->format('d M Y'),
            'rating' => round((float) $validated['rating'], 1),
            'comment' => $validated['comment'],
            'is_verified' => false,
            'status' => true,
        ]);

        $institute->increment('review_count');

        return response()->json([
            'success' => true,
            'review' => [
                'student_name' => $review->student_name,
                'initials' => $review->initials,
                'batch_label' => $review->batch_label,
                'review_date_label' => $review->review_date_label,
                'rating' => number_format($review->rating, 1),
                'comment' => $review->comment,
            ],
            'review_count' => $institute->fresh()->review_count,
            'message' => 'Thank you! Your review has been published.',
        ]);
    }
}

