@extends('admin.master_layout')
@section('title')
    <title>{{ __('Testimonials') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Testimonials') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ __('Testimonials') }}</div>
                </div>
            </div>
            <div class="section-body">
                <div class="mt-4 row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between">
                                <h4>{{ __('Testimonials') }}</h4>
                                <div>
                                    @adminCan('testimonial.create')
                                        <form action="{{ route('admin.testimonial.sync-google') }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-info"><i class="fab fa-google"></i>
                                                {{ __('Sync Google Reviews') }}</button>
                                        </form>
                                        <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary"><i
                                                class="fa fa-plus"></i>
                                            {{ __('Add New') }}</a>
                                    @endadminCan
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.testimonial.bulk-delete') }}" method="POST" id="testimonial-bulk-delete-form">
                                    @csrf
                                    <div class="d-flex justify-content-end align-items-center mb-3">
                                        <button type="submit" class="btn btn-danger" id="testimonial-bulk-delete-button" disabled>
                                            <i class="fa fa-trash" aria-hidden="true"></i> {{ __('Delete Selected') }}
                                        </button>
                                    </div>
                                    <div class="table-responsive max-h-400">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>
                                                        <input type="checkbox" id="select-all-testimonials"
                                                            aria-label="{{ __('Select all testimonials on this page') }}">
                                                    </th>
                                                    <th>{{ __('SN') }}</th>
                                                    <th>{{ __('Name') }}</th>
                                                    <th>{{ __('Designation') }}</th>
                                                    <th>{{ __('Image') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                    <th>{{ __('Action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse ($testimonials as $testimonial)
                                                    <tr>
                                                        <td>
                                                            <input type="checkbox" class="testimonial-select" name="testimonial_ids[]"
                                                                value="{{ $testimonial->id }}"
                                                                aria-label="{{ __('Select testimonial :id', ['id' => $testimonial->id]) }}">
                                                        </td>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>{{ $testimonial->name }}</td>
                                                        <td>
                                                            {{ $testimonial->designation }}
                                                            @if ($testimonial->isFromGoogle())
                                                                <br><span class="badge badge-info"><i class="fab fa-google"></i> {{ $testimonial->rating }}/5</span>
                                                            @endif
                                                        </td>
                                                        <td><img src="{{ asset($testimonial->image) }}" alt=""
                                                                class="rounded-circle my-2">
                                                        </td>
                                                        <td>
                                                            <input onchange="changeStatus({{ $testimonial->id }})"
                                                                id="status_toggle" type="checkbox"
                                                                {{ $testimonial->status ? 'checked' : '' }}
                                                                data-toggle="toggle" data-on="{{ __('Active') }}"
                                                                data-off="{{ __('Inactive') }}" data-onstyle="success"
                                                                data-offstyle="danger">
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('admin.testimonial.edit', ['testimonial' => $testimonial->id, 'code' => getSessionLanguage()]) }}"
                                                                class="btn btn-primary btn-sm"><i class="fa fa-edit"
                                                                    aria-hidden="true"></i></a>
                                                            <a href="javascript:;" data-toggle="modal"
                                                                data-target="#deleteModal" class="btn btn-danger btn-sm"
                                                                onclick="deleteData({{ $testimonial->id }})"><i
                                                                    class="fa fa-trash" aria-hidden="true"></i></a>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <x-empty-table :name="__('Testimonial')" route="admin.testimonial.create"
                                                        create="yes" :message="__('No data found!')" colspan="7">
                                                    </x-empty-table>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="float-right">
                                        {{ $testimonials->onEachSide(3)->onEachSide(3)->links() }}
                                    </div>
                                </form>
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
        "use strict";

        function deleteData(id) {
            $("#deleteForm").attr("action", "{{ url('/admin/testimonial/') }}" + "/" + id)
        }

        $(function () {
            const selectAll = $('#select-all-testimonials');
            const testimonialCheckboxes = $('.testimonial-select');
            const deleteButton = $('#testimonial-bulk-delete-button');

            function updateSelection() {
                const selectedCount = testimonialCheckboxes.filter(':checked').length;
                deleteButton.prop('disabled', selectedCount === 0);
                selectAll
                    .prop('checked', selectedCount === testimonialCheckboxes.length && selectedCount > 0)
                    .prop('indeterminate', selectedCount > 0 && selectedCount < testimonialCheckboxes.length);
            }

            selectAll.on('change', function () {
                testimonialCheckboxes.prop('checked', this.checked);
                updateSelection();
            });

            testimonialCheckboxes.on('change', updateSelection);

            $('#testimonial-bulk-delete-form').on('submit', function (event) {
                if (!testimonialCheckboxes.filter(':checked').length) {
                    event.preventDefault();
                    return;
                }

                if (!window.confirm(@json(__('Delete the selected testimonials? This action cannot be undone.')))) {
                    event.preventDefault();
                }
            });
        });

        function changeStatus(id) {
            var isDemo = "{{ env('PROJECT_MODE') ?? 1 }}"
            if (isDemo == 0) {
                toastr.error("{{ __('This Is Demo Version. You Can Not Change Anything') }}");
                return;
            }
            $.ajax({
                type: "put",
                data: {
                    _token: '{{ csrf_token() }}',
                },
                url: "{{ url('/admin/testimonial/status-update') }}" + "/" + id,
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                    } else {
                        toastr.warning(response.message);
                    }
                },
                error: function(xhr, status, err) {
                    console.log(err);
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value);
                    })
                }
            })
        }
    </script>
@endpush

@push('css')
    <style>
        .dd-custom-css {
            position: absolute;
            will-change: transform;
            top: 0px;
            left: 0px;
            transform: translate3d(0px, -131px, 0px);
        }

        .max-h-400 {
            min-height: 400px;
        }
    </style>
@endpush
