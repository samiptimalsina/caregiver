@extends('admin.master_layout')

@section('title')
    <title>{{ __('Media Gallery') }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Media Gallery') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Media Gallery') }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>{{ __('Gallery items') }}</h4>
                        <a href="{{ route('admin.gallery.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> {{ __('Add media') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Preview') }}</th>
                                        <th>{{ __('Title') }}</th>
                                        <th>{{ __('Type') }}</th>
                                        <th>{{ __('Category') }}</th>
                                        <th>{{ __('Orientation') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Order') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($galleryItems as $item)
                                        <tr>
                                            <td>
                                                <img src="{{ asset($item->media_path) }}" alt="{{ $item->title }}"
                                                    style="width: 86px; height: 56px; object-fit: cover; border-radius: 6px;">
                                            </td>
                                            <td>{{ $item->title }}</td>
                                            <td>{{ ucfirst($item->media_type) }}</td>
                                            <td>{{ __(ucwords(str_replace('-', ' ', $item->category))) }}</td>
                                            <td>{{ __(ucfirst($item->orientation)) }}</td>
                                            <td>
                                                <span class="badge badge-{{ $item->status ? 'success' : 'secondary' }}">
                                                    {{ $item->status ? __('Published') : __('Hidden') }}
                                                </span>
                                            </td>
                                            <td>{{ $item->sort_order }}</td>
                                            <td class="text-nowrap">
                                                <a href="{{ route('admin.gallery.edit', $item) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-edit"></i> {{ __('Edit') }}
                                                </a>
                                                <form action="{{ route('admin.gallery.destroy', $item) }}" method="POST"
                                                    class="d-inline" onsubmit="return confirm('{{ __('Delete this gallery item?') }}')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger">
                                                        <i class="fas fa-trash"></i> {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="text-center py-4">{{ __('No gallery items yet.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
