@extends('admin.master_layout')
@section('title')
    <title>{{ $creating ? __('Add Service') : __('Edit Service') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ $creating ? __('Add Service') : __('Edit Service') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.services.index') }}">{{ __('Services') }}</a></div>
                    <div class="breadcrumb-item">{{ $creating ? __('Add Service') : __('Edit Service') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card">
                    @if (!$creating)
                        <div class="card-header">
                            <div class="lang_list_top">
                                <ul class="lang_list">
                                    @foreach ($languages as $language)
                                        <li>
                                            <a id="{{ $code === $language->code ? 'selected-language' : '' }}"
                                                href="{{ route('admin.services.edit', ['service' => $service->id, 'code' => $language->code]) }}">
                                                {{ $language->name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif
                    <div class="card-body">
                        <form
                            action="{{ $creating ? route('admin.services.store') : route('admin.services.update', ['service' => $service->id, 'code' => $code]) }}"
                            method="POST" enctype="multipart/form-data">
                            @csrf
                            @unless ($creating)
                                @method('PUT')
                            @endunless
                            <div class="form-group">
                                <label for="name">{{ __('Name') }} <span class="text-danger">*</span></label>
                                <input id="name" name="name" value="{{ old('name', $service->getTranslation($code ?? getSessionLanguage())?->name) }}"
                                    class="form-control" required>
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="description">{{ __('Description') }}</label>
                                <textarea id="description" name="description" rows="4" class="form-control">{{ old('description', $service->getTranslation($code ?? getSessionLanguage())?->description) }}</textarea>
                                @error('description') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            @if ($creating || $code === allLanguages()->first()?->code)
                                <div class="form-group">
                                    <label for="slug">{{ __('Slug') }} <span class="text-danger">*</span></label>
                                    <input id="slug" name="slug" value="{{ old('slug', $service->slug) }}" class="form-control" required>
                                    @error('slug') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="icon">{{ __('Icon') }}</label>
                                    <input id="icon" type="file" name="icon" class="form-control" accept="image/*">
                                    @if ($service->icon)
                                        <img src="{{ asset($service->icon) }}" alt="" class="mt-2" width="64" height="64">
                                    @endif
                                    @error('icon') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="cover_image">{{ __('Cover Image') }}</label>
                                    <input id="cover_image" type="file" name="cover_image" class="form-control" accept="image/*">
                                    @if ($service->cover_image)
                                        <img src="{{ asset($service->cover_image) }}" alt="" class="mt-2" width="160">
                                    @endif
                                    @error('cover_image') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group">
                                    <label for="show_on_homepage">{{ __('Show on homepage') }}</label>
                                    <select id="show_on_homepage" name="show_on_homepage" class="form-control">
                                        <option value="1" @selected(old('show_on_homepage', $service->show_on_homepage ?? true))>{{ __('Yes') }}</option>
                                        <option value="0" @selected((string) old('show_on_homepage', $service->show_on_homepage ?? true) === '0')>{{ __('No') }}</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="status">{{ __('Status') }}</label>
                                    <select id="status" name="status" class="form-control">
                                        <option value="1" @selected(old('status', $service->status ?? true))>{{ __('Active') }}</option>
                                        <option value="0" @selected((string) old('status', $service->status ?? true) === '0')>{{ __('Inactive') }}</option>
                                    </select>
                                </div>
                            @endif
                            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
