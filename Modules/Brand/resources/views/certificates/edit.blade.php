@extends('admin.master_layout')
@section('title')
    <title>{{ __('Edit Certificate') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Edit Certificate') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item active"><a href="{{ route('admin.certificates.index') }}">{{ __('Certificates') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Edit Certificate') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Certificate Details') }}</h4>
                                <a href="{{ route('admin.certificates.index') }}" class="btn btn-primary">
                                    <i class="fa fa-arrow-left"></i>{{ __('Back') }}
                                </a>
                            </div>
                            <div class="card-body">
                                @include('brand::certificates.form', [
                                    'action' => route('admin.certificates.update', $certificate->id),
                                    'method' => 'PUT',
                                ])
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
