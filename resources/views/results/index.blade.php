@extends('layouts.app')

@section('title', 'Exam Results — School Exam Result Portal')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Examination Results</h1>
            <p class="page-desc">Record, filter, update, and verify student marks across classes, subjects, and exams.</p>
        </div>
        <div class="header-actions no-print">
            <a href="{{ route('results.export', array_filter($filters)) }}" class="btn btn-secondary">
                Export CSV
            </a>
            <a href="{{ route('results.create') }}" class="btn btn-primary">
                + Add Result Record
            </a>
        </div>
    </div>

    <section class="kpi-grid" aria-label="Summary statistics">
        <div class="kpi-card">
            <div class="kpi-label">Matching Records</div>
            <div class="kpi-value">{{ $summary['total_records'] }}</div>
            <div class="kpi-meta">{{ $summary['unique_students'] }} unique student(s)</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Pass Rate</div>
            <div class="kpi-value">{{ number_format($summary['pass_rate'], 1) }}%</div>
            <div class="kpi-meta">{{ $summary['passed_count'] }} passed &middot; {{ $summary['failed_count'] }} failed</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Average Percentage</div>
            <div class="kpi-value">{{ number_format($summary['average_percentage'], 2) }}%</div>
            <div class="kpi-meta">Across displayed records</div>
        </div>
        <div class="kpi-card">
            <div class="kpi-label">Highest Score</div>
            <div class="kpi-value">{{ number_format($summary['highest_percentage'], 2) }}%</div>
            <div class="kpi-meta">Passing threshold: {{ config('results.pass_percentage', 33) }}%</div>
        </div>
    </section>

    <section class="card no-print" style="margin-bottom: 1.25rem;">
        <div class="card-header">
            <h2 class="card-title">Filter Results</h2>
            @if ($hasActiveFilters)
                <a href="{{ route('results.index') }}" class="btn btn-sm btn-secondary">Reset Filters</a>
            @endif
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('results.index') }}" class="filter-grid">
                <div class="form-group">
                    <label for="filter-student">Student / Admission No.</label>
                    <input
                        id="filter-student"
                        type="text"
                        name="student"
                        value="{{ $filters['student'] }}"
                        placeholder="e.g. ADM-2026-101 or Aarav"
                        class="form-control"
                    >
                </div>

                <div class="form-group">
                    <label for="filter-class">Class</label>
                    <select id="filter-class" name="class_name" class="form-control">
                        <option value="">All Classes</option>
                        @foreach ($options['classes'] as $className)
                            <option value="{{ $className }}" @selected(strcasecmp($filters['class_name'], $className) === 0)>
                                {{ $className }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter-subject">Subject</label>
                    <select id="filter-subject" name="subject" class="form-control">
                        <option value="">All Subjects</option>
                        @foreach ($options['subjects'] as $subject)
                            <option value="{{ $subject }}" @selected(strcasecmp($filters['subject'], $subject) === 0)>
                                {{ $subject }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter-exam">Exam Name</label>
                    <select id="filter-exam" name="exam_name" class="form-control">
                        <option value="">All Exams</option>
                        @foreach ($options['exams'] as $examName)
                            <option value="{{ $examName }}" @selected(strcasecmp($filters['exam_name'], $examName) === 0)>
                                {{ $examName }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="filter-result">Status</label>
                    <select id="filter-result" name="result" class="form-control">
                        <option value="">Pass &amp; Fail</option>
                        <option value="Pass" @selected(strcasecmp($filters['result'], 'Pass') === 0)>Pass Only</option>
                        <option value="Fail" @selected(strcasecmp($filters['result'], 'Fail') === 0)>Fail Only</option>
                    </select>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Apply Filters</button>
                </div>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Result Records ({{ count($records) }})</h2>
            <span class="badge badge-neutral">Sorted by latest exam date</span>
        </div>

        @if ($records === [])
            <div class="empty-state">
                <h3>No examination results found</h3>
                <p>
                    @if ($hasActiveFilters)
                        No records matched your current filter criteria. Try clearing the filters or adding a new record.
                    @else
                        Start by adding your first student examination result record.
                    @endif
                </p>
                <div style="margin-top: 1rem;">
                    @if ($hasActiveFilters)
                        <a href="{{ route('results.index') }}" class="btn btn-secondary">Clear Filters</a>
                    @endif
                    <a href="{{ route('results.create') }}" class="btn btn-primary">+ Add Result Record</a>
                </div>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Student / Admission No.</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Exam Name &amp; Date</th>
                            <th>Marks</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Result</th>
                            <th class="no-print">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($records as $record)
                            <tr>
                                <td>
                                    <a
                                        href="{{ route('results.report-card', ['admission_number' => $record['admission_number']]) }}"
                                        title="View student report card"
                                        style="font-weight: 700;"
                                    >
                                        {{ $record['admission_number'] }}
                                    </a>
                                    @if (! empty($record['student_name']))
                                        <div style="font-size: 0.84rem; color: var(--text-muted);">{{ $record['student_name'] }}</div>
                                    @endif
                                </td>
                                <td>{{ $record['class_name'] }}</td>
                                <td><strong>{{ $record['subject'] }}</strong></td>
                                <td>
                                    <div>{{ $record['exam_name'] }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-subtle);">{{ $record['exam_date'] }}</div>
                                </td>
                                <td>
                                    <strong>{{ rtrim(rtrim(number_format((float) $record['marks_obtained'], 2, '.', ''), '0'), '.') }}</strong>
                                    <span style="color: var(--text-subtle);">
                                        / {{ rtrim(rtrim(number_format((float) $record['maximum_marks'], 2, '.', ''), '0'), '.') }}
                                    </span>
                                </td>
                                <td>
                                    <div style="font-weight: 700;">{{ number_format((float) $record['percentage'], 2) }}%</div>
                                    <div class="progress-track">
                                        <div
                                            class="progress-fill {{ $record['result'] === 'Fail' ? 'is-fail' : '' }}"
                                            style="width: {{ min(100, max(0, (float) $record['percentage'])) }}%;"
                                        ></div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-grade">{{ $record['grade'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $record['result'] === 'Pass' ? 'badge-pass' : 'badge-fail' }}">
                                        {{ $record['result'] }}
                                    </span>
                                </td>
                                <td class="no-print">
                                    <div class="actions-cell">
                                        <a href="{{ route('results.show', $record['id']) }}" class="btn btn-sm btn-secondary">View</a>
                                        <a href="{{ route('results.edit', $record['id']) }}" class="btn btn-sm btn-secondary">Edit</a>
                                        <form
                                            method="POST"
                                            action="{{ route('results.destroy', $record['id']) }}"
                                            onsubmit="return confirm('Delete result for {{ addslashes($record['admission_number']) }} ({{ addslashes($record['subject']) }})?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
