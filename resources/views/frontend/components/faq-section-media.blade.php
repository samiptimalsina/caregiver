@if ($videoUrl = data_get($faqSection, 'global_content.video_url'))
    @include('frontend.components.about-section-video', ['videoUrl' => $videoUrl])
@elseif ($image = data_get($faqSection, 'global_content.image'))
    <img src="{{ asset($image) }}" alt="{{ __('FAQ section image') }}">
@endif
