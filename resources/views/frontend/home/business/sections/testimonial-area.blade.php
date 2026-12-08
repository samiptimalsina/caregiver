<section class="testimonial__area-five business-testimonial-section">
    <div class="business-testimonial-dots" aria-hidden="true"></div>
    <div class="container">
        <div class="swiper-container testimonial-active-four business_testimonial">
            <div class="swiper-wrapper">
                @foreach ($testimonials as $testimonial)
                    @php
                        $rating = max(0, min(5, (int) $testimonial->rating));
                    @endphp
                    <div class="swiper-slide">
                        <div class="row align-items-center business-testimonial-row">
                            <div class="col-xl-6 col-lg-6 col-md-12">
                                <div class="business-testimonial-image">
                                    <span class="business-testimonial-image-shape" aria-hidden="true"></span>
                                    <img class="business_testimonial_img" src="{{ asset($testimonial?->image) }}" alt="{{ $testimonial?->translation_name }}">
                                    <div class="business-testimonial-review">
                                        <span class="business-testimonial-review-icon"><i class="fas fa-star"></i></span>
                                        <span class="business-testimonial-review-copy">
                                            <strong>{{ $rating }}/5</strong>
                                            <small>{{ __('Real Reviews') }}</small>
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-12">
                                <div class="business-testimonial-content">
                                    <span class="business-testimonial-label">
                                        <i class="fas fa-quote-right"></i>
                                        {{ __('Our Testimonials') }}
                                    </span>
                                    <h2 class="business-testimonial-title">
                                        {{ __('What Students Think and Say') }}
                                        <span>{{ __('About Us') }}</span>
                                    </h2>
                                    <div class="business-testimonial-stars" aria-label="{{ $rating }} out of 5 stars">
                                        @for ($i = 0; $i < 5; $i++)
                                            <i class="fas fa-star {{ $i >= $rating ? 'is-empty' : '' }}"></i>
                                        @endfor
                                    </div>
                                    <blockquote class="business-testimonial-quote">
                                        <i class="fas fa-quote-left" aria-hidden="true"></i>
                                        <p>{{ $testimonial?->translation_comment }}</p>
                                    </blockquote>
                                    <div class="business-testimonial-author">
                                        <div class="business-testimonial-avatar">
                                            <img src="{{ asset($testimonial?->image) }}" alt="{{ $testimonial?->translation_name }}">
                                        </div>
                                        <div>
                                            <h4>{{ $testimonial?->translation_name }}</h4>
                                            <span>{{ $testimonial?->translation_designation }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="business-testimonial-controls">
                <div class="testimonial-pagination testimonial-pagination-two"></div>
                <div class="business-testimonial-arrows">
                    <button type="button" class="business-testimonial-prev" aria-label="{{ __('Previous testimonial') }}">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button type="button" class="business-testimonial-next" aria-label="{{ __('Next testimonial') }}">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </div>
        @include('frontend.partials.google-review-button')
    </div>
</section>
