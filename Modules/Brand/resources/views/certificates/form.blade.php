<form action="{{ $action }}" method="post" enctype="multipart/form-data">
    @csrf
    @if ($method === 'PUT')
        @method('PUT')
    @endif
    <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <label for="certificate-name">{{ __('Name') }}<span class="text-danger">*</span></label>
                <input type="text" id="certificate-name" name="name"
                    value="{{ old('name', $certificate->name ?? '') }}" placeholder="{{ __('Enter certificate name') }}"
                    class="form-control" required>
                @error('name')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="certificate-url">{{ __('Link') }}</label>
                <input type="url" id="certificate-url" name="url"
                    value="{{ old('url', $certificate->url ?? '') }}" placeholder="{{ __('Optional certificate link') }}"
                    class="form-control">
                <small class="form-text text-muted">{{ __('When no link is provided, visitors can open the certificate image.') }}</small>
                @error('url')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label>{{ __('Certificate Image') }} <code>* ({{ __('Maximum') }}: 2 MB)</code></label>
                <div id="certificate-image-preview" class="image-preview">
                    <label for="certificate-image-upload" id="certificate-image-label">{{ __('Choose Image') }}</label>
                    <input type="file" name="image" id="certificate-image-upload" accept="image/*"
                        {{ isset($certificate) ? '' : 'required' }}>
                </div>
                @error('image')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="certificate-status">{{ __('Status') }}<span class="text-danger">*</span></label>
                <select class="form-control" id="certificate-status" name="status">
                    <option value="1" @selected(old('status', $certificate->status ?? 1) == 1)>{{ __('Active') }}</option>
                    <option value="0" @selected(old('status', $certificate->status ?? 1) == 0)>{{ __('Inactive') }}</option>
                </select>
                @error('status')<span class="text-danger">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="text-center col-md-12">
            <x-admin.save-button :text="__('Save')"></x-admin.save-button>
        </div>
    </div>
</form>

@push('js')
    <script src="{{ asset('backend/js/jquery.uploadPreview.min.js') }}"></script>
    <script>
        'use strict';
        $(function() {
            $.uploadPreview({
                input_field: "#certificate-image-upload",
                preview_box: "#certificate-image-preview",
                label_field: "#certificate-image-label",
                label_default: "{{ __('Choose Image') }}",
                label_selected: "{{ __('Change Image') }}",
                no_label: false
            });
            @if (isset($certificate))
                $('#certificate-image-preview').css({
                    'background-image': 'url({{ asset($certificate->image) }})',
                    'background-size': 'contain',
                    'background-position': 'center',
                    'background-repeat': 'no-repeat'
                });
            @endif
        });
    </script>
@endpush
