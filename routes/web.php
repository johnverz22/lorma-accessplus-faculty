<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\ClassroomSyncController;
use App\Http\Controllers\GradeSyncController;

// Authentication Routes
Route::get('/login', [GoogleAuthController::class, 'showLogin'])->name('auth.login');
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('auth.logout');

// Protected Routes
Route::middleware(['auth.faculty'])->group(function () {
    Route::get('/', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');
    
    // Test authentication route
    Route::get('/test-auth', function (Request $request) {
        $faculty = $request->attributes->get('faculty') ?? auth('faculty')->user();
        return response()->json([
            'authenticated' => $faculty ? true : false,
            'faculty' => $faculty ? [
                'id' => $faculty->id,
                'name' => $faculty->name,
                'email' => $faculty->email,
                'school_faculty_id' => $faculty->school_faculty_id
            ] : null,
            'session_faculty_id' => session('faculty_id'),
            'auth_guard_check' => auth('faculty')->check()
        ]);
    })->name('test-auth');
    
    // Subject Mapping Routes (New workflow)
    Route::prefix('subjects/mapping')->name('subjects.mapping.')->group(function () {
        Route::get('/', [App\Http\Controllers\SubjectMappingController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\SubjectMappingController::class, 'store'])->name('store');
        Route::delete('/{subject}', [App\Http\Controllers\SubjectMappingController::class, 'destroy'])->name('destroy');
        Route::get('/gcr-courses', [App\Http\Controllers\SubjectMappingController::class, 'getGoogleClassroomCourses'])->name('gcr-courses');
        Route::post('/school-subjects', [App\Http\Controllers\SubjectMappingController::class, 'getSchoolSubjects'])->name('school-subjects');
        Route::get('/statistics', [App\Http\Controllers\SubjectMappingController::class, 'getStatistics'])->name('statistics');
    });
    
    // Subject Management Routes (Legacy - for existing mapped subjects)
    Route::resource('subjects', SubjectController::class)->except(['create', 'store']);
    Route::post('/subjects/sync', [SubjectController::class, 'sync'])->name('subjects.sync');
    
    // Google Classroom Integration Routes
    Route::prefix('classroom')->name('classroom.')->group(function () {
        Route::get('/', [ClassroomSyncController::class, 'index'])->name('index');
        Route::post('/fetch-courses', [ClassroomSyncController::class, 'fetchCourses'])->name('fetch-courses');
        Route::post('/connect-subject', [ClassroomSyncController::class, 'connectSubject'])->name('connect-subject');
        Route::post('/disconnect-subject', [ClassroomSyncController::class, 'disconnectSubject'])->name('disconnect-subject');
        Route::post('/sync-students', [ClassroomSyncController::class, 'syncStudents'])->name('sync-students');
        Route::post('/sync/{subject}/activities', [ClassroomSyncController::class, 'syncActivities'])->name('sync-activities');
        Route::post('/course-details', [ClassroomSyncController::class, 'getCourseDetails'])->name('course-details');
        Route::post('/test-connection', [ClassroomSyncController::class, 'testConnection'])->name('test-connection');
    });
    
    // Activity Management Routes
    Route::resource('activities', App\Http\Controllers\ActivityController::class);
    Route::post('/activities/bulk-create-gcr', [App\Http\Controllers\ActivityController::class, 'bulkCreateFromGCR'])->name('activities.bulk-create-gcr');
    
    // API Routes for Activity Management
    Route::prefix('api')->group(function () {
        Route::get('/subjects/{subject}/activities/organized', [App\Http\Controllers\ActivityController::class, 'getOrganized'])->name('api.activities.organized');
    });
    
    // Student Mapping Routes
    Route::prefix('subjects/{subject}/mappings')->name('mappings.')->group(function () {
        Route::get('/', [App\Http\Controllers\MappingController::class, 'index'])->name('index');
        Route::get('/auto-match', [App\Http\Controllers\MappingController::class, 'autoMatch'])->name('auto-match');
        Route::post('/save-auto-matches', [App\Http\Controllers\MappingController::class, 'saveAutoMatches'])->name('save-auto-matches');
        Route::post('/', [App\Http\Controllers\MappingController::class, 'store'])->name('store');
        Route::put('/{mapping}', [App\Http\Controllers\MappingController::class, 'update'])->name('update');
        Route::delete('/{mapping}', [App\Http\Controllers\MappingController::class, 'destroy'])->name('destroy');
        Route::get('/conflicts', [App\Http\Controllers\MappingController::class, 'conflicts'])->name('conflicts');
        Route::post('/resolve-conflict', [App\Http\Controllers\MappingController::class, 'resolveConflict'])->name('resolve-conflict');
        Route::get('/school-students', [App\Http\Controllers\MappingController::class, 'getSchoolStudents'])->name('school-students');
    });
    
    // Grade Matrix Routes
    Route::prefix('grades')->name('grades.')->group(function () {
        Route::get('/subjects/{subject}/matrix', [App\Http\Controllers\GradeController::class, 'matrix'])->name('matrix');
        Route::get('/subjects/{subject}/term/{term?}', [App\Http\Controllers\GradeController::class, 'termGrades'])->name('term');
        Route::post('/update', [App\Http\Controllers\GradeController::class, 'updateGrade'])->name('update');
        Route::post('/update-exam-score', [App\Http\Controllers\GradeController::class, 'updateExamScore'])->name('update-exam-score');
        Route::get('/get', [App\Http\Controllers\GradeController::class, 'getGrade'])->name('get');
        Route::get('/get-term-grade', [App\Http\Controllers\GradeController::class, 'getTermGrade'])->name('get-term-grade');
        
        // Grade Synchronization Routes
        Route::post('/sync/test-connections', [App\Http\Controllers\GradeSyncController::class, 'testConnections'])->name('sync.test-connections');
    });
    
    // Grade Synchronization Routes (Subject-specific)
    Route::prefix('subjects/{subject}/grades/sync')->name('grades.sync.')->group(function () {
        Route::get('/', [App\Http\Controllers\GradeSyncController::class, 'index'])->name('index');
        Route::post('/', [App\Http\Controllers\GradeSyncController::class, 'sync'])->name('store');
        Route::post('/verify', [App\Http\Controllers\GradeSyncController::class, 'verify'])->name('verify');
        Route::post('/statistics', [App\Http\Controllers\GradeSyncController::class, 'statistics'])->name('statistics');
        Route::post('/preview', [App\Http\Controllers\GradeSyncController::class, 'preview'])->name('preview');
    });
});
