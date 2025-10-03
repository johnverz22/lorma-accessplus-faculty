@extends('layouts.app')

@section('title', 'Term Grades - ' . $subject->subject_code)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Term-Based Grading</h4>
                        <small class="text-muted">
                            {{ $subject->subject_code }} - {{ $subject->subject_name }} 
                            ({{ $subject->section }})
                        </small>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('grades.matrix', $subject) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-table"></i> Full Matrix
                        </a>
                        <a href="{{ route('grades.sync.index', $subject) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-sync-alt"></i> Grade Sync
                        </a>
                        <a href="{{ route('subjects.show', $subject) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Subject
                        </a>
                    </div>
                </div>

                <!-- Term Navigation Tabs -->
                <div class="card-body p-0">
                    <nav class="nav nav-tabs" id="termTabs" role="tablist">
                        @foreach(['prelim', 'midterm', 'finals'] as $termKey)
                            <a class="nav-item nav-link {{ $term === $termKey ? 'active' : '' }}" 
                               href="{{ route('grades.term', ['subject' => $subject, 'term' => $termKey]) }}"
                               role="tab">
                                <span class="term-name">{{ config('grading.terms.' . $termKey) }}</span>
                                <span class="badge badge-{{ $termProgress[$termKey]['percentage'] == 100 ? 'success' : ($termProgress[$termKey]['percentage'] > 0 ? 'warning' : 'secondary') }} ml-2">
                                    {{ $termProgress[$termKey]['percentage'] }}%
                                </span>
                            </a>
                        @endforeach
                    </nav>

                    @if($subject->studentMappings->isEmpty())
                        <div class="alert alert-info m-3">
                            <i class="fas fa-info-circle"></i>
                            No students mapped for this subject. Please map students first.
                        </div>
                    @else
                        <!-- Term Content -->
                        <div class="tab-content p-3">
                            <div class="tab-pane fade show active">
                                <div class="row mb-3">
                                    <div class="col-md-8">
                                        <h5 class="mb-0">{{ config('grading.terms.' . $term) }} Grading</h5>
                                        <small class="text-muted">
                                            Progress: {{ $termProgress[$term]['students_with_grades'] }} of {{ $termProgress[$term]['total_students'] }} students completed
                                        </small>
                                    </div>
                                    <div class="col-md-4 text-right">
                                        <div class="progress" style="height: 20px;">
                                            <div class="progress-bar bg-{{ $termProgress[$term]['percentage'] == 100 ? 'success' : 'info' }}" 
                                                 role="progressbar" 
                                                 style="width: {{ $termProgress[$term]['percentage'] }}%"
                                                 aria-valuenow="{{ $termProgress[$term]['percentage'] }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                                {{ $termProgress[$term]['percentage'] }}%
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Activities and Exam Scores Table -->
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm term-grades-table">
                                        <thead class="thead-dark">
                                            <tr>
                                                <th rowspan="2" class="student-name-column">Student Name</th>
                                                @if($lectureActivities->isNotEmpty())
                                                    <th colspan="{{ $lectureActivities->count() }}" class="text-center lecture-header">
                                                        Lecture Activities
                                                    </th>
                                                @endif
                                                @if($labActivities->isNotEmpty() && $subject->hasLaboratory())
                                                    <th colspan="{{ $labActivities->count() }}" class="text-center lab-header">
                                                        Laboratory Activities
                                                    </th>
                                                @endif
                                                <th rowspan="2" class="class-standing-column">Class Standing</th>
                                                <th rowspan="2" class="exam-score-column">Exam Score</th>
                                                <th rowspan="2" class="exam-grade-column">Exam Grade</th>
                                                <th rowspan="2" class="term-grade-column">{{ config('grading.terms.' . $term) }} Grade</th>
                                            </tr>
                                            <tr>
                                                @foreach($lectureActivities as $activity)
                                                    <th class="activity-header lecture-activity" title="{{ $activity->name }}">
                                                        <div class="activity-name">{{ Str::limit($activity->name, 12) }}</div>
                                                        <div class="activity-max-score">/{{ $activity->max_score }}</div>
                                                    </th>
                                                @endforeach
                                                @if($subject->hasLaboratory())
                                                    @foreach($labActivities as $activity)
                                                        <th class="activity-header lab-activity" title="{{ $activity->name }}">
                                                            <div class="activity-name">{{ Str::limit($activity->name, 12) }}</div>
                                                            <div class="activity-max-score">/{{ $activity->max_score }}</div>
                                                        </th>
                                                    @endforeach
                                                @endif
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($subject->studentMappings as $studentMapping)
                                                @php
                                                    $termGrade = $termGrades[$studentMapping->id] ?? null;
                                                @endphp
                                                <tr>
                                                    <td class="student-name-cell">
                                                        <div class="student-name">{{ $studentMapping->student_name }}</div>
                                                        <div class="student-email text-muted small">{{ $studentMapping->student_email }}</div>
                                                    </td>
                                                    
                                                    <!-- Lecture Activities -->
                                                    @foreach($lectureActivities as $activity)
                                                        @php
                                                            $gradeRecord = $gradeMatrix[$studentMapping->id][$activity->id] ?? null;
                                                        @endphp
                                                        <td class="grade-cell lecture-cell">
                                                            <input 
                                                                type="number" 
                                                                class="form-control form-control-sm grade-input"
                                                                data-student-mapping-id="{{ $studentMapping->id }}"
                                                                data-activity-id="{{ $activity->id }}"
                                                                data-max-score="{{ $activity->max_score }}"
                                                                value="{{ $gradeRecord?->score }}"
                                                                min="0"
                                                                max="{{ $activity->max_score }}"
                                                                step="0.01"
                                                                placeholder="0"
                                                            >
                                                            @if($gradeRecord?->percentage)
                                                                <div class="percentage-display">{{ number_format($gradeRecord->percentage, 1) }}%</div>
                                                            @endif
                                                        </td>
                                                    @endforeach
                                                    
                                                    <!-- Laboratory Activities -->
                                                    @if($subject->hasLaboratory())
                                                        @foreach($labActivities as $activity)
                                                            @php
                                                                $gradeRecord = $gradeMatrix[$studentMapping->id][$activity->id] ?? null;
                                                            @endphp
                                                            <td class="grade-cell lab-cell">
                                                                <input 
                                                                    type="number" 
                                                                    class="form-control form-control-sm grade-input"
                                                                    data-student-mapping-id="{{ $studentMapping->id }}"
                                                                    data-activity-id="{{ $activity->id }}"
                                                                    data-max-score="{{ $activity->max_score }}"
                                                                    value="{{ $gradeRecord?->score }}"
                                                                    min="0"
                                                                    max="{{ $activity->max_score }}"
                                                                    step="0.01"
                                                                    placeholder="0"
                                                                >
                                                                @if($gradeRecord?->percentage)
                                                                    <div class="percentage-display">{{ number_format($gradeRecord->percentage, 1) }}%</div>
                                                                @endif
                                                            </td>
                                                        @endforeach
                                                    @endif
                                                    
                                                    <!-- Class Standing (Auto-calculated) -->
                                                    <td class="class-standing-cell">
                                                        <div class="computed-grade" data-student-mapping-id="{{ $studentMapping->id }}">
                                                            {{ $termGrade?->class_standing ? number_format($termGrade->class_standing, 2) : '-' }}
                                                        </div>
                                                    </td>
                                                    
                                                    <!-- Exam Score (Manual Input) -->
                                                    <td class="exam-score-cell">
                                                        <input 
                                                            type="number" 
                                                            class="form-control form-control-sm exam-score-input"
                                                            data-student-mapping-id="{{ $studentMapping->id }}"
                                                            data-subject-id="{{ $subject->id }}"
                                                            data-term="{{ $term }}"
                                                            value="{{ $termGrade?->exam_score }}"
                                                            min="0"
                                                            max="100"
                                                            step="0.01"
                                                            placeholder="0"
                                                        >
                                                    </td>
                                                    
                                                    <!-- Exam Grade (Auto-calculated) -->
                                                    <td class="exam-grade-cell">
                                                        <div class="computed-grade">
                                                            {{ $termGrade?->exam_grade ? number_format($termGrade->exam_grade, 2) : '-' }}
                                                        </div>
                                                    </td>
                                                    
                                                    <!-- Term Grade (Auto-calculated) -->
                                                    <td class="term-grade-cell">
                                                        <div class="computed-grade term-grade-value">
                                                            {{ $termGrade?->term_grade ? number_format($termGrade->term_grade, 2) : '-' }}
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                @if($lectureActivities->isEmpty() && $labActivities->isEmpty())
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        No activities created for {{ config('grading.terms.' . $term) }} term. Please add activities first.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading overlay -->
<div id="loading-overlay" class="loading-overlay" style="display: none;">
    <div class="spinner-border text-primary" role="status">
        <span class="sr-only">Saving...</span>
    </div>
