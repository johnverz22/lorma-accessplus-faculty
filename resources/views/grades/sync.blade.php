@extends('layouts.app')

@section('title', 'Grade Synchronization - ' . $subject->subject_code)

@section('content')
<div class="container mx-auto px-4 py-6">
    <!-- Header -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Grade Synchronization</h1>
                <p class="text-gray-600">{{ $subject->subject_code }} - {{ $subject->subject_name }} ({{ $subject->section }})</p>
                <p class="text-sm text-gray-500">{{ $academicYear }} - Semester {{ $semester }}</p>
            </div>
            <a href="{{ route('subjects.show', $subject) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Back to Subject
            </a>
        </div>
    </div>

    <!-- Database Connection Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold mb-2 flex items-center">
                <span class="w-3 h-3 rounded-full mr-2 {{ $connectionStatus['app_db']['connected'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
                Application Database
            </h3>
            @if($connectionStatus['app_db']['connected'])
                <p class="text-green-600">Connected</p>
            @else
                <p class="text-red-600">Connection Failed</p>
                <p class="text-sm text-gray-500">{{ $connectionStatus['app_db']['error'] }}</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="text-lg font-semibold mb-2 flex items-center">
                <span class="w-3 h-3 rounded-full mr-2 {{ $connectionStatus['school_db']['connected'] ? 'bg-green-500' : 'bg-red-500' }}"></span>
                School Database
            </h3>
            @if($connectionStatus['school_db']['connected'])
                <p class="text-green-600">Connected</p>
            @else
                <p class="text-red-600">Connection Failed</p>
                <p class="text-sm text-gray-500">{{ $connectionStatus['school_db']['error'] }}</p>
            @endif
        </div>
    </div>

    <!-- Synchronization Statistics -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">Synchronization Status</h2>
        
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-4">
            <div class="text-center">
                <div class="text-2xl font-bold text-blue-600">{{ $stats['total_students'] }}</div>
                <div class="text-sm text-gray-600">Total Students</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-green-600">{{ $stats['grades_computed'] }}</div>
                <div class="text-sm text-gray-600">Grades Computed</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-purple-600">{{ $stats['grades_synced'] }}</div>
                <div class="text-sm text-gray-600">Grades Synced</div>
            </div>
            <div class="text-center">
                <div class="text-2xl font-bold text-orange-600">{{ $stats['pending_sync'] }}</div>
                <div class="text-sm text-gray-600">Pending Sync</div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-4">
            <div class="flex justify-between text-sm text-gray-600 mb-1">
                <span>Synchronization Progress</span>
                <span>{{ $stats['sync_percentage'] }}%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $stats['sync_percentage'] }}%"></div>
            </div>
        </div>

        <!-- Sync Status -->
        @if($verification['synchronized'])
            <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-green-800 font-medium">All grades are synchronized</span>
                </div>
            </div>
        @else
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex items-center mb-2">
                    <svg class="w-5 h-5 text-yellow-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="text-yellow-800 font-medium">Synchronization issues detected</span>
                </div>
                
                @if(count($verification['missing_in_school_db']) > 0)
                    <p class="text-yellow-700 text-sm mb-2">{{ count($verification['missing_in_school_db']) }} grades missing in school database</p>
                @endif
                
                @if(count($verification['discrepancies']) > 0)
                    <p class="text-yellow-700 text-sm">{{ count($verification['discrepancies']) }} grade discrepancies found</p>
                @endif
            </div>
        @endif
    </div>

    <!-- Action Buttons -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-xl font-semibold mb-4">Actions</h2>
        
        <div class="flex flex-wrap gap-4">
            <button id="previewBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">
                Preview Grades
            </button>
            
            <button id="verifyBtn" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded-lg">
                Verify Sync Status
            </button>
            
            <button id="syncBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg" 
                    {{ !$connectionStatus['school_db']['connected'] ? 'disabled' : '' }}>
                Synchronize Grades
            </button>
            
            <button id="testConnectionsBtn" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Test Connections
            </button>
        </div>
    </div>

    <!-- Results Area -->
    <div id="resultsArea" class="hidden">
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-xl font-semibold mb-4">Results</h2>
            <div id="resultsContent"></div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold mb-4">Confirm Grade Synchronization</h3>
            <p class="text-gray-600 mb-4">
                This will synchronize all computed grades to the school database. This action cannot be undone.
            </p>
            <div class="flex justify-end space-x-4">
                <button id="cancelSync" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    Cancel
                </button>
                <button id="confirmSync" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    Confirm Sync
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const subjectId = {{ $subject->id }};
    const academicYear = '{{ $academicYear }}';
    const semester = '{{ $semester }}';
    
    // Elements
    const previewBtn = document.getElementById('previewBtn');
    const verifyBtn = document.getElementById('verifyBtn');
    const syncBtn = document.getElementById('syncBtn');
    const testConnectionsBtn = document.getElementById('testConnectionsBtn');
    const resultsArea = document.getElementById('resultsArea');
    const resultsContent = document.getElementById('resultsContent');
    const confirmModal = document.getElementById('confirmModal');
    const cancelSync = document.getElementById('cancelSync');
    const confirmSync = document.getElementById('confirmSync');

    // Utility functions
    function showResults(content) {
        resultsContent.innerHTML = content;
        resultsArea.classList.remove('hidden');
        resultsArea.scrollIntoView({ behavior: 'smooth' });
    }

    function showLoading(button) {
        button.disabled = true;
        button.innerHTML = button.innerHTML.replace(/^.*?(<svg|$)/, 'Loading... $1');
    }

    function hideLoading(button, originalText) {
        button.disabled = false;
        button.innerHTML = originalText;
    }

    // Preview grades
    previewBtn.addEventListener('click', async function() {
        const originalText = this.innerHTML;
        showLoading(this);

        try {
            const response = await fetch(`/subjects/${subjectId}/grades/sync/preview`, {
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
                let html = `<h3 class="text-lg font-semibold mb-4">Grade Preview (${data.data.count} records)</h3>`;
                
                if (data.data.count > 0) {
                    html += `
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student ID</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prelim</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Midterm</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Finals</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Final Rating</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                    `;

                    data.data.grades.forEach(grade => {
                        html += `
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${grade.student_name}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${grade.school_student_id}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${grade.prelim_grade || 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${grade.midterm_grade || 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${grade.finals_grade || 'N/A'}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${grade.final_rating || 'N/A'}</td>
                            </tr>
                        `;
                    });

                    html += `
                                </tbody>
                            </table>
                        </div>
                    `;
                } else {
                    html += '<p class="text-gray-500">No grades available for synchronization.</p>';
                }

                showResults(html);
            } else {
                showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">${data.message}</div>`);
            }
        } catch (error) {
            showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">Error: ${error.message}</div>`);
        } finally {
            hideLoading(this, originalText);
        }
    });

    // Verify sync status
    verifyBtn.addEventListener('click', async function() {
        const originalText = this.innerHTML;
        showLoading(this);

        try {
            const response = await fetch(`/subjects/${subjectId}/grades/sync/verify`, {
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
                let html = '<h3 class="text-lg font-semibold mb-4">Verification Results</h3>';
                
                if (data.data.synchronized) {
                    html += '<div class="bg-green-50 border border-green-200 rounded-lg p-4 text-green-800 mb-4">All grades are properly synchronized!</div>';
                } else {
                    html += '<div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-yellow-800 mb-4">Synchronization issues found:</div>';
                    
                    if (data.data.missing_in_school_db.length > 0) {
                        html += `<div class="mb-4"><h4 class="font-semibold mb-2">Missing in School Database (${data.data.missing_in_school_db.length}):</h4><ul class="list-disc list-inside">`;
                        data.data.missing_in_school_db.forEach(item => {
                            html += `<li>${item.student_name} (${item.school_student_id})</li>`;
                        });
                        html += '</ul></div>';
                    }
                    
                    if (data.data.discrepancies.length > 0) {
                        html += `<div class="mb-4"><h4 class="font-semibold mb-2">Grade Discrepancies (${data.data.discrepancies.length}):</h4><ul class="list-disc list-inside">`;
                        data.data.discrepancies.forEach(item => {
                            html += `<li>${item.student_name} (${item.school_student_id}) - ${item.differences.length} differences</li>`;
                        });
                        html += '</ul></div>';
                    }
                }

                html += `
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="text-center">
                            <div class="text-xl font-bold text-blue-600">${data.data.app_db_count}</div>
                            <div class="text-sm text-gray-600">App Database</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-purple-600">${data.data.school_db_count}</div>
                            <div class="text-sm text-gray-600">School Database</div>
                        </div>
                    </div>
                `;

                showResults(html);
            } else {
                showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">${data.message}</div>`);
            }
        } catch (error) {
            showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">Error: ${error.message}</div>`);
        } finally {
            hideLoading(this, originalText);
        }
    });

    // Sync grades (with confirmation)
    syncBtn.addEventListener('click', function() {
        confirmModal.classList.remove('hidden');
        confirmModal.classList.add('flex');
    });

    cancelSync.addEventListener('click', function() {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
    });

    confirmSync.addEventListener('click', async function() {
        confirmModal.classList.add('hidden');
        confirmModal.classList.remove('flex');
        
        const originalText = syncBtn.innerHTML;
        showLoading(syncBtn);

        try {
            const response = await fetch(`/subjects/${subjectId}/grades/sync`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    academic_year: academicYear,
                    semester: semester,
                    confirm: true
                })
            });

            const data = await response.json();

            let html = '<h3 class="text-lg font-semibold mb-4">Synchronization Results</h3>';
            
            if (data.success) {
                html += `<div class="bg-green-50 border border-green-200 rounded-lg p-4 text-green-800 mb-4">${data.message}</div>`;
                html += `
                    <div class="grid grid-cols-2 gap-4">
                        <div class="text-center">
                            <div class="text-xl font-bold text-green-600">${data.data.stored_count}</div>
                            <div class="text-sm text-gray-600">Successfully Stored</div>
                        </div>
                        <div class="text-center">
                            <div class="text-xl font-bold text-red-600">${data.data.failed_count}</div>
                            <div class="text-sm text-gray-600">Failed</div>
                        </div>
                    </div>
                `;
                
                // Show success notification and refresh page
                showNotification(`Successfully synchronized ${data.data.stored_count} grade records!`, 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 2000);
            } else {
                html += `<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800 mb-4">${data.message}</div>`;
                
                if (data.data.errors.length > 0) {
                    html += '<div class="mb-4"><h4 class="font-semibold mb-2">Errors:</h4><ul class="list-disc list-inside">';
                    data.data.errors.forEach(error => {
                        html += `<li>${typeof error === 'string' ? error : error.error}</li>`;
                    });
                    html += '</ul></div>';
                }
            }

            showResults(html);
        } catch (error) {
            showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">Error: ${error.message}</div>`);
        } finally {
            hideLoading(syncBtn, originalText);
        }
    });

    // Test connections
    testConnectionsBtn.addEventListener('click', async function() {
        const originalText = this.innerHTML;
        showLoading(this);

        try {
            const response = await fetch('/grades/sync/test-connections', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });

            const data = await response.json();

            if (data.success) {
                let html = '<h3 class="text-lg font-semibold mb-4">Connection Test Results</h3>';
                html += '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
                
                // App DB
                html += `
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold mb-2 flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2 ${data.data.app_db.connected ? 'bg-green-500' : 'bg-red-500'}"></span>
                            Application Database
                        </h4>
                        <p class="${data.data.app_db.connected ? 'text-green-600' : 'text-red-600'}">
                            ${data.data.app_db.connected ? 'Connected' : 'Connection Failed'}
                        </p>
                        ${data.data.app_db.error ? `<p class="text-sm text-gray-500 mt-1">${data.data.app_db.error}</p>` : ''}
                    </div>
                `;
                
                // School DB
                html += `
                    <div class="border rounded-lg p-4">
                        <h4 class="font-semibold mb-2 flex items-center">
                            <span class="w-3 h-3 rounded-full mr-2 ${data.data.school_db.connected ? 'bg-green-500' : 'bg-red-500'}"></span>
                            School Database
                        </h4>
                        <p class="${data.data.school_db.connected ? 'text-green-600' : 'text-red-600'}">
                            ${data.data.school_db.connected ? 'Connected' : 'Connection Failed'}
                        </p>
                        ${data.data.school_db.error ? `<p class="text-sm text-gray-500 mt-1">${data.data.school_db.error}</p>` : ''}
                    </div>
                `;
                
                html += '</div>';
                showResults(html);
            } else {
                showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">${data.message}</div>`);
            }
        } catch (error) {
            showResults(`<div class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-800">Error: ${error.message}</div>`);
        } finally {
            hideLoading(this, originalText);
        }
    });
});
</script>
@endpush
@endsection