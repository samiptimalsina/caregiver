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
                                <label>{{ __('Hero image') }} <code>{{ __('Recommended') }}: 1200 × 600 PX</code></label>
                                <div id="hero-image-preview" class="image-preview international-opportunity-image-preview">
                                    <label for="hero-image-upload" id="hero-image-label">{{ __('Choose Image') }}</label>
                                    <input id="hero-image-upload" type="file" name="hero_image" accept="image/*">
                                </div>
                                <small class="form-text text-muted">
                                    {{ __('Optional. Choose a wide image for the international opportunities banner. Click the preview to upload or change it.') }}
                                </small>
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
                                            <div class="col-md-2 form-group">
                                                <label>{{ __('Country code') }}</label>
                                                <input name="country_cards[{{ $index }}][code]" class="form-control" maxlength="10"
                                                    value="{{ $card['code'] ?? '' }}" placeholder="GB">
                                            </div>
                                            <div class="col-md-3 form-group">
                                                <label>{{ __('Country') }}</label>
                                                <input name="country_cards[{{ $index }}][name]" class="form-control" maxlength="100" required
                                                    value="{{ $card['name'] ?? '' }}">
                                                @error("country_cards.$index.name") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-md-2 form-group">
                                                <label>{{ __('Courses') }}</label>
                                                <input name="country_cards[{{ $index }}][courses_count]" type="number" min="1" max="99" class="form-control"
                                                    value="{{ $card['courses_count'] ?? 1 }}">
                                            </div>
                                            <div class="col-md-3 form-group">
                                                <label>{{ __('Course / program') }}</label>
                                                <input name="country_cards[{{ $index }}][course_name]" class="form-control" maxlength="255"
                                                    value="{{ $card['course_name'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>{{ __('Salary / income') }}</label>
                                                <input name="country_cards[{{ $index }}][salary]" class="form-control" maxlength="255"
                                                    value="{{ $card['salary'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>{{ __('Local income') }}</label>
                                                <input name="country_cards[{{ $index }}][local_income]" class="form-control" maxlength="255"
                                                    value="{{ $card['local_income'] ?? '' }}">
                                            </div>
                                            <div class="col-md-4 form-group">
                                                <label>{{ __('Visa / pathway') }}</label>
                                                <input name="country_cards[{{ $index }}][pathway]" class="form-control" maxlength="255"
                                                    value="{{ $card['pathway'] ?? '' }}">
                                            </div>
                                            <div class="col-12 form-group mb-0">
                                                <label>{{ __('Card link (optional)') }}</label>
                                                <input name="country_cards[{{ $index }}][url]" class="form-control" maxlength="255"
                                                    value="{{ $card['url'] ?? '' }}" placeholder="#career-destinations">
                                                @error("country_cards.$index.url") <span class="text-danger">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-12 form-group mb-0">
                                                <label>{{ __('Custom fields') }}</label>
                                                <div class="custom-fields">
                                                    @foreach ($card['custom_fields'] ?? [] as $fieldIndex => $field)
                                                        <div class="row custom-field mb-2">
                                                            <div class="col-md-5">
                                                                <input name="country_cards[{{ $index }}][custom_fields][{{ $fieldIndex }}][label]" class="form-control"
                                                                    maxlength="100" value="{{ $field['label'] ?? '' }}" placeholder="{{ __('Field label') }}">
                                                            </div>
                                                            <div class="col-md-5">
                                                                <input name="country_cards[{{ $index }}][custom_fields][{{ $fieldIndex }}][value]" class="form-control"
                                                                    maxlength="255" value="{{ $field['value'] ?? '' }}" placeholder="{{ __('Field value') }}">
                                                            </div>
                                                            <div class="col-md-2">
                                                                <button type="button" class="btn btn-danger remove-custom-field">{{ __('Remove') }}</button>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <button type="button" class="btn btn-outline-primary btn-sm add-custom-field"
                                                    data-card-index="{{ $index }}">{{ __('Add Custom Field') }}</button>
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
                                        <div class="col-md-2 form-group">
                                            <label>{{ __('Country code') }}</label>
                                            <input name="country_cards[__INDEX__][code]" class="form-control" maxlength="10" placeholder="GB">
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>{{ __('Country') }}</label>
                                            <input name="country_cards[__INDEX__][name]" class="form-control" maxlength="100" required>
                                        </div>
                                        <div class="col-md-2 form-group">
                                            <label>{{ __('Courses') }}</label>
                                            <input name="country_cards[__INDEX__][courses_count]" type="number" min="1" max="99" class="form-control" value="1">
                                        </div>
                                        <div class="col-md-3 form-group">
                                            <label>{{ __('Course / program') }}</label>
                                            <input name="country_cards[__INDEX__][course_name]" class="form-control" maxlength="255">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label>{{ __('Salary / income') }}</label>
                                            <input name="country_cards[__INDEX__][salary]" class="form-control" maxlength="255">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label>{{ __('Local income') }}</label>
                                            <input name="country_cards[__INDEX__][local_income]" class="form-control" maxlength="255">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label>{{ __('Visa / pathway') }}</label>
                                            <input name="country_cards[__INDEX__][pathway]" class="form-control" maxlength="255">
                                        </div>
                                        <div class="col-12 form-group mb-0">
                                            <label>{{ __('Card link (optional)') }}</label>
                                            <input name="country_cards[__INDEX__][url]" class="form-control" maxlength="255" placeholder="#career-destinations">
                                        </div>
                                        <div class="col-12 form-group mb-0">
                                            <label>{{ __('Custom fields') }}</label>
                                            <div class="custom-fields"></div>
                                            <button type="button" class="btn btn-outline-primary btn-sm add-custom-field"
                                                data-card-index="__INDEX__">{{ __('Add Custom Field') }}</button>
                                        </div>
                                    </div>
                                </div>
                            </template>
                            <template id="custom-field-template">
                                <div class="row custom-field mb-2">
                                    <div class="col-md-5">
                                        <input name="country_cards[__CARD_INDEX__][custom_fields][__FIELD_INDEX__][label]" class="form-control"
                                            maxlength="100" placeholder="{{ __('Field label') }}">
                                    </div>
                                    <div class="col-md-5">
                                        <input name="country_cards[__CARD_INDEX__][custom_fields][__FIELD_INDEX__][value]" class="form-control"
                                            maxlength="255" placeholder="{{ __('Field value') }}">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" class="btn btn-danger remove-custom-field">{{ __('Remove') }}</button>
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

