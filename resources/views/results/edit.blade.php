@extends('layouts.app')

@section('title', 'Edit Exam Result — School Exam Result Portal')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Update Examination Result</h1>
            <p class="page-desc">
                Editing record for <strong>{{ $record['admission_number'] }}</strong>
                @if (! empty($record['student_name']))
                    ({{ $record['student_name'] }})
                @endif
                &mdash; {{ $record['subject'] }}
            </p>
        </div>
        <div class="header-actions">
            <a href="{{ route('results.show', $record['id']) }}" class="btn btn-secondary">View Record</a>
            <a href="{{ route('results.index') }}" class="btn btn-secondary">&larr; Back to Results</a>
        </div>
    </div>

    @include('results._form', [
        'formTitle' => 'Edit Result Details',
        'formAction' => route('results.update', $record['id']),
        'httpMethod' => 'PUT',
        'submitLabel' => 'Update Result Record',
        'record' => $record,
    ])
@endsection