</div>
@endsection

@push('styles')
<style>
.term-grades-table {
    font-size: 0.875rem;
}

.student-name-column {
    min-width: 180px;
    width: 180px;
    background-color: #f8f9fa;
}

.class-standing-column,
.exam-score-column,
.exam-grade-column,
.term-grade-column {
    min-width: 100px;
    width: 100px;
    text-align: center;
}

.nav-tabs .nav-link {
    border-bottom: 3px solid transparent;
}

.nav-tabs .nav-link.active {
    border-bottom-color: #007bff;
    font-weight: 600;
}

.term-name {
    font-size: 0.9rem;
}

.lecture-header {
    background-color: #e3f2fd;
    color: #1976d2;
}

.lab-header {
    background-color: #f3e5f5;
    color: #7b1fa2;
}

.activity-header {
    min-width: 80px;
    width: 80px;
    text-align: center;
    padding: 4px;
    font-size: 0.7rem;
}

.lecture-activity {
    background-color: #e8f4fd;
    border-left: 3px solid #2196f3;
}

.lab-activity {
    background-color: #fce4ec;
    border-left: 3px solid #e91e63;
}

.activity-name {
    font-weight: bold;
    line-height: 1.2;
}

.activity-max-score {
    font-size: 0.65rem;
    color: #666;
    margin-top: 2px;
}

