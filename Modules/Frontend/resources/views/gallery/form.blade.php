@extends('admin.master_layout')

@section('title')
    <title>{{ $galleryItem->exists ? __('Edit Gallery Item') : __('Add Gallery Item') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ $galleryItem->exists ? __('Edit Gallery Item') : __('Add Gallery Item') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('admin.gallery.index') }}">{{ __('Media Gallery') }}</a></div>
                    <div class="breadcrumb-item">{{ $galleryItem->exists ? __('Edit') : __('Add') }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header">
                        <h4>{{ __('Gallery details') }}</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ $galleryItem->exists ? route('admin.gallery.update', $galleryItem) : route('admin.gallery.store') }}"
                            method="POST">
                            @csrf
                            @if ($galleryItem->exists)
                                @method('PUT')
                            @endif

                            <div class="row">
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="title">{{ __('Title') }} <span class="text-danger">*</span></label>
                                        <input id="title" name="title" type="text" class="form-control"
                                            value="{{ old('title', $galleryItem->title) }}" maxlength="150" required>
                                        @error('title') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="description">{{ __('Description') }}</label>
                                        <textarea id="description" name="description" class="form-control" rows="3" maxlength="500">{{ old('description', $galleryItem->description) }}</textarea>
                                        @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="media_type">{{ __('Media type') }} <span class="text-danger">*</span></label>
                                        <select id="media_type" name="media_type" class="form-control" required>
                                            <option value="image" @selected(old('media_type', $galleryItem->media_type ?: 'image') === 'image')>{{ __('Image') }}</option>
                                            <option value="video" @selected(old('media_type', $galleryItem->media_type) === 'video')>{{ __('YouTube video') }}</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="category">{{ __('Category') }} <span class="text-danger">*</span></label>
                                        <select id="category" name="category" class="form-control" required>
                                            @foreach (['our-work' => __('Our Work'), 'team' => __('Team'), 'office' => __('Office'), 'events' => __('Events'), 'others' => __('Others')] as $value => $label)
                                                <option value="{{ $value }}" @selected(old('category', $galleryItem->category ?: 'our-work') === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="media_path">{{ __('Gallery image / video thumbnail') }} <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input id="media_path" name="media_path" type="text" class="form-control"
                                                value="{{ old('media_path', $galleryItem->media_path) }}" readonly required>
                                            <div class="input-group-append">
                                                <a data-input="media_path" data-preview="media_path_preview"
                                                    class="btn btn-primary file-manager-image text-white">
                                                    <i class="fas fa-photo-video"></i> {{ __('Choose from media library') }}
                                                </a>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">{{ __('Choose an image from the existing media library. For videos, this image is used as the poster.') }}</small>
                                        @error('media_path') <span class="text-danger">{{ $message }}</span> @enderror
                                        <div id="media_path_preview" class="mt-3">
                                            @if ($galleryItem->media_path)
                                                <img src="{{ asset($galleryItem->media_path) }}"
                                                    alt="{{ __('Selected media preview') }}" class="img-thumbnail"
                                                    style="max-width: 240px; max-height: 160px; object-fit: cover;">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div id="youtube-url-field" class="form-group">
                                        <label for="youtube_url">{{ __('YouTube video URL') }} <span class="text-danger">*</span></label>
                                        <input id="youtube_url" name="youtube_url" type="url" class="form-control"
                                            value="{{ old('youtube_url', $galleryItem->youtube_url) }}"
                                            placeholder="https://www.youtube.com/watch?v=...">
                                        <small class="form-text text-muted">{{ __('YouTube watch, short, shorts, or live links are supported.') }}</small>
                                        @error('youtube_url') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="orientation">{{ __('Orientation') }} <span class="text-danger">*</span></label>
                                        <select id="orientation" name="orientation" class="form-control" required>
                                            <option value="landscape" @selected(old('orientation', $galleryItem->orientation ?: 'landscape') === 'landscape')>{{ __('Landscape') }}</option>
                                            <option value="portrait" @selected(old('orientation', $galleryItem->orientation) === 'portrait')>{{ __('Portrait') }}</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="sort_order">{{ __('Sort order') }}</label>
                                        <input id="sort_order" name="sort_order" type="number" min="0" max="9999"
                                            class="form-control" value="{{ old('sort_order', $galleryItem->sort_order ?? 0) }}" required>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex align-items-center">
                                    <div class="form-group mb-0">
                                        <input type="hidden" name="status" value="0">
                                        <label class="custom-switch mt-2">
                                            <input type="checkbox" name="status" value="1" class="custom-switch-input"
                                                @checked((bool) old('status', $galleryItem->exists ? $galleryItem->status : true))>
                                            <span class="custom-switch-indicator"></span>
                                            <span class="custom-switch-description">{{ __('Published on website') }}</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 d-flex">
                                <button type="submit" class="btn btn-primary mr-2">
                                    <i class="fas fa-save"></i> {{ $galleryItem->exists ? __('Update item') : __('Save item') }}
                                </button>
                                <a href="{{ route('admin.gallery.index') }}" class="btn btn-light">{{ __('Cancel') }}</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const typeField = document.getElementById('media_type');
            const youtubeField = document.getElementById('youtube-url-field');
            const youtubeInput = document.getElementById('youtube_url');

            function updateMediaFields() {
                const isVideo = typeField.value === 'video';
                youtubeField.classList.toggle('d-none', !isVideo);
                youtubeInput.disabled = !isVideo;
                youtubeInput.required = isVideo;
            }

            typeField.addEventListener('change', updateMediaFields);
            updateMediaFields();
        })();
    </script>
@endpush
