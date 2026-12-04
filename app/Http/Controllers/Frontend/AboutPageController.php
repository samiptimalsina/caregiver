<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Modules\Frontend\app\Helper\BoardDirectorHelper;
use Modules\Faq\app\Helper\FaqHelper;
use Modules\Frontend\app\Helper\SectionHelper;
use Modules\Frontend\app\Models\Section;
use Modules\Testimonial\app\Helper\TestimonialHelper;

class AboutPageController extends Controller {
    public function index(): View {
        $theme_name = Session::has('demo_theme') ? Session::get('demo_theme') : DEFAULT_HOMEPAGE;

        $sections = SectionHelper::getAll($theme_name);

        $hero = $sections->where('name', 'hero_section')->first();
        $aboutSection = $sections->where('name', 'about_section')->first();
        $boardDirectors = data_get($aboutSection?->global_content, 'board_directors', BoardDirectorHelper::defaults());
        $ourFeatures = $sections->where('name', 'our_features_section')->first();
        $newsletterSection = $sections->where('name', 'newsletter_section')->first();
        $sectionSetting = SectionSetting();

        $brands = brands();
        $reviews = TestimonialHelper::getAll();
        $faqs = FaqHelper::getAll();

        $faqSection = $sections->where('name', 'faq_section')->first();
        return view('frontend.pages.about-us', compact('aboutSection', 'boardDirectors', 'ourFeatures', 'newsletterSection', 'hero', 'brands', 'reviews', 'faqSection', 'faqs', 'sectionSetting'));
    }
}
