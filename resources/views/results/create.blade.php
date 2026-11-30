@extends('layouts.app')

@section('title', 'Add Exam Result — School Exam Result Portal')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Add Examination Result</h1>
            <p class="page-desc">Enter student marks and exam details. Percentage, grade, and Pass/Fail are calculated automatically.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('results.index') }}" class="btn btn-secondary">&larr; Back to Results</a>
        </div>
    </div>

    @include('results._form', [
        'formTitle' => 'New Result Record',
        'formAction' => route('results.store'),
        'httpMethod' => 'POST',
        'submitLabel' => 'Save Result Record',
        'record' => [],
    ])
@endsection
