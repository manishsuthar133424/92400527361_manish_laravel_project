@extends('layouts.app')

@section('title', 'Student Report Card — School Exam Result Portal')

@section('content')
    <div class="page-header no-print">
        <div>
            <h1 class="page-title">Student Report Card</h1>
            <p class="page-desc">View consolidated subject-wise marks, aggregate percentage, and overall result for any student.</p>
        </div>
        <div class="header-actions">
            <a href="{{ route('results.index') }}" class="btn btn-secondary">&larr; All Results</a>
            @if ($reportCard !== null)
                <button type="button" class="btn btn-primary" onclick="window.print()">Print Report Card</button>
            @endif
        </div>
    </div>

    <section class="card no-print" style="margin-bottom: 1.25rem;">
        <div class="card-body">
            <form method="GET" action="{{ route('results.report-card') }}" class="filter-grid">
                <div class="form-group">
                    <label for="report-admission">Student / Admission Number</label>
                    <input
                        id="report-admission"
                        type="text"
                        name="admission_number"
                        value="{{ $admissionNumber }}"
                        placeholder="e.g. ADM-2026-101"
                        class="form-control"
                        required
                    >
                </div>

                @if ($reportCard !== null && count($reportCard['available_exams']) > 0)
                    <div class="form-group">
                        <label for="report-exam">Filter by Exam (Optional)</label>
                        <select id="report-exam" name="exam_name" class="form-control">
                            <option value="">All Exams</option>
                            @foreach ($reportCard['available_exams'] as $exam)
                                <option value="{{ $exam }}" @selected(strcasecmp($examName, $exam) === 0)>
                                    {{ $exam }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Load Report Card</button>
                </div>
            </form>
        </div>
    </section>

    @if ($admissionNumber !== '' && $reportCard === null)
        <div class="card">
            <div class="empty-state">
                <h3>No records found for "{{ $admissionNumber }}"</h3>
                <p>Check the admission number or record a new examination result for this student.</p>
                <a href="{{ route('results.create') }}" class="btn btn-primary" style="margin-top: 0.75rem;">
                    + Add Result Record
                </a>
            </div>
        </div>
    @elseif ($reportCard !== null)
        <section class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">
                        Report Card: {{ $reportCard['admission_number'] }}
                        @if (! empty($reportCard['student_name']))
                            &mdash; {{ $reportCard['student_name'] }}
                        @endif
                    </h2>
                    <div class="field-hint">
                        {{ $reportCard['class_name'] ?? 'Class N/A' }}
                        &middot;
                        {{ $reportCard['selected_exam'] ?? 'All Examinations' }}
                    </div>
                </div>
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span class="badge badge-grade" style="font-size: 0.92rem; padding: 0.35rem 0.85rem;">
                        Overall Grade {{ $reportCard['overall_grade'] }}
                    </span>
                    <span class="badge {{ $reportCard['overall_result'] === 'Pass' ? 'badge-pass' : 'badge-fail' }}" style="font-size: 0.92rem; padding: 0.35rem 0.85rem;">
                        {{ $reportCard['overall_result'] }}
                    </span>
                </div>
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Subject</th>
                            <th>Exam Name</th>
                            <th>Exam Date</th>
                            <th>Marks Obtained</th>
                            <th>Maximum Marks</th>
                            <th>Percentage</th>
                            <th>Grade</th>
                            <th>Result</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($reportCard['records'] as $item)
                            <tr>
                                <td><strong>{{ $item['subject'] }}</strong></td>
                                <td>{{ $item['exam_name'] }}</td>
                                <td>{{ $item['exam_date'] }}</td>
                                <td>{{ rtrim(rtrim(number_format((float) $item['marks_obtained'], 2, '.', ''), '0'), '.') }}</td>
                                <td>{{ rtrim(rtrim(number_format((float) $item['maximum_marks'], 2, '.', ''), '0'), '.') }}</td>
                                <td>{{ number_format((float) $item['percentage'], 2) }}%</td>
                                <td><span class="badge badge-grade">{{ $item['grade'] }}</span></td>
                                <td>
                                    <span class="badge {{ $item['result'] === 'Pass' ? 'badge-pass' : 'badge-fail' }}">
                                        {{ $item['result'] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr style="background: var(--surface-muted); font-weight: 700;">
                            <td colspan="3">Grand Total ({{ count($reportCard['records']) }} subject record(s))</td>
                            <td>{{ rtrim(rtrim(number_format((float) $reportCard['total_marks_obtained'], 2, '.', ''), '0'), '.') }}</td>
                            <td>{{ rtrim(rtrim(number_format((float) $reportCard['total_maximum_marks'], 2, '.', ''), '0'), '.') }}</td>
                            <td>{{ number_format((float) $reportCard['overall_percentage'], 2) }}%</td>
                            <td><span class="badge badge-grade">{{ $reportCard['overall_grade'] }}</span></td>
                            <td>
                                <span class="badge {{ $reportCard['overall_result'] === 'Pass' ? 'badge-pass' : 'badge-fail' }}">
                                    {{ $reportCard['overall_result'] }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </section>
    @endif
@endsection
