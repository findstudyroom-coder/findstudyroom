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
     * Ensure nullable text columns in home_banners on older deployments
     */
    protected function ensureNullableColumns(): void
    {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('home_banners')) {
                \Illuminate\Support\Facades\DB::statement('ALTER TABLE `home_banners` MODIFY `highlight` VARCHAR(255) NULL, MODIFY `btn_text` VARCHAR(255) NULL, MODIFY `btn_link` VARCHAR(255) NULL');
            }
        } catch (\Throwable $e) {
            // Ignore if DB driver doesn't support MODIFY or already nullable
        }
    }

    /**
     * Store a newly created banner
     */
    public function store(Request $request)
    {
        $this->ensureNullableColumns();

        $validated = $request->validate([
            'tag'           => 'nullable|string|max:100',
            'tag_border'    => 'nullable|string|max:255',
            'title_pre'     => 'nullable|string|max:100',
            'highlight'     => 'nullable|string|max:150',
            'title_post'    => 'nullable|string|max:100',
            'btn_text'      => 'nullable|string|max:100',
            'btn_link'      => 'nullable|string|max:255',
            'bg_img'        => 'nullable|string',
            'bg_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'order_no'      => 'nullable|integer',
            'status'        => 'nullable|boolean',
        ]);

        $validated['status'] = $request->has('status') ? 1 : 0;
        $validated['order_no'] = $request->filled('order_no') ? (int)$request->order_no : (HomeBanner::max('order_no') + 1);

        if ($request->hasFile('bg_image_file')) {
            $file = $request->file('bg_image_file');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $destination = public_path('uploads/banners');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);
            $validated['bg_img'] = 'uploads/banners/' . $filename;
        }

        unset($validated['bg_image_file']);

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

        $validated = $request->validate([
            'tag'           => 'nullable|string|max:100',
            'tag_border'    => 'nullable|string|max:255',
            'title_pre'     => 'nullable|string|max:100',
            'highlight'     => 'nullable|string|max:150',
            'title_post'    => 'nullable|string|max:100',
            'btn_text'      => 'nullable|string|max:100',
            'btn_link'      => 'nullable|string|max:255',
            'bg_img'        => 'nullable|string',
            'bg_image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'order_no'      => 'nullable|integer',
            'status'        => 'nullable|boolean',
        ]);

        $validated['status'] = $request->has('status') ? 1 : 0;
        $validated['order_no'] = $request->filled('order_no') ? (int)$request->order_no : 0;

        if ($request->hasFile('bg_image_file')) {
            $file = $request->file('bg_image_file');
            $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
            $destination = public_path('uploads/banners');
            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }
            $file->move($destination, $filename);

            // Delete old file if existed locally
            if ($banner->bg_img && !str_starts_with($banner->bg_img, 'http') && file_exists(public_path($banner->bg_img))) {
                @unlink(public_path($banner->bg_img));
            }

            $validated['bg_img'] = 'uploads/banners/' . $filename;
        }

        unset($validated['bg_image_file']);

        $banner->update($validated);

        return redirect()->route('home-banners.index')->with('success', 'Home Banner updated successfully.');
    }

    /**
     * Delete banner
     */
    public function destroy($id)
    {
        $banner = HomeBanner::findOrFail($id);

        if ($banner->bg_img && !str_starts_with($banner->bg_img, 'http') && file_exists(public_path($banner->bg_img))) {
            @unlink(public_path($banner->bg_img));
        }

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
