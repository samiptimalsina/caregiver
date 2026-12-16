@extends('admin.master_layout')
@section('title')
    <title>{{ __('International Opportunities Section') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('International Opportunities Section') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('International Opportunities Section') }}</div>
                </div>
            </div>

            <div class="section-body">
                <form action="{{ route('admin.international-opportunities.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card">
                        <div class="card-header">
                            <h4>{{ __('Section Content') }}</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="kicker">{{ __('Label above heading') }}</label>
                                <input id="kicker" name="kicker" class="form-control" maxlength="255" required
                                    value="{{ old('kicker', $opportunities['kicker']) }}">
                                @error('kicker') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="title">{{ __('Heading') }}</label>
                                <input id="title" name="title" class="form-control" maxlength="255" required
                                    value="{{ old('title', $opportunities['title']) }}">
                                @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="description">{{ __('Description') }}</label>
                                <textarea id="description" name="description" rows="4" class="form-control" maxlength="2000" required>{{ old('description', $opportunities['description']) }}</textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="primary_button_text">{{ __('Primary button text') }}</label>
                                        <input id="primary_button_text" name="primary_button_text" class="form-control" maxlength="100" required
                                            value="{{ old('primary_button_text', $opportunities['primary_button_text']) }}">
                                        @error('primary_button_text') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="primary_button_url">{{ __('Primary button link') }}</label>
                                        <input id="primary_button_url" name="primary_button_url" class="form-control" maxlength="255" required
                                            value="{{ old('primary_button_url', $opportunities['primary_button_url']) }}">
                                        @error('primary_button_url') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="secondary_button_text">{{ __('Secondary button text') }}</label>
                                        <input id="secondary_button_text" name="secondary_button_text" class="form-control" maxlength="100" required
                                            value="{{ old('secondary_button_text', $opportunities['secondary_button_text']) }}">
                                        @error('secondary_button_text') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="secondary_button_url">{{ __('Secondary button link') }}</label>
                                        <input id="secondary_button_url" name="secondary_button_url" class="form-control" maxlength="255" required
                                            value="{{ old('secondary_button_url', $opportunities['secondary_button_url']) }}">
                                        @error('secondary_button_url') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-0">
                                <label for="hero_image">{{ __('Hero image') }}</label>
                                <input id="hero_image" type="file" name="hero_image" class="form-control" accept="image/*">
                                <small class="form-text text-muted">{{ __('Optional. Upload a wide image to match the reference design.') }}</small>
                                @if (!empty($opportunities['hero_image']))
                                    <img src="{{ asset($opportunities['hero_image']) }}" alt="{{ __('Current hero image') }}"
                                        class="mt-2" style="max-width: 320px; max-height: 180px; object-fit: cover;">
                                @endif
                                @error('hero_image') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h4>{{ __('Destination Cards') }}</h4>
                            <button id="add-country-card" type="button" class="btn btn-primary">
                                <i class="fa fa-plus"></i> {{ __('Add Destination') }}
                            </button>
                        </div>
                        <div class="card-body">
                            <div id="country-cards">
                                @foreach (old('country_cards', $opportunities['country_cards']) as $index => $card)
                                    <div class="country-card border rounded p-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="mb-0">{{ __('Destination') }}</h5>
                                            <button type="button" class="btn btn-danger btn-sm remove-country-card">
                                                {{ __('Remove') }}
                                            </button>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-2 form-group">
                                                <label>{{ __('Flag') }}</label>
                                                <input name="country_cards[{{ $index }}][flag]" class="form-control" maxlength="16" required
                                                    value="{{ $card['flag'] ?? '' }}" placeholder="🇬🇧">
                                                @error("country_cards.$index.flag") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>{{ __('Country') }}</label>
                                                <input name="country_cards[{{ $index }}][name]" class="form-control" maxlength="100" required
                                                    value="{{ $card['name'] ?? '' }}">
                                                @error("country_cards.$index.name") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-6 form-group">
                                                <label>{{ __('Opportunity description') }}</label>
                                                <input name="country_cards[{{ $index }}][description]" class="form-control" maxlength="255" required
                                                    value="{{ $card['description'] ?? '' }}">
                                                @error("country_cards.$index.description") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-12 form-group mb-0">
                                                <label>{{ __('Card link (optional)') }}</label>
                                                <input name="country_cards[{{ $index }}][url]" class="form-control" maxlength="255"
                                                    value="{{ $card['url'] ?? '' }}" placeholder="#career-destinations">
                                                @error("country_cards.$index.url") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @error('country_cards') <span class="text-danger">{{ $message }}</span> @enderror
                            <template id="country-card-template">
                                <div class="country-card border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">{{ __('Destination') }}</h5>
                                        <button type="button" class="btn btn-danger btn-sm remove-country-card">{{ __('Remove') }}</button>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2 form-group">
                                            <label>{{ __('Flag') }}</label>
                                            <input name="country_cards[__INDEX__][flag]" class="form-control" maxlength="16" required placeholder="🇬🇧">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label>{{ __('Country') }}</label>
                                            <input name="country_cards[__INDEX__][name]" class="form-control" maxlength="100" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label>{{ __('Opportunity description') }}</label>
                                            <input name="country_cards[__INDEX__][description]" class="form-control" maxlength="255" required>
                                        </div>
                                        <div class="col-12 form-group mb-0">
                                            <label>{{ __('Card link (optional)') }}</label>
                                            <input name="country_cards[__INDEX__][url]" class="form-control" maxlength="255" placeholder="#career-destinations">
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                </form>
            </div>
        </section>
    </div>
@endsection

@push('js')
    <script>
        (() => {
            const list = document.getElementById('country-cards');
            const template = document.getElementById('country-card-template');
            const addButton = document.getElementById('add-country-card');

            addButton.addEventListener('click', () => {
                if (list.querySelectorAll('.country-card').length >= 8) {
                    return;
                }

                const index = Date.now();
                const card = template.content.cloneNode(true);
                card.querySelectorAll('[name]').forEach((input) => {
                    input.name = input.name.replace('__INDEX__', index);
                });
                list.append(card);
            });

            list.addEventListener('click', (event) => {
                if (event.target.closest('.remove-country-card')) {
                    event.target.closest('.country-card').remove();
                }
            });
        })();
    </script>
@endpush