.student-name-cell {
    background-color: #f8f9fa;
    padding: 8px;
}

.student-name {
    font-weight: 500;
    font-size: 0.85rem;
}

.student-email {
    font-size: 0.7rem;
    margin-top: 2px;
}

.grade-cell {
    padding: 4px;
    text-align: center;
    vertical-align: middle;
    position: relative;
}

.lecture-cell {
    background-color: #fafbfc;
}

.lab-cell {
    background-color: #fdf7f8;
}

.class-standing-cell,
.exam-grade-cell,
.term-grade-cell {
    background-color: #f0f8ff;
    text-align: center;
    vertical-align: middle;
}

.exam-score-cell {
    background-color: #fff8dc;
    text-align: center;
    vertical-align: middle;
}

.grade-input,
.exam-score-input {
    width: 70px;
    text-align: center;
    border: 1px solid #ddd;
    padding: 2px 4px;
    font-size: 0.75rem;
}

.grade-input:focus,
.exam-score-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
}

.grade-input.saving,
.exam-score-input.saving {
    background-color: #fff3cd;
    border-color: #ffc107;
}

.grade-input.saved,
.exam-score-input.saved {
    background-color: #d4edda;
    border-color: #28a745;
}

.grade-input.error,
.exam-score-input.error {
    background-color: #f8d7da;
    border-color: #dc3545;
}

.computed-grade {
    font-weight: 600;
    color: #495057;
    padding: 4px;
}

.term-grade-value {
    color: #28a745;
    font-size: 0.9rem;
}

.percentage-display {
    font-size: 0.65rem;
    color: #666;
    margin-top: 2px;
    font-weight: 500;
}

.loading-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}

