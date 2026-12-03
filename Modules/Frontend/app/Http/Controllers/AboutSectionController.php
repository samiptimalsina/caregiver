<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Enums\RedirectType;
use App\Enums\ThemeList;
use App\Http\Controllers\Controller;
use App\Traits\RedirectHelperTrait;
use Illuminate\Http\UploadedFile;
use Modules\Frontend\app\Helper\BoardDirectorHelper;
use Modules\Frontend\app\Http\Requests\AboutSectionUpdateRequest;
use Modules\Frontend\app\Models\Section;
use Modules\Frontend\app\Models\SectionTranslation;
use Modules\Frontend\app\Traits\UpdateSectionTraits;
use Modules\Language\app\Enums\TranslationModels;
use Modules\Language\app\Models\Language;
use Modules\Language\app\Traits\GenerateTranslationTrait;

class AboutSectionController extends Controller {
    use GenerateTranslationTrait, RedirectHelperTrait, UpdateSectionTraits;
    /**
     * Display a listing of the resource.
     */
    public function index() {
        checkAdminHasPermissionAndThrowException('section.management');
        $code = request('code') ?? getSessionLanguage();
        if (!Language::where('code', $code)->exists()) {
            abort(404);
        }
        $languages = allLanguages();
        $aboutSection = Section::getByName('about_section');
        $boardDirectors = data_get($aboutSection?->global_content, 'board_directors', BoardDirectorHelper::defaults());

        return view('frontend::' . DEFAULT_HOMEPAGE . '.about-section', compact('languages', 'code', 'aboutSection', 'boardDirectors'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(AboutSectionUpdateRequest $request) {
        checkAdminHasPermissionAndThrowException('section.management');
        $section = Section::getByName('about_section');

        // Update global content
        $global_content = $this->updateSectionContent($section?->global_content, $request, ['button_url', 'video_url', 'show_image', 'year_experience', 'course_success', 'phone_number'], ['image', 'image_two', 'image_three']);
        if ($request->boolean('board_directors_submitted')) {
            $currentDirectors = (array) data_get($global_content, 'board_directors', []);
            $boardDirectors = [];

            foreach ($request->input('board_directors', []) as $index => $director) {
                $name = trim($director['name'] ?? '');
                $role = trim($director['role'] ?? '');
                $description = trim($director['description'] ?? '');
                $image = data_get($currentDirectors[$index] ?? null, 'image');
                $uploadedImage = $request->file("board_directors.{$index}.image");

                if ($name === '' && $role === '' && $description === '' && !$uploadedImage) {
                    continue;
                }

                if ($uploadedImage instanceof UploadedFile) {
                    $image = file_upload($uploadedImage, 'uploads/custom-images/', $image);
                }

                $boardDirectors[] = compact('name', 'role', 'description', 'image');
            }

            $global_content->board_directors = $boardDirectors;
        }

        // Update translated content
        $content = $this->updateSectionContent($section?->content, $request, ['short_title', 'title', 'description', 'button_text']);

        $section->update(['global_content' => $global_content]);

        $translation = SectionTranslation::where('section_id', $section->id)->exists();

        if (!$translation) {
            $this->generateTranslations(TranslationModels::Section, $section, 'section_id', $request);
        }

        $this->updateTranslations($section, $request, $request->only('code'), ['content' => $content]);

        return $this->redirectWithMessage(RedirectType::UPDATE->value);
    }

}
