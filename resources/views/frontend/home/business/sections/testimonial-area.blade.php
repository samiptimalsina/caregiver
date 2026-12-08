<section class="testimonial__area-five business-testimonial-section">
    <div class="business-testimonial-decoration business-testimonial-decoration-left" aria-hidden="true"></div>
    <div class="business-testimonial-decoration business-testimonial-decoration-right" aria-hidden="true"></div>
    <div class="container">
        <div class="business-review-heading">
            <span class="business-review-eyebrow">
                <i class="far fa-heart" aria-hidden="true"></i>
                {{ __('Our Testimonials') }}
            </span>
            <h2>
                {{ __('What Our Students Say') }}
                <span>{{ __('About Us') }}</span>
            </h2>
            <p>{{ __('Real experiences from our students who have trusted Nirvan Caregiver for their career and professional growth.') }}</p>

            @if ($testimonialSummary['count'] > 0)
                <div class="business-review-summary" aria-label="{{ __('Average rating') }} {{ number_format($testimonialSummary['rating'], 1) }} {{ __('out of 5') }}">
                    <span class="business-review-summary-stars" aria-hidden="true">
                        @for ($star = 0; $star < 5; $star++)
                            <i class="fas fa-star"></i>
                        @endfor
                    </span>
                    <strong>{{ number_format($testimonialSummary['rating'], 1) }}<span>/5</span></strong>
                    <span class="business-review-summary-count">
                        {{ __('Based on :count Reviews', ['count' => number_format($testimonialSummary['count'])]) }}
                    </span>
                </div>
            @endif
        </div>

        @if ($testimonials->isNotEmpty())
            <div class="business-testimonial-carousel">
                <div class="swiper-container testimonial-active-four business_testimonial">
                    <div class="swiper-wrapper">
                        @foreach ($testimonials as $testimonial)
                            @php
                                $rating = max(0, min(5, (int) $testimonial->rating));
                                $studentName = trim((string) $testimonial->translation_name);
                            @endphp
                            <div class="swiper-slide">
                                <article class="business-review-card">
                                    <i class="fas fa-quote-right business-review-quote-icon" aria-hidden="true"></i>
                                    <div class="business-review-author">
                                        <div class="business-review-avatar">
                                            @if ($testimonial->image)
                                                <img src="{{ asset($testimonial->image) }}" alt="{{ $studentName }}">
                                            @else
                                                <span aria-hidden="true">{{ mb_strtoupper(mb_substr($studentName ?: 'S', 0, 1)) }}</span>
                                            @endif
                                        </div>
                                        <div class="business-review-author-details">
                                            <h3>{{ $studentName ?: __('Student') }}</h3>
                                            <span>{{ $testimonial->translation_designation ?: __('Student') }}</span>
                                        </div>
                                    </div>
                                    <div class="business-review-stars" aria-label="{{ trans_choice(':count star|:count stars', $rating, ['count' => $rating]) }}">
                                        @for ($star = 0; $star < 5; $star++)
                                            <i class="fas fa-star {{ $star >= $rating ? 'is-empty' : '' }}" aria-hidden="true"></i>
                                        @endfor
                                    </div>
                                    <p class="business-review-comment" id="business-review-comment-{{ $loop->index }}">{{ $testimonial->translation_comment }}</p>
                                    <button
                                        type="button"
                                        class="business-review-toggle"
                                        aria-controls="business-review-comment-{{ $loop->index }}"
                                        aria-expanded="false"
                                        hidden
                                    >{{ __('Read more') }}</button>
                                    <div class="business-review-category">
                                        <i class="fas fa-graduation-cap" aria-hidden="true"></i>
                                        <span>{{ __('Student Experience') }}</span>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if ($testimonials->count() > 1)
                    <div class="business-testimonial-arrows">
                        <button type="button" class="business-testimonial-prev" aria-label="{{ __('Previous testimonial') }}">
                            <i class="fas fa-arrow-left" aria-hidden="true"></i>
                        </button>
                        <button type="button" class="business-testimonial-next" aria-label="{{ __('Next testimonial') }}">
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="testimonial-pagination testimonial-pagination-two business-testimonial-pagination"></div>
                @endif
            </div>
        @endif

        <div class="business-review-cta">
            <div class="business-review-cta-art" aria-hidden="true">
                <span class="business-review-cta-stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </span>
                <i class="far fa-comment-dots business-review-cta-bubble"></i>
                <i class="fas fa-pen business-review-cta-pen"></i>
            </div>
            <div class="business-review-cta-copy">
                <h3>{{ __('Share Your Experience') }}</h3>
                <p>{{ __('Have you taken our training? Help others by writing a review!') }}</p>
            </div>
            @include('frontend.partials.google-review-button', [
                'containerClass' => 'business-review-cta-action',
                'buttonClass' => 'business-review-cta-button',
            ])
        </div>
    </div>
</section>
