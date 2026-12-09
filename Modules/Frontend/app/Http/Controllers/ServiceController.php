<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\Frontend\app\Models\Service;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class ServiceController extends Controller
{
    use GenerateTranslationTrait;

    public function index(Request $request)
    {
        $query = Service::query()->with('translation');
        $query->when($request->filled('keyword'), function ($query) use ($request) {
            $query->whereHas('translations', fn ($translationQuery) => $translationQuery
                ->where('name', 'like', '%' . $request->keyword . '%'));
        });

        $services = $query->orderByDesc('id')->paginate(20)->withQueryString();

        return view('frontend::services.index', compact('services'));
    }

    public function create()
    {
        return view('frontend::services.form', [
            'service' => new Service(),
            'creating' => true,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'slug' => ['required', 'string', 'max:255', 'unique:services,slug'],
            'icon' => ['nullable', 'image', 'max:5120'],
            'cover_image' => ['nullable', 'image', 'max:5120'],
            'show_on_homepage' => ['required', 'boolean'],
            'status' => ['required', 'boolean'],
        ]);

        $service = new Service([
            'slug' => $validated['slug'],
            'show_on_homepage' => $validated['show_on_homepage'],
            'status' => $validated['status'],
        ]);
        $service->icon = $request->hasFile('icon') ? file_upload($request->icon, 'uploads/custom-images/') : null;
        $service->cover_image = $request->hasFile('cover_image') ? file_upload($request->cover_image, 'uploads/custom-images/') : null;
        $service->save();

        $this->generateTranslations(
            TranslationModels::Service,
            $service,
            'service_id',
            $request,
        );

        $firstLanguage = Language::first();

        return redirect()->route('admin.services.edit', [
            'service' => $service->id,
            'code' => $firstLanguage?->code ?? getSessionLanguage(),
        ])->with(['message' => __('Created successfully'), 'alert-type' => 'success']);
    }

    public function edit(Service $service)
    {
        $code = request('code') ?? getSessionLanguage();
        abort_unless(Language::where('code', $code)->exists(), 404);
        $languages = allLanguages();

        return view('frontend::services.form', [
            'service' => $service,
            'creating' => false,
            'code' => $code,
            'languages' => $languages,
        ]);
    }

    public function update(Request $request, Service $service)
    {
        $code = $request->input('code', getSessionLanguage());
        $firstLanguageCode = Language::first()?->code;
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
        ]);

        if ($code === $firstLanguageCode) {
            $metadata = $request->validate([
                'slug' => ['required', 'string', 'max:255', Rule::unique('services', 'slug')->ignore($service->id)],
                'icon' => ['nullable', 'image', 'max:5120'],
                'cover_image' => ['nullable', 'image', 'max:5120'],
                'show_on_homepage' => ['required', 'boolean'],
                'status' => ['required', 'boolean'],
            ]);

            $service->fill([
                'slug' => $metadata['slug'],
                'show_on_homepage' => $metadata['show_on_homepage'],
                'status' => $metadata['status'],
            ]);
            if ($request->hasFile('icon')) {
                $service->icon = file_upload($request->icon, 'uploads/custom-images/', $service->icon);
            }
            if ($request->hasFile('cover_image')) {
                $service->cover_image = file_upload($request->cover_image, 'uploads/custom-images/', $service->cover_image);
            }
            $service->save();
        }

        $this->updateTranslations($service, $request, $validated);

        return redirect()->route('admin.services.edit', ['service' => $service->id, 'code' => $code])
            ->with(['message' => __('Updated successfully'), 'alert-type' => 'success']);
    }

    public function destroy(Service $service)
    {
        foreach ([$service->icon, $service->cover_image] as $image) {
            if ($image && \File::exists(public_path($image))) {
                unlink(public_path($image));
            }
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with(['message' => __('Deleted successfully'), 'alert-type' => 'success']);
    }
}
