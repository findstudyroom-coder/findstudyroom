<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeBanner;
use Illuminate\Http\Request;

class HomeBannerController extends Controller
{
    /**
     * Display a listing of Home Banners
     */
    public function index(Request $request)
    {
        $query = HomeBanner::query()->orderBy('order_no', 'asc')->orderBy('id', 'asc');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('highlight', 'LIKE', "%{$search}%")
                  ->orWhere('title_pre', 'LIKE', "%{$search}%")
                  ->orWhere('title_post', 'LIKE', "%{$search}%")
                  ->orWhere('tag', 'LIKE', "%{$search}%")
                  ->orWhere('btn_text', 'LIKE', "%{$search}%")
                  ->orWhere('btn_link', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $banners = $query->paginate(15)->withQueryString();

        $stats = [
            'total'    => HomeBanner::count(),
            'active'   => HomeBanner::where('status', 1)->count(),
            'inactive' => HomeBanner::where('status', 0)->count(),
        ];

        return view('admin.home_banners.index', compact('banners', 'stats'));
    }

    /**
     * Show form to create a new banner
     */
    public function create()
    {
        return view('admin.home_banners.create');
    }

    /**
     * Ensure nullable text columns & mobile image column exist in home_banners
     */
    protected function ensureNullableColumns(): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('home_banners')) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `home_banners` MODIFY `highlight` VARCHAR(255) NULL, MODIFY `btn_text` VARCHAR(255) NULL, MODIFY `btn_link` VARCHAR(255) NULL');

                if (!\Illuminate\Support\Facades\Schema::hasColumn('home_banners', 'mobile_bg_img')) {
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE `home_banners` ADD COLUMN `mobile_bg_img` VARCHAR(255) NULL AFTER `bg_img`');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('home_banners', 'start_date')) {
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE `home_banners` ADD COLUMN `start_date` DATE NULL AFTER `order_no`');
                }
                if (!\Illuminate\Support\Facades\Schema::hasColumn('home_banners', 'end_date')) {
                    \Illuminate\Support\Facades\DB::statement('ALTER TABLE `home_banners` ADD COLUMN `end_date` DATE NULL AFTER `start_date`');
                }
            }
        } catch (\Throwable $e) {
            // Ignore if DB driver doesn't support ALTER/MODIFY or already applied
        }
    }

    /**
     * Validate banner fields for create and update requests
     */
    protected function validateBanner(Request $request): array
    {
        $validated = $request->validate(array_merge([
            'tag'                  => 'nullable|string|max:100',
            'tag_border'           => 'nullable|string|max:255',
            'title_pre'            => 'nullable|string|max:100',
            'highlight'            => 'nullable|string|max:150',
            'title_post'           => 'nullable|string|max:100',
            'btn_text'             => 'nullable|string|max:100',
            'btn_link'             => 'nullable|string|max:255',
            'bg_img'               => 'nullable|string',
            'bg_image_file'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'mobile_bg_img'        => 'nullable|string',
            'mobile_bg_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'order_no'             => 'nullable|integer',
            'status'               => 'nullable|boolean',
        ], HomeBanner::dateRangeValidationRules($request)));

        return HomeBanner::normalizeDateRangeInput($request, $validated);
    }

    /**
     * Handle banner image upload (desktop or mobile) and replace old local asset if needed
     */
    protected function uploadBannerImage(Request $request, string $fileField, string $prefix, ?string $existingPath = null): ?string
    {
        if (!$request->hasFile($fileField)) {
            return null;
        }

        $file = $request->file($fileField);
        $filename = time() . '_' . $prefix . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
        $destination = public_path('uploads/banners');
        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }
        $file->move($destination, $filename);

        $this->deleteLocalImage($existingPath);

        return 'uploads/banners/' . $filename;
    }

    /**
     * Delete a locally stored banner file safely
     */
    protected function deleteLocalImage(?string $path): void
    {
        if ($path && !str_starts_with($path, 'http') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    /**
     * Store a newly created banner
     */
    public function store(Request $request)
    {
        $this->ensureNullableColumns();

        $validated = $this->validateBanner($request);
        $validated['status'] = $request->has('status') ? 1 : 0;
        $validated['order_no'] = $request->filled('order_no') ? (int)$request->order_no : (HomeBanner::max('order_no') + 1);

        if ($desktopPath = $this->uploadBannerImage($request, 'bg_image_file', 'desktop')) {
            $validated['bg_img'] = $desktopPath;
        }
        if ($mobilePath = $this->uploadBannerImage($request, 'mobile_bg_image_file', 'mobile')) {
            $validated['mobile_bg_img'] = $mobilePath;
        }

        unset($validated['bg_image_file'], $validated['mobile_bg_image_file']);

        HomeBanner::create($validated);

        return redirect()->route('home-banners.index')->with('success', 'Home Banner created successfully.');
    }

    /**
     * Show form to edit banner
     */
    public function edit($id)
    {
        $banner = HomeBanner::findOrFail($id);
        return view('admin.home_banners.edit', compact('banner'));
    }

    /**
     * Update banner
     */
    public function update(Request $request, $id)
    {
        $this->ensureNullableColumns();

        $banner = HomeBanner::findOrFail($id);

        $validated = $this->validateBanner($request);
        $validated['status'] = $request->has('status') ? 1 : 0;
        $validated['order_no'] = $request->filled('order_no') ? (int)$request->order_no : 0;

        if ($desktopPath = $this->uploadBannerImage($request, 'bg_image_file', 'desktop', $banner->bg_img)) {
            $validated['bg_img'] = $desktopPath;
        }
        if ($mobilePath = $this->uploadBannerImage($request, 'mobile_bg_image_file', 'mobile', $banner->mobile_bg_img)) {
            $validated['mobile_bg_img'] = $mobilePath;
        }

        unset($validated['bg_image_file'], $validated['mobile_bg_image_file']);

        $banner->update($validated);

        return redirect()->route('home-banners.index')->with('success', 'Home Banner updated successfully.');
    }

    /**
     * Delete banner
     */
    public function destroy($id)
    {
        $banner = HomeBanner::findOrFail($id);

        $this->deleteLocalImage($banner->bg_img);
        $this->deleteLocalImage($banner->mobile_bg_img);

        $banner->delete();

        return redirect()->route('home-banners.index')->with('success', 'Home Banner deleted successfully.');
    }

    /**
     * Toggle active/inactive status
     */
    public function toggleStatus($id)
    {
        $banner = HomeBanner::findOrFail($id);
        $banner->status = !$banner->status;
        $banner->save();

        return back()->with('success', 'Banner status updated to ' . ($banner->status ? 'Active' : 'Inactive') . '.');
    }
}
