@extends('layouts.app')

@section('title', 'Grade Matrix - ' . $subject->subject_code)

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-0">Grade Matrix</h4>
                        <small class="text-muted">
                            {{ $subject->subject_code }} - {{ $subject->subject_name }} 
                            ({{ $subject->section }})
                        </small>
                    </div>
                    <div class="btn-group">
                        <a href="{{ route('grades.term', $subject) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-calendar-alt"></i> Term Grades
                        </a>
                        <a href="{{ route('grades.sync.index', $subject) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-sync-alt"></i> Grade Sync
                        </a>
                        <a href="{{ route('subjects.show', $subject) }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Subject
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($subject->studentMappings->isEmpty())
                        <div class="alert alert-info m-3">
                            <i class="fas fa-info-circle"></i>
                            No students mapped for this subject. Please map students first.
                        </div>
                    @elseif($subject->activities->isEmpty())
                        <div class="alert alert-info m-3">
                            <i class="fas fa-info-circle"></i>
                            No activities created for this subject. Please add activities first.
                        </div>
                    @else
                        <!-- Grade Matrix Table -->
                        <div class="table-responsive" style="max-height: 80vh;">
                            <table class="table table-bordered table-sm grade-matrix-table">
                                <thead class="thead-dark sticky-top">
                                    <tr>
                                        <th class="student-name-column sticky-left">Student Name</th>
                                        @foreach(['prelim', 'midterm', 'finals'] as $term)
                                            @if(isset($activitiesByTerm[$term]))
                                                @php
                                                    $termActivities = $activitiesByTerm[$term];
                                                    $lectureActivities = $termActivities->where('type', 'lecture');
                                                    $labActivities = $termActivities->where('type', 'lab');
                                                @endphp
                                                
                                                @if($lectureActivities->isNotEmpty())
                                                    <th colspan="{{ $lectureActivities->count() }}" class="term-header lecture-header">
                                                        {{ ucfirst($term) }} - Lecture
                                                    </th>
                                                @endif
                                                
                                                @if($labActivities->isNotEmpty() && $subject->hasLaboratory())
                                                    <th colspan="{{ $labActivities->count() }}" class="term-header lab-header">
                                                        {{ ucfirst($term) }} - Laboratory
                                                    </th>
                                                @endif
                                            @endif
                                        @endforeach
                                    </tr>
                                    <tr>
                                        <th class="student-name-column sticky-left">Email</th>
                                        @foreach(['prelim', 'midterm', 'finals'] as $term)
                                            @if(isset($activitiesByTerm[$term]))
                                                @php
                                                    $termActivities = $activitiesByTerm[$term];
                                                    $lectureActivities = $termActivities->where('type', 'lecture');
                                                    $labActivities = $termActivities->where('type', 'lab');
                                                @endphp
                                                
                                                @foreach($lectureActivities as $activity)
                                                    <th class="activity-header lecture-activity" title="{{ $activity->name }}">
                                                        <div class="activity-name">{{ Str::limit($activity->name, 15) }}</div>
                                                        <div class="activity-max-score">/{{ $activity->max_score }}</div>
                                                    </th>
                                                @endforeach
                                                
                                                @if($subject->hasLaboratory())
                                                    @foreach($labActivities as $activity)
                                                        <th class="activity-header lab-activity" title="{{ $activity->name }}">
                                                            <div class="activity-name">{{ Str::limit($activity->name, 15) }}</div>
                                                            <div class="activity-max-score">/{{ $activity->max_score }}</div>
                                                        </th>
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($subject->studentMappings as $studentMapping)
                                        <tr>
                                            <td class="student-name-cell sticky-left">
                                                <div class="student-name">{{ $studentMapping->student_name }}</div>
                                                <div class="student-email text-muted small">{{ $studentMapping->student_email }}</div>
                                            </td>
                                            @foreach(['prelim', 'midterm', 'finals'] as $term)
                                                @if(isset($activitiesByTerm[$term]))
                                                    @php
                                                        $termActivities = $activitiesByTerm[$term];
                                                        $lectureActivities = $termActivities->where('type', 'lecture');
                                                        $labActivities = $termActivities->where('type', 'lab');
                                                    @endphp
                                                    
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
                                                @endif
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
.grade-matrix-table {
    font-size: 0.875rem;
}

.student-name-column {
    min-width: 200px;
    width: 200px;
    background-color: #f8f9fa;
}

.sticky-left {
    position: sticky;
    left: 0;
    z-index: 10;
    background-color: #f8f9fa;
}

.sticky-top {
    position: sticky;
    top: 0;
    z-index: 20;
}

.term-header {
    text-align: center;
    font-weight: bold;
    font-size: 0.75rem;
    padding: 4px 8px;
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

.grade-input {
    width: 70px;
    text-align: center;
    border: 1px solid #ddd;
    padding: 2px 4px;
    font-size: 0.75rem;
}

.grade-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 0 0.1rem rgba(0, 123, 255, 0.25);
}

.grade-input.saving {
    background-color: #fff3cd;
    border-color: #ffc107;
}

.grade-input.saved {
    background-color: #d4edda;
    border-color: #28a745;
}

.grade-input.error {
    background-color: #f8d7da;
    border-color: #dc3545;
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
    
    .grade-input {
        width: 50px;
        font-size: 0.7rem;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const gradeInputs = document.querySelectorAll('.grade-input');
    const loadingOverlay = document.getElementById('loading-overlay');
    let saveTimeout;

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
});
</script>
@endpush