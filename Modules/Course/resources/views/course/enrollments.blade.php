@extends('admin.master_layout')

@section('title')
    <title>{{ __('Students - :course', ['course' => $course->title]) }}</title>
@endsection

@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Enrolled Students') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active">
                        <a href="{{ route('admin.courses.index') }}">{{ __('Courses') }}</a>
                    </div>
                    <div class="breadcrumb-item">{{ $course->title }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4>{{ $course->title }}</h4>
                        <a href="{{ route('admin.courses.index') }}" class="btn btn-light">
                            <i class="fas fa-arrow-left"></i> {{ __('Back to Courses') }}
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            {{ __('Revoking access removes the student’s ability to learn this course but keeps payment and order history. It does not issue a refund. Once no students have active access, you can delete the course.') }}
                        </div>

                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('Student') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('Order') }}</th>
                                        <th>{{ __('Payment') }}</th>
                                        <th>{{ __('Access') }}</th>
                                        <th class="text-right">{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($enrollments as $enrollment)
                                        <tr>
                                            <td>{{ $enrollment->user?->name ?? __('Student account unavailable') }}</td>
                                            <td>{{ $enrollment->user?->email ?? '—' }}</td>
                                            <td>{{ $enrollment->order?->invoice_id ?? '—' }}</td>
                                            <td>
                                                @if ($enrollment->order)
                                                    {{ ucfirst($enrollment->order->payment_status ?? 'unknown') }}
                                                    @if ($enrollment->order->paid_amount !== null)
                                                        <br>
                                                        <small>
                                                            {{ $enrollment->order->payable_currency }}
                                                            {{ number_format((float) $enrollment->order->paid_amount, 2) }}
                                                        </small>
                                                    @endif
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td>
                                                @if ($enrollment->has_access)
                                                    <span class="badge badge-success">{{ __('Active') }}</span>
                                                @else
                                                    <span class="badge badge-secondary">{{ __('Revoked') }}</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                @if ($enrollment->has_access)
                                                    <form action="{{ route('admin.courses.enrollments.revoke', [$course->id, $enrollment->id]) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('{{ __('Revoke this student’s access? Payment history will be kept and no refund will be issued.') }}')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">
                                                            {{ __('Remove from Course') }}
                                                        </button>
                                                    </form>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                {{ __('No students have enrolled in this course.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="float-right">
                            {{ $enrollments->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection
