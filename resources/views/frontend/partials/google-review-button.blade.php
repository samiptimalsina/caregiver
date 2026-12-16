<div class="{{ $containerClass ?? 'text-center mt-4' }}">
    <a href="{{ $url ?? 'https://search.google.com/local/writereview?placeid=ChIJRbpnVeYZ6zkRjC5BXLdM54Y' }}"
        class="{{ $buttonClass ?? 'btn' }}"
        target="_blank"
        rel="noopener noreferrer">
        <i class="{{ $iconClass ?? 'fas fa-pen' }}" aria-hidden="true"></i>
        {{ $label ?? __('Write a review') }}
        <i class="fas fa-arrow-right" aria-hidden="true"></i>
    </a>
</div>
