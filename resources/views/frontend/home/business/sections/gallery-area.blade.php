<section class="home-gallery-section">
    <div class="container">
        <div class="section__title text-center home-gallery-heading">
            <span class="home-gallery-eyebrow">
                <i class="far fa-images" aria-hidden="true"></i>
                {{ __('Our Gallery') }}
            </span>
            <h2 class="title">{{ __('Capturing Moments of Learning, Care & Growth') }}</h2>
            <p>{{ __('A glimpse of our activities, training sessions and community impact.') }}</p>
        </div>

        <div @class(['home-gallery-grid', 'has-feature' => $homeGalleryItems->count() >= 4])>
            @foreach ($homeGalleryItems as $item)
                <a class="home-gallery-item" href="{{ route('gallery') }}" aria-label="{{ $item->title }}">
                    <img src="{{ asset($item->media_path) }}" alt="{{ $item->title }}" loading="lazy">
                    <span class="home-gallery-caption">{{ $item->title }}</span>
                </a>
            @endforeach
        </div>

        <div class="text-center">
            <a class="home-gallery-more" href="{{ route('gallery') }}">
                {{ __('View More Gallery') }}
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
