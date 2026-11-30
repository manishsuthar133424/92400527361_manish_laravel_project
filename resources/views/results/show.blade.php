@extends('layouts.app')

@section('title', 'Result Details — ' . $record['admission_number'])

@section('content')
    <div class="page-header no-print">
        <div>
            <h1 class="page-title">Examination Result Details</h1>
            <p class="page-desc">Official subject mark record saved in JSON storage.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('results.index') }}" class="btn btn-secondary">&larr; All Results</a>
            <a href="{{ route('results.report-card', ['admission_number' => $record['admission_number']]) }}" class="btn btn-secondary">
                Student Report Card
            </a>
            <button type="button" class="btn btn-secondary" onclick="window.print()">Print Slip</button>
            <a href="{{ route('results.edit', $record['id']) }}" class="btn btn-primary">Edit Record</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div>
                <h2 class="card-title">
                    {{ $record['admission_number'] }}
                    @if (! empty($record['student_name']))
                        &mdash; {{ $record['student_name'] }}
                    @endif
                </h2>
                <div class="field-hint">{{ $record['class_name'] }} &middot; {{ $record['exam_name'] }}</div>
            </div>
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span class="badge badge-grade" style="font-size: 0.92rem; padding: 0.35rem 0.85rem;">
                    Grade {{ $record['grade'] }}
                </span>
                <span class="badge {{ $record['result'] === 'Pass' ? 'badge-pass' : 'badge-fail' }}" style="font-size: 0.92rem; padding: 0.35rem 0.85rem;">
                    {{ $record['result'] }}
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">Student / Admission No.</div>
                    <div class="detail-value">{{ $record['admission_number'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Student Name</div>
                    <div class="detail-value">{{ $record['student_name'] ?? 'Not specified' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Class</div>
                    <div class="detail-value">{{ $record['class_name'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Subject</div>
                    <div class="detail-value">{{ $record['subject'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Exam Name</div>
                    <div class="detail-value">{{ $record['exam_name'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Exam Date</div>
                    <div class="detail-value">{{ $record['exam_date'] }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Marks Obtained</div>
                    <div class="detail-value">
                        {{ rtrim(rtrim(number_format((float) $record['marks_obtained'], 2, '.', ''), '0'), '.') }}
                        /
                        {{ rtrim(rtrim(number_format((float) $record['maximum_marks'], 2, '.', ''), '0'), '.') }}
                    </div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Percentage</div>
                    <div class="detail-value">{{ number_format((float) $record['percentage'], 2) }}%</div>
                    <div class="progress-track" style="width: 100%; margin-top: 0.45rem;">
                        <div
                            class="progress-fill {{ $record['result'] === 'Fail' ? 'is-fail' : '' }}"
                            style="width: {{ min(100, max(0, (float) $record['percentage'])) }}%;"
                        ></div>
                    </div>
                </div>
            </div>

            @if (! empty($record['remarks']))
                <div class="detail-item" style="margin-top: 1rem;">
                    <div class="detail-label">Teacher Remarks</div>
                    <div style="margin-top: 0.3rem; color: var(--text);">{{ $record['remarks'] }}</div>
                </div>
            @endif

            <div style="margin-top: 1.25rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.75rem;">
                <span class="field-hint">
                    Record ID: <code>{{ $record['id'] }}</code> &middot; Last updated: {{ $record['updated_at'] }}
                </span>

                <form
                    method="POST"
                    action="{{ route('results.destroy', $record['id']) }}"
                    class="no-print"
                    onsubmit="return confirm('Are you sure you want to delete this result record?');"
                >
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Result Record</button>
                </form>
            </div>
        </div>
    </div>
@endsection
