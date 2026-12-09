@extends('admin.master_layout')
@section('title')
    <title>{{ __('Services') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Services') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Services') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>{{ __('Service List') }}</h4>
                        <a href="{{ route('admin.services.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> {{ __('Add New') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <form method="GET" action="{{ route('admin.services.index') }}" class="mb-3">
                            <div class="input-group">
                                <input name="keyword" value="{{ request('keyword') }}" class="form-control"
                                    placeholder="{{ __('Search services') }}">
                                <button class="btn btn-primary" type="submit">{{ __('Search') }}</button>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Icon') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Slug') }}</th>
                                        <th>{{ __('Show on homepage') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($services as $service)
                                        <tr>
                                            <td>
                                                @if ($service->icon)
                                                    <img src="{{ asset($service->icon) }}" alt="" width="44" height="44">
                                                @endif
                                            </td>
                                            <td>{{ $service->translation?->name ?? $service->slug }}</td>
                                            <td>{{ $service->slug }}</td>
                                            <td>{{ $service->show_on_homepage ? __('Yes') : __('No') }}</td>
                                            <td>{{ $service->status ? __('Active') : __('Inactive') }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('admin.services.edit', ['service' => $service->id, 'code' => getSessionLanguage()]) }}"
                                                    class="btn btn-warning btn-sm" aria-label="{{ __('Edit') }}">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('{{ __('Delete this service?') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm" type="submit" aria-label="{{ __('Delete') }}">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">{{ __('No services found.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        {{ $services->links() }}
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
