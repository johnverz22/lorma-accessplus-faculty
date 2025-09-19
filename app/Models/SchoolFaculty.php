<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolFaculty extends Model
{
    /**
     * The connection name for the model.
     */
    protected $connection = 'school_db';

    /**
     * The table associated with the model.
     */
    protected $table = 'faculty';

    /**
     * The primary key associated with the table.
     */
    protected $primaryKey = 'faculty_id';

    /**
     * Indicates if the model should be timestamped.
     */
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'faculty_code',
        'first_name',
        'middle_name',
        'last_name',
        'email',
        'department_id',
        'status',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'faculty_id' => 'integer',
        'department_id' => 'integer',
        'status' => 'string',
    ];

    /**
     * Get the full name of the faculty member.
     */
    public function getFullNameAttribute(): string
    {
        $name = trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
        return preg_replace('/\s+/', ' ', $name);
    }

    /**
     * Get the subject assignments for this faculty member.
     */
    public function subjectAssignments(): HasMany
    {
        return $this->hasMany(SchoolSubjectAssignment::class, 'faculty_id', 'faculty_id');
    }

    /**
     * Get current semester subject assignments.
     */
    public function currentSubjectAssignments(): HasMany
    {
        return $this->subjectAssignments()
            ->where('academic_year', config('app.current_academic_year', date('Y')))
            ->where('semester', config('app.current_semester', 1));
    }

    /**
     * Scope to filter active faculty members.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to find faculty by email.
     */
    public function scopeByEmail($query, string $email)
    {
        return $query->where('email', $email);
    }
}