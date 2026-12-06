<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\View\View;
use Modules\Frontend\app\Helper\BoardDirectorHelper;
use Modules\Frontend\app\Helper\FeaturedInstructorHelper;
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

        $featuredInstructorSection = FeaturedInstructorHelper::getAll();
        $instructorIds = json_decode($featuredInstructorSection->instructor_ids ?? '[]');
        $selectedInstructors = User::whereIn('users.id', $instructorIds)
            ->select('users.*')
            ->selectRaw('COUNT(DISTINCT courses.id) as course_count')
            ->selectRaw('COALESCE(AVG(course_reviews.rating), 0) as avg_rating')
            ->leftJoin('courses', 'users.id', '=', 'courses.instructor_id')
            ->leftJoin('course_reviews', 'courses.id', '=', 'course_reviews.course_id')
            ->groupBy('users.id')
            ->get();

        $certificates = certificates();
        $brands = brands();
        $reviews = TestimonialHelper::getAll();
        $faqs = FaqHelper::getAll();

        $faqSection = $sections->where('name', 'faq_section')->first();
        return view('frontend.pages.about-us', compact('aboutSection', 'boardDirectors', 'ourFeatures', 'newsletterSection', 'hero', 'certificates', 'brands', 'reviews', 'faqSection', 'faqs', 'sectionSetting', 'featuredInstructorSection', 'selectedInstructors', 'theme_name'));
    }
}
