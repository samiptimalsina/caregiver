<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Frontend\app\Models\GalleryItem;

class GalleryController extends Controller
{
    private const CATEGORIES = ['our-work', 'team', 'office', 'events', 'others'];

    public function show()
    {
        $galleryItems = GalleryItem::where('status', true)
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->get();

        return view('frontend.pages.gallery', compact('galleryItems'));
    }

    public function index()
    {
        checkAdminHasPermissionAndThrowException('section.management');

        $galleryItems = GalleryItem::orderBy('sort_order')->orderByDesc('id')->get();

        return view('frontend::gallery.index', compact('galleryItems'));
    }

    public function create()
    {
        checkAdminHasPermissionAndThrowException('section.management');

        return view('frontend::gallery.form', ['galleryItem' => new GalleryItem()]);
    }

    public function store(Request $request)
    {
        checkAdminHasPermissionAndThrowException('section.management');

        $data = $this->validatedData($request);
        GalleryItem::create($data);

        return redirect()->route('admin.gallery.index')->with([
            'messege' => __('Gallery item created successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function edit(GalleryItem $gallery)
    {
        checkAdminHasPermissionAndThrowException('section.management');

        return view('frontend::gallery.form', ['galleryItem' => $gallery]);
    }

    public function update(Request $request, GalleryItem $gallery)
    {
        checkAdminHasPermissionAndThrowException('section.management');

        $gallery->update($this->validatedData($request));

        return redirect()->route('admin.gallery.index')->with([
            'messege' => __('Gallery item updated successfully'),
            'alert-type' => 'success',
        ]);
    }

    public function destroy(GalleryItem $gallery)
    {
        checkAdminHasPermissionAndThrowException('section.management');

        $gallery->delete();

        return redirect()->route('admin.gallery.index')->with([
            'messege' => __('Gallery item deleted successfully'),
            'alert-type' => 'success',
        ]);
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'media_type' => ['required', 'in:image,video'],
            'media_path' => ['required', 'string', 'max:2048'],
            'youtube_url' => [
                'nullable',
                'required_if:media_type,video',
                'url',
                'max:2048',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value && (!is_string($value) || !GalleryItem::youtubeVideoId($value))) {
                        $fail(__('Enter a valid YouTube video URL.'));
                    }
                },
            ],
            'orientation' => ['required', 'in:landscape,portrait'],
            'category' => ['required', 'in:' . implode(',', self::CATEGORIES)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'status' => ['required', 'boolean'],
        ]);

        if ($data['media_type'] === 'image') {
            $data['youtube_url'] = null;
        }

        return $data;
    }
}