@push('css')
    <style>
        .international-opportunity-image-preview {
            width: min(100%, 560px);
            height: auto;
            aspect-ratio: 2 / 1;
            margin: 10px 0 8px !important;
            border: 2px dashed #c9cde0;
            border-radius: 12px;
            background-color: #f7f8fc;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            transition: border-color .2s ease, box-shadow .2s ease;
        }

        .international-opportunity-image-preview:hover,
        .international-opportunity-image-preview:focus-within {
            border-color: var(--primary, #6777ef);
            box-shadow: 0 0 0 3px rgba(103, 119, 239, .12);
        }

        .international-opportunity-image-preview input {
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        .international-opportunity-image-preview label {
            top: 50%;
            bottom: auto;
            left: 50%;
            width: auto;
            height: auto;
            margin: 0;
            padding: 10px 18px;
            color: #fff;
            background: rgba(36, 45, 80, .78);
            border: 0;
            border-radius: 6px;
            font-size: 13px;
            line-height: 1.4;
            opacity: .95;
            transform: translate(-50%, -50%);
            white-space: nowrap;
        }
    </style>
@endpush

@push('js')
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
        $(function() {
            $.uploadPreview({
                input_field: "#hero-image-upload",
                preview_box: "#hero-image-preview",
                label_field: "#hero-image-label",
                label_default: "{{ __('Choose Image') }}",
                label_selected: "{{ __('Change Image') }}",
                no_label: false
            });

            @if (!empty($opportunities['hero_image']))
                $('#hero-image-preview').css({
                    'background-image': 'url({{ asset($opportunities['hero_image']) }})',
                    'background-size': 'cover',
                    'background-position': 'center',
                    'background-repeat': 'no-repeat'
                });
            @endif
        });

        (() => {
            const list = document.getElementById('country-cards');
            const template = document.getElementById('country-card-template');
            const customFieldTemplate = document.getElementById('custom-field-template');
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
                card.querySelectorAll('[data-card-index]').forEach((element) => {
                    element.dataset.cardIndex = index;
                });
                list.append(card);
            });

            list.addEventListener('click', (event) => {
                if (event.target.closest('.remove-country-card')) {
                    event.target.closest('.country-card').remove();
                }

                if (event.target.closest('.remove-custom-field')) {
                    event.target.closest('.custom-field').remove();
                }

                const addFieldButton = event.target.closest('.add-custom-field');
                if (addFieldButton) {
                    const card = addFieldButton.closest('.country-card');
                    const customFields = card.querySelector('.custom-fields');
                    if (customFields.querySelectorAll('.custom-field').length >= 10) {
                        return;
                    }

                    const fieldIndex = Date.now();
                    const customField = customFieldTemplate.content.cloneNode(true);
                    customField.querySelectorAll('[name]').forEach((input) => {
                        input.name = input.name
                            .replace('__CARD_INDEX__', addFieldButton.dataset.cardIndex)
                            .replace('__FIELD_INDEX__', fieldIndex);
                    });
                    customFields.append(customField);
                }
            });
        })();
    </script>
@endpush
