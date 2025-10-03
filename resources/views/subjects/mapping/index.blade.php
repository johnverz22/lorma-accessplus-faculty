@extends('layouts.admin')

@section('title', 'Subject Mapping')

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Subject Mapping</h1>
                <p class="text-gray-600">Map Google Classroom courses with School Database subjects</p>
            </div>
            <button id="createMappingBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-plus mr-2"></i>Create New Mapping
            </button>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                    <i class="fas fa-link text-white text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Total Mappings</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $stats['total_subjects'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                    <i class="fas fa-clock text-white text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Pending Students</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $stats['pending_mapping'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                    <i class="fas fa-check text-white text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Completed</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $stats['completed_mapping'] }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                    <i class="fas fa-users text-white text-sm"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-500">Student Mappings</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $stats['total_student_mappings'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Existing Mappings -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-semibold text-gray-900">Your Subject Mappings</h2>
        </div>
        
        <div class="p-6">
            @if($existingMappings->count() > 0)
                <div class="space-y-4">
                    @foreach($existingMappings as $mapping)
                        <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-1">
                                            <h3 class="text-lg font-medium text-gray-900">{{ $mapping->subject_name }}</h3>
                                            <p class="text-sm text-gray-600">{{ $mapping->section }} • {{ $mapping->academic_year }} - Semester {{ $mapping->semester }}</p>
                                        </div>
                                        
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-blue-600">{{ $mapping->student_mappings_count }}</div>
                                            <div class="text-xs text-gray-500">Students</div>
                                        </div>
                                        
                                        <div class="text-center">
                                            @if($mapping->mapping_status === 'completed')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <i class="fas fa-check mr-1"></i>Complete
                                                </span>
                                            @elseif($mapping->mapping_status === 'pending_student_mapping')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    <i class="fas fa-clock mr-1"></i>Pending
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i>Review
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <div class="mt-2 flex items-center space-x-4 text-sm text-gray-500">
                                        <span><i class="fab fa-google mr-1"></i>{{ $mapping->gcr_class_name }}</span>
                                        <span><i class="fas fa-database mr-1"></i>{{ $mapping->school_subject_code }}</span>
                                    </div>
                                </div>
                                
                                <div class="flex items-center space-x-2 ml-4">
                                    <a href="{{ route('subjects.show', $mapping) }}" 
                                       class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded text-sm">
                                        <i class="fas fa-eye mr-1"></i>View
                                    </a>
                                    
                                    <button onclick="deleteMapping({{ $mapping->id }})" 
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                        <i class="fas fa-trash mr-1"></i>Delete
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-link text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">No Subject Mappings Yet</h3>
                    <p class="text-gray-600 mb-4">Create your first mapping between Google Classroom and School Database subjects.</p>
                    <button onclick="document.getElementById('createMappingBtn').click()" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-plus mr-2"></i>Create First Mapping
                    </button>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Create Mapping Modal -->
<div id="createMappingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4 max-h-screen overflow-y-auto">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-semibold">Create Subject Mapping</h3>
            <button id="closeMappingModal" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <form id="createMappingForm">
            @csrf
            
            <!-- Academic Period -->
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Academic Year</label>
                    <input type="text" name="academic_year" value="{{ $currentAcademicYear }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Semester</label>
                    <select name="semester" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                        <option value="1" {{ $currentSemester == '1' ? 'selected' : '' }}>1st Semester</option>
                        <option value="2" {{ $currentSemester == '2' ? 'selected' : '' }}>2nd Semester</option>
                        <option value="3" {{ $currentSemester == '3' ? 'selected' : '' }}>Summer</option>
                    </select>
                </div>
            </div>
            
            <!-- Google Classroom Course -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Google Classroom Course</label>
                <select name="gcr_class_id" id="gcrCourseSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    <option value="">Select a Google Classroom course...</option>
                    @foreach($availableGcrCourses as $course)
                        <option value="{{ $course['id'] }}">{{ $course['name'] }}</option>
                    @endforeach
                </select>
            </div>
            
            <!-- School Database Subject -->
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">School Database Subject</label>
                <select name="school_subject_code" id="schoolSubjectSelect" class="w-full border border-gray-300 rounded-lg px-3 py-2" required>
                    <option value="">Select a school database subject...</option>
                    @foreach($availableSchoolSubjects as $subject)
                        <option value="{{ $subject['subject_code'] }}">
                            {{ $subject['subject_name'] }} ({{ $subject['subject_code'] }}) - {{ $subject['section'] ?? 'N/A' }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <!-- Notes -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Notes (Optional)</label>
                <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2" 
                          placeholder="Add any notes about this mapping..."></textarea>
            </div>
            
            <!-- Actions -->
            <div class="flex justify-end space-x-4">
                <button type="button" id="cancelMapping" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-link mr-2"></i>Create Mapping
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const createMappingBtn = document.getElementById('createMappingBtn');
    const createMappingModal = document.getElementById('createMappingModal');
    const closeMappingModal = document.getElementById('closeMappingModal');
    const cancelMapping = document.getElementById('cancelMapping');
    const createMappingForm = document.getElementById('createMappingForm');
    
    // Show modal
    createMappingBtn.addEventListener('click', function() {
        createMappingModal.classList.remove('hidden');
        createMappingModal.classList.add('flex');
    });
    
    // Hide modal
    function hideModal() {
        createMappingModal.classList.add('hidden');
        createMappingModal.classList.remove('flex');
    }
    
    closeMappingModal.addEventListener('click', hideModal);
    cancelMapping.addEventListener('click', hideModal);
    
    // Handle form submission
    createMappingForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating...';
        
        try {
            const response = await fetch('{{ route("subjects.mapping.store") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            
            const data = await response.json();
            
            if (data.success) {
                alert(data.message);
                hideModal();
                window.location.reload();
            } else {
                alert(data.message);
            }
        } catch (error) {
            alert('An error occurred while creating the mapping');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    });
    
    // Update school subjects when academic period changes
    const academicYearInput = document.querySelector('input[name="academic_year"]');
    const semesterSelect = document.querySelector('select[name="semester"]');
    const schoolSubjectSelect = document.getElementById('schoolSubjectSelect');
    
    async function updateSchoolSubjects() {
        const academicYear = academicYearInput.value;
        const semester = semesterSelect.value;
        
        if (!academicYear || !semester) return;
        
        try {
            const response = await fetch('{{ route("subjects.mapping.school-subjects") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    academic_year: academicYear,
                    semester: semester
                })
            });
            
            const data = await response.json();
            
            if (data.success) {
                schoolSubjectSelect.innerHTML = '<option value="">Select a school database subject...</option>';
                
                data.subjects.forEach(subject => {
                    const option = document.createElement('option');
                    option.value = subject.subject_code;
                    option.textContent = `${subject.subject_name} (${subject.subject_code}) - ${subject.section || 'N/A'}`;
                    schoolSubjectSelect.appendChild(option);
                });
            }
        } catch (error) {
            console.error('Failed to update school subjects:', error);
        }
    }
    
    academicYearInput.addEventListener('change', updateSchoolSubjects);
    semesterSelect.addEventListener('change', updateSchoolSubjects);
});

// Delete mapping function
async function deleteMapping(subjectId) {
    if (!confirm('Are you sure you want to delete this subject mapping? This will also delete all student mappings.')) {
        return;
    }
    
    try {
        const response = await fetch(`/subjects/mapping/${subjectId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert(data.message);
            window.location.reload();
        } else {
            alert(data.message);
        }
    } catch (error) {
        alert('An error occurred while deleting the mapping');
    }
}
</script>
@endpush
@endsection