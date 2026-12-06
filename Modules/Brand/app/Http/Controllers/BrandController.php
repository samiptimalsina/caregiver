<?php

namespace Modules\Brand\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Modules\Brand\app\Models\Brand;
use Modules\Brand\app\Models\Certificate;
use Modules\GlobalSetting\app\Models\Setting;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $brands = Brand::paginate();
        return view('brand::index', compact('brands'));
    }

    public function updateSectionText(Request $request)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $validated = $request->validate([
            'brand_section_kicker' => ['required', 'string', 'max:255'],
            'brand_section_title' => ['required', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('setting');

        return redirect()->route('admin.brand.index')->with([
            'messege' => __('Updated successfully'),
            'alert-type' => 'success',
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('brand::create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        checkAdminHasPermissionAndThrowException('brand.management');
        $request->validate([
            'name' => ['required', 'max:255'],
            'image' => ['required', 'image', 'max:2048','mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml'],
            'url' => ['required', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $fileName = file_upload($request->image);

        Brand::create([
            'name' => $request->name,
            'image' =>  $fileName,
            'url' =>  $request->url,
            'status' => $request->status
        ]);

        return redirect()->route('admin.brand.index')->with(['messege' => __('Created successfully'), 'alert-type' => 'success']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('brand::edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        checkAdminHasPermissionAndThrowException('brand.management');
        $request->validate([
            'name' => ['required', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048','mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml'],
            'url' => ['required', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $brand = Brand::findOrFail($id);
        $brand->update([
            'name' => $request->name,
            'url' =>  $request->url,
            'status' => $request->status
        ]);
        if ($request->hasFile('image')) {
            $fileName = file_upload($request->image, 'uploads/custom-images/', $brand->image);
            $brand->update(['image' => $fileName]);
        }

        return redirect()->route('admin.brand.index')->with(['messege' => __('Updated successfully'), 'alert-type' => 'success']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {

        checkAdminHasPermissionAndThrowException('brand.management');
        $brand = Brand::findOrFail($id);
        $brand->delete();
        return redirect()->route('admin.brand.index')->with(['messege' => __('Deleted successfully'), 'alert-type' => 'success']);
    }

    public function statusUpdate($id)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        // checkAdminHasPermissionAndThrowException('blog.category.update');
        $brand = Brand::find($id);
        $status = $brand->status == 1 ? 0 : 1;
        $brand->update(['status' => $status]);

        $notification = __('Updated Successfully');

        return response()->json([
            'success' => true,
            'message' => $notification,
        ]);
    }

    public function certificatesIndex()
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $certificates = Certificate::paginate();

        return view('brand::certificates.index', compact('certificates'));
    }

    public function updateCertificateSectionText(Request $request)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $validated = $request->validate([
            'certificate_section_kicker' => ['required', 'string', 'max:255'],
            'certificate_section_title' => ['required', 'string', 'max:255'],
        ]);

        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('setting');

        return redirect()->route('admin.certificates.index')->with([
            'messege' => __('Updated successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function createCertificate()
    {
        checkAdminHasPermissionAndThrowException('brand.management');

        return view('brand::certificates.create');
    }

    public function storeCertificate(Request $request)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'max:2048', 'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml'],
            'url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $validated['image'] = file_upload($request->file('image'));
        Certificate::create($validated);

        return redirect()->route('admin.certificates.index')->with([
            'messege' => __('Created successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function editCertificate($id)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $certificate = Certificate::findOrFail($id);

        return view('brand::certificates.edit', compact('certificate'));
    }

    public function updateCertificate(Request $request, $id)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:2048', 'mimetypes:image/jpeg,image/png,image/gif,image/webp,image/svg+xml'],
            'url' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'boolean'],
        ]);

        $certificate = Certificate::findOrFail($id);
        $certificate->update([
            'name' => $validated['name'],
            'url' => $validated['url'] ?? null,
            'status' => $validated['status'],
        ]);

        if ($request->hasFile('image')) {
            $certificate->update([
                'image' => file_upload($request->file('image'), 'uploads/custom-images/', $certificate->image),
            ]);
        }

        return redirect()->route('admin.certificates.index')->with([
            'messege' => __('Updated successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function destroyCertificate($id)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        Certificate::findOrFail($id)->delete();

        return redirect()->route('admin.certificates.index')->with([
            'messege' => __('Deleted successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function certificateStatusUpdate($id)
    {
        checkAdminHasPermissionAndThrowException('brand.management');
        $certificate = Certificate::findOrFail($id);
        $certificate->update(['status' => !$certificate->status]);

        return response()->json([
            'success' => true,
            'message' => __('Updated Successfully'),
        ]);
    }
}
