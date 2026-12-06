@extends('admin.master_layout')
@section('title')
    <title>{{ __('Certificates') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Certificates') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Certificates') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4>{{ __('Certificate Section Text') }}</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.certificates.section-text.update') }}" method="post">
                                    @csrf
                                    @method('PUT')
                                    <div class="form-group">
                                        <label for="certificate_section_kicker">{{ __('Text above certificates') }}</label>
                                        <input type="text" id="certificate_section_kicker" name="certificate_section_kicker"
                                            value="{{ old('certificate_section_kicker', $setting?->certificate_section_kicker ?? __('Our credentials')) }}"
                                            class="form-control" maxlength="255" required>
                                        @error('certificate_section_kicker')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <label for="certificate_section_title">{{ __('Certificate section title') }}</label>
                                        <input type="text" id="certificate_section_title" name="certificate_section_title"
                                            value="{{ old('certificate_section_title', $setting?->certificate_section_title ?? __('Certificates and accreditations')) }}"
                                            class="form-control" maxlength="255" required>
                                        @error('certificate_section_title')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <x-admin.save-button :text="__('Save')"></x-admin.save-button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Certificate List') }}</h4>
                                <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary">
                                    <i class="fa fa-plus"></i>{{ __('Add Certificate') }}
                                </a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('SN') }}</th>
                                                <th>{{ __('Image') }}</th>
                                                <th>{{ __('Name') }}</th>
                                                <th>{{ __('Status') }}</th>
                                                <th class="text-center">{{ __('Actions') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($certificates as $certificate)
                                                <tr>
                                                    <td>{{ $certificates->firstItem() + $loop->index }}</td>
                                                    <td class="bg-transparent-black">
                                                        <img src="{{ asset($certificate->image) }}" width="90" height="65"
                                                            style="object-fit: contain" alt="{{ $certificate->name }}">
                                                    </td>
                                                    <td>{{ $certificate->name }}</td>
                                                    <td>
                                                        <input onchange="changeStatus({{ $certificate->id }})"
                                                            id="certificate-status-{{ $certificate->id }}" type="checkbox"
                                                            {{ $certificate->status ? 'checked' : '' }} data-toggle="toggle"
                                                            data-on="{{ __('Active') }}" data-off="{{ __('Inactive') }}"
                                                            data-onstyle="success" data-offstyle="danger">
                                                    </td>
                                                    <td class="text-center">
                                                        <a href="{{ route('admin.certificates.edit', $certificate->id) }}"
                                                            class="m-1 text-white btn btn-sm btn-warning" title="{{ __('Edit') }}">
                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <a href="javascript:;" data-toggle="modal" data-target="#deleteModal"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="deleteData({{ $certificate->id }})" title="{{ __('Delete') }}">
                                                            <i class="fa fa-trash" aria-hidden="true"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <x-empty-table :name="__('Certificate')" route="admin.certificates.create"
                                                    create="yes" :message="__('No data found!')" colspan="5"></x-empty-table>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                <div class="float-right">{{ $certificates->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <x-admin.delete-modal />
@endsection

@push('js')
    <script>
        function deleteData(id) {
            $("#deleteForm").attr("action", "{{ url('/admin/certificates') }}" + "/" + id);
        }

        function changeStatus(id) {
            $.ajax({
                type: "put",
                data: { _token: '{{ csrf_token() }}' },
                url: "{{ url('/admin/certificates/status-update') }}" + "/" + id,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    }
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            toastr.error(value);
                        });
                    } else {
                        toastr.error("{{ __('Unable to update certificate status.') }}");
                    }
                }
            });
        }
    </script>
@endpush
