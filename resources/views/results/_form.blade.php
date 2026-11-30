@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <div>
            <strong>Please fix the following validation issues:</strong>
            <ul style="margin: 0.4rem 0 0 1.2rem; padding: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="split-layout">
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">{{ $formTitle }}</h2>
            <span class="field-hint">Fields marked with <span class="required-mark">*</span> are required</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ $formAction }}" id="result-form">
                @csrf
                @if ($httpMethod !== 'POST')
                    @method($httpMethod)
                @endif

                <div class="form-grid">
                    <div class="form-group">
                        <label for="admission_number">
                            Student / Admission Number <span class="required-mark">*</span>
                        </label>
                        <input
                            id="admission_number"
                            type="text"
                            name="admission_number"
                            value="{{ old('admission_number', $record['admission_number'] ?? '') }}"
                            placeholder="e.g. ADM-2026-105"
                            class="form-control @error('admission_number') is-invalid @enderror"
                            required
                        >
                        @error('admission_number')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="student_name">Student Name (Optional)</label>
                        <input
                            id="student_name"
                            type="text"
                            name="student_name"
                            value="{{ old('student_name', $record['student_name'] ?? '') }}"
                            placeholder="e.g. Kavya Nair"
                            class="form-control @error('student_name') is-invalid @enderror"
                        >
                        @error('student_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="class_name">Class <span class="required-mark">*</span></label>
                        <input
                            id="class_name"
                            type="text"
                            name="class_name"
                            list="class-suggestions"
                            value="{{ old('class_name', $record['class_name'] ?? '') }}"
                            placeholder="e.g. Class 10"
                            class="form-control @error('class_name') is-invalid @enderror"
                            required
                        >
                        <datalist id="class-suggestions">
                            @foreach ($suggestedClasses as $item)
                                <option value="{{ $item }}"></option>
                            @endforeach
                        </datalist>
                        @error('class_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="subject">Subject <span class="required-mark">*</span></label>
                        <input
                            id="subject"
                            type="text"
                            name="subject"
                            list="subject-suggestions"
                            value="{{ old('subject', $record['subject'] ?? '') }}"
                            placeholder="e.g. Mathematics"
                            class="form-control @error('subject') is-invalid @enderror"
                            required
                        >
                        <datalist id="subject-suggestions">
                            @foreach ($suggestedSubjects as $item)
                                <option value="{{ $item }}"></option>
                            @endforeach
                        </datalist>
                        @error('subject')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="exam_name">Exam Name <span class="required-mark">*</span></label>
                        <input
                            id="exam_name"
                            type="text"
                            name="exam_name"
                            list="exam-suggestions"
                            value="{{ old('exam_name', $record['exam_name'] ?? '') }}"
                            placeholder="e.g. Mid-Term Examination"
                            class="form-control @error('exam_name') is-invalid @enderror"
                            required
                        >
                        <datalist id="exam-suggestions">
                            @foreach ($suggestedExams as $item)
                                <option value="{{ $item }}"></option>
                            @endforeach
                        </datalist>
                        @error('exam_name')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="exam_date">Exam Date <span class="required-mark">*</span></label>
                        <input
                            id="exam_date"
                            type="date"
                            name="exam_date"
                            value="{{ old('exam_date', $record['exam_date'] ?? now()->format('Y-m-d')) }}"
                            class="form-control @error('exam_date') is-invalid @enderror"
                            required
                        >
                        @error('exam_date')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="marks_obtained">
                            Marks Obtained <span class="required-mark">*</span>
                        </label>
                        <input
                            id="marks_obtained"
                            type="number"
                            step="0.01"
                            min="0"
                            name="marks_obtained"
                            value="{{ old('marks_obtained', $record['marks_obtained'] ?? '') }}"
                            placeholder="e.g. 84"
                            class="form-control @error('marks_obtained') is-invalid @enderror"
                            required
                        >
                        <span class="field-hint">Must be between 0 and Maximum Marks.</span>
                        @error('marks_obtained')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="maximum_marks">
                            Maximum Marks <span class="required-mark">*</span>
                        </label>
                        <input
                            id="maximum_marks"
                            type="number"
                            step="0.01"
                            min="1"
                            max="10000"
                            name="maximum_marks"
                            value="{{ old('maximum_marks', $record['maximum_marks'] ?? '100') }}"
                            placeholder="e.g. 100"
                            class="form-control @error('maximum_marks') is-invalid @enderror"
                            required
                        >
                        <span class="field-hint">Must be greater than 0 (up to 10,000).</span>
                        @error('maximum_marks')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group form-group-full">
                        <label for="remarks">Teacher Remarks (Optional)</label>
                        <textarea
                            id="remarks"
                            name="remarks"
                            rows="2"
                            placeholder="Optional note on student performance..."
                            class="form-control @error('remarks') is-invalid @enderror"
                        >{{ old('remarks', $record['remarks'] ?? '') }}</textarea>
                        @error('remarks')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 0.75rem; margin-top: 1.5rem; flex-wrap: wrap;">
                    <button type="submit" class="btn btn-primary">{{ $submitLabel }}</button>
                    <a href="{{ route('results.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <aside style="display: flex; flex-direction: column; gap: 1rem;">
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Live Calculation Preview</h2>
            </div>
            <div class="card-body">
                <div class="preview-box">
                    <div class="preview-metric-row">
                        <span style="color: var(--text-muted); font-size: 0.88rem;">Percentage</span>
                        <strong id="preview-percentage" style="font-size: 1.1rem;">—</strong>
                    </div>
                    <div class="preview-metric-row">
                        <span style="color: var(--text-muted); font-size: 0.88rem;">Grade</span>
                        <span id="preview-grade" class="badge badge-neutral">—</span>
                    </div>
                    <div class="preview-metric-row">
                        <span style="color: var(--text-muted); font-size: 0.88rem;">Result Status</span>
                        <span id="preview-result" class="badge badge-neutral">—</span>
                    </div>
                </div>

                <div id="preview-warning" class="alert alert-danger" style="display: none; margin-top: 0.85rem; margin-bottom: 0;"></div>

                <p class="field-hint" style="margin: 0.85rem 0 0;">
                    Percentage, Grade, and Pass/Fail status are automatically computed and verified on the server (Pass &ge; {{ $passPercentage }}%).
                </p>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Grade Scale</h2>
            </div>
            <div class="card-body" style="padding: 0.75rem 1.1rem;">
                @foreach ($gradeScale as $tier)
                    <div class="preview-metric-row" style="padding: 0.4rem 0; font-size: 0.85rem;">
                        <span>
                            <span class="badge badge-grade" style="margin-right: 0.4rem;">{{ $tier['grade'] }}</span>
                            {{ $tier['label'] }}
                        </span>
                        <span style="color: var(--text-muted); font-weight: 600;">
                            @if ($tier['min'] > 0)
                                &ge; {{ $tier['min'] }}%
                            @else
                                &lt; {{ $passPercentage }}%
                            @endif
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </aside>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const obtainedInput = document.getElementById('marks_obtained');
    const maxInput = document.getElementById('maximum_marks');
    const pctEl = document.getElementById('preview-percentage');
    const gradeEl = document.getElementById('preview-grade');
    const resultEl = document.getElementById('preview-result');
    const warningEl = document.getElementById('preview-warning');
    const passThreshold = {{ json_encode((float) $passPercentage) }};
    const gradeScale = {{ json_encode($gradeScale) }};

    function determineGrade(percentage) {
        for (const tier of gradeScale) {
            if (percentage >= Number(tier.min)) {
                return tier.grade;
            }
        }
        return 'F';
    }

    function updatePreview() {
        const obtainedRaw = obtainedInput.value.trim();
        const maxRaw = maxInput.value.trim();

        warningEl.style.display = 'none';
        warningEl.textContent = '';

        if (obtainedRaw === '' || maxRaw === '') {
            pctEl.textContent = '—';
            gradeEl.textContent = '—';
            gradeEl.className = 'badge badge-neutral';
            resultEl.textContent = '—';
            resultEl.className = 'badge badge-neutral';
            return;
        }

        const obtained = Number(obtainedRaw);
        const max = Number(maxRaw);

        if (Number.isNaN(obtained) || Number.isNaN(max) || max <= 0) {
            warningEl.textContent = 'Maximum marks must be greater than 0.';
            warningEl.style.display = 'block';
            pctEl.textContent = 'Invalid';
            return;
        }

        if (obtained < 0) {
            warningEl.textContent = 'Marks obtained cannot be negative.';
            warningEl.style.display = 'block';
            pctEl.textContent = 'Invalid';
            return;
        }

        if (obtained > max) {
            warningEl.textContent = 'Marks obtained (' + obtained + ') cannot exceed maximum marks (' + max + ').';
            warningEl.style.display = 'block';
            pctEl.textContent = 'Out of range';
            gradeEl.textContent = '—';
            gradeEl.className = 'badge badge-neutral';
            resultEl.textContent = '—';
            resultEl.className = 'badge badge-neutral';
            return;
        }

        const percentage = Math.round((obtained / max) * 10000) / 100;
        const grade = determineGrade(percentage);
        const isPass = percentage >= passThreshold;

        pctEl.textContent = percentage.toFixed(2) + '%';
        gradeEl.textContent = grade;
        gradeEl.className = 'badge badge-grade';
        resultEl.textContent = isPass ? 'Pass' : 'Fail';
        resultEl.className = 'badge ' + (isPass ? 'badge-pass' : 'badge-fail');
    }

    obtainedInput.addEventListener('input', updatePreview);
    maxInput.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
@endpush
