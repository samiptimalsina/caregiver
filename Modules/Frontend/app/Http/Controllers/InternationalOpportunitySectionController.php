<?php

namespace Modules\Frontend\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Frontend\app\Models\InternationalOpportunitySection;

class InternationalOpportunitySectionController extends Controller
{
    public function index(): View
    {
        checkAdminHasPermissionAndThrowException('appearance.management');

        $section = InternationalOpportunitySection::first();
        $opportunities = array_replace(
            InternationalOpportunitySection::DEFAULT_CONTENT,
            $section?->content ?? [],
        );

        return view('frontend::international-opportunities.index', compact('opportunities'));
    }

    public function update(Request $request): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('appearance.management');

        $allowedUrl = ['nullable', 'string', 'max:255', 'regex:/^(https?:\\/\\/|\\/|#)/i'];
        $validated = $request->validate([
            'kicker' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'primary_button_text' => ['required', 'string', 'max:100'],
            'primary_button_url' => ['required', ...$allowedUrl],
            'secondary_button_text' => ['required', 'string', 'max:100'],
            'secondary_button_url' => ['required', ...$allowedUrl],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'country_cards' => ['required', 'array', 'min:1', 'max:8'],
            'country_cards.*.flag' => ['required', 'string', 'max:16'],
            'country_cards.*.code' => ['nullable', 'string', 'max:10'],
            'country_cards.*.name' => ['required', 'string', 'max:100'],
            'country_cards.*.courses_count' => ['nullable', 'integer', 'min:1', 'max:99'],
            'country_cards.*.course_name' => ['nullable', 'string', 'max:255'],
            'country_cards.*.salary' => ['nullable', 'string', 'max:255'],
            'country_cards.*.local_income' => ['nullable', 'string', 'max:255'],
            'country_cards.*.pathway' => ['nullable', 'string', 'max:255'],
            'country_cards.*.description' => ['nullable', 'string', 'max:255'],
            'country_cards.*.url' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\\/\\/|\\/|#)/i'],
            'country_cards.*.custom_fields' => ['nullable', 'array', 'max:10'],
            'country_cards.*.custom_fields.*.label' => ['nullable', 'string', 'max:100'],
            'country_cards.*.custom_fields.*.value' => ['nullable', 'string', 'max:255'],
        ]);

        $section = InternationalOpportunitySection::firstOrNew(['id' => 1]);
        $content = [
            'kicker' => $validated['kicker'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'primary_button_text' => $validated['primary_button_text'],
            'primary_button_url' => $validated['primary_button_url'],
            'secondary_button_text' => $validated['secondary_button_text'],
            'secondary_button_url' => $validated['secondary_button_url'],
            'hero_image' => $section->content['hero_image'] ?? null,
            'country_cards' => array_values($validated['country_cards']),
        ];

        if ($request->hasFile('hero_image')) {
            $content['hero_image'] = file_upload(
                $request->file('hero_image'),
                'uploads/custom-images/',
                $content['hero_image'],
            );
        }

        $section->content = $content;
        $section->save();

        return redirect()->route('admin.international-opportunities.index')->with([
            'messege' => __('Updated successfully'),
            'alert-type' => 'success',
        ]);
    }
}