/* Progress bar styling */
.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
    font-size: 0.75rem;
    font-weight: 600;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .student-name-column {
        min-width: 150px;
        width: 150px;
    }
    
    .activity-header {
        min-width: 60px;
        width: 60px;
    }
    
    .grade-input,
    .exam-score-input {
        width: 50px;
        font-size: 0.7rem;
    }
    
    .class-standing-column,
    .exam-score-column,
    .exam-grade-column,
    .term-grade-column {
        min-width: 80px;
        width: 80px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gradeInputs = document.querySelectorAll('.grade-input');
    const examScoreInputs = document.querySelectorAll('.exam-score-input');
    const loadingOverlay = document.getElementById('loading-overlay');
    let saveTimeout;

    // Handle activity grade inputs
    gradeInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            
            // Add saving state
            this.classList.remove('saved', 'error');
            this.classList.add('saving');
            
            // Debounce the save operation
            saveTimeout = setTimeout(() => {
                saveGrade(this);
            }, 1000);
        });

        input.addEventListener('blur', function() {
            clearTimeout(saveTimeout);
            if (this.classList.contains('saving')) {
                saveGrade(this);
            }
        });
    });

    // Handle exam score inputs
    examScoreInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(saveTimeout);
            
            // Add saving state
            this.classList.remove('saved', 'error');
            this.classList.add('saving');
            
            // Debounce the save operation
            saveTimeout = setTimeout(() => {
                saveExamScore(this);
            }, 1000);
        });

        input.addEventListener('blur', function() {
            clearTimeout(saveTimeout);
            if (this.classList.contains('saving')) {
                saveExamScore(this);
            }
        });
    });

    function saveGrade(input) {
        const studentMappingId = input.dataset.studentMappingId;
        const activityId = input.dataset.activityId;
        const score = input.value || null;
        const maxScore = parseFloat(input.dataset.maxScore);

        // Validate score
        if (score !== null && parseFloat(score) > maxScore) {
            input.classList.remove('saving');
            input.classList.add('error');
            alert(`Score cannot exceed maximum score of ${maxScore}`);
            return;
        }

        // Show loading overlay for visual feedback
        loadingOverlay.style.display = 'flex';

        fetch('{{ route("grades.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                student_mapping_id: studentMappingId,
                activity_id: activityId,
                score: score
            })
        })
        .then(response => response.json())
        .then(data => {
            loadingOverlay.style.display = 'none';
            
            if (data.success) {
                input.classList.remove('saving', 'error');
                input.classList.add('saved');
                
                // Update percentage display
                const percentageDisplay = input.parentElement.querySelector('.percentage-display');
                if (data.grade_record.percentage !== null) {
                    if (percentageDisplay) {
                        percentageDisplay.textContent = data.grade_record.percentage.toFixed(1) + '%';
                    } else {
                        const newPercentageDisplay = document.createElement('div');
                        newPercentageDisplay.className = 'percentage-display';
                        newPercentageDisplay.textContent = data.grade_record.percentage.toFixed(1) + '%';
                        input.parentElement.appendChild(newPercentageDisplay);
                    }
                } else if (percentageDisplay) {
                    percentageDisplay.remove();
                }
                
                // Recalculate class standing for this student
                recalculateClassStanding(studentMappingId);
                
                // Remove saved state after 2 seconds
                setTimeout(() => {
                    input.classList.remove('saved');
                }, 2000);
            } else {
                input.classList.remove('saving');
                input.classList.add('error');
                alert(data.error || 'Failed to save grade');
            }
        })
        .catch(error => {
            loadingOverlay.style.display = 'none';
            input.classList.remove('saving');
            input.classList.add('error');
            console.error('Error saving grade:', error);
            alert('Failed to save grade. Please try again.');
        });
    }

    function saveExamScore(input) {
        const studentMappingId = input.dataset.studentMappingId;
        const subjectId = input.dataset.subjectId;
        const term = input.dataset.term;
        const examScore = input.value || null;

        // Validate exam score
        if (examScore !== null && (parseFloat(examScore) < 0 || parseFloat(examScore) > 100)) {
            input.classList.remove('saving');
            input.classList.add('error');
            alert('Exam score must be between 0 and 100');
            return;
        }

        // Show loading overlay for visual feedback
        loadingOverlay.style.display = 'flex';

        fetch('{{ route("grades.update-exam-score") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                student_mapping_id: studentMappingId,
                subject_id: subjectId,
                term: term,
                exam_score: examScore
            })
        })
        .then(response => response.json())
        .then(data => {
            loadingOverlay.style.display = 'none';
            
            if (data.success) {
                input.classList.remove('saving', 'error');
                input.classList.add('saved');
                
                // Update computed grades in the same row
                const row = input.closest('tr');
                const examGradeCell = row.querySelector('.exam-grade-cell .computed-grade');
                const termGradeCell = row.querySelector('.term-grade-cell .computed-grade');
                
                if (data.term_grade.exam_grade !== null) {
                    examGradeCell.textContent = data.term_grade.exam_grade.toFixed(2);
                } else {
                    examGradeCell.textContent = '-';
                }
                
                if (data.term_grade.term_grade !== null) {
                    termGradeCell.textContent = data.term_grade.term_grade.toFixed(2);
                } else {
                    termGradeCell.textContent = '-';
                }
                
                // Remove saved state after 2 seconds
                setTimeout(() => {
                    input.classList.remove('saved');
                }, 2000);
            } else {
                input.classList.remove('saving');
                input.classList.add('error');
                alert(data.error || 'Failed to save exam score');
            }
        })
        .catch(error => {
            loadingOverlay.style.display = 'none';
            input.classList.remove('saving');
            input.classList.add('error');
            console.error('Error saving exam score:', error);
            alert('Failed to save exam score. Please try again.');
        });
    }

    function recalculateClassStanding(studentMappingId) {
        // This would typically trigger a recalculation of class standing
        // For now, we'll just refresh the page section or make an API call
        // Implementation depends on the specific requirements
        console.log('Recalculating class standing for student:', studentMappingId);
    }
});
</script>
@endpush