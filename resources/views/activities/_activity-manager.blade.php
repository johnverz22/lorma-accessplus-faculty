<div x-data="activityManager({{ $subject->id }})" class="space-y-6">
    <!-- Activity Management Header -->
    <div class="flex items-center justify-between">
        <h3 class="text-lg font-semibold text-gray-900">Activities</h3>
        <div class="flex space-x-2">
            <button @click="showAddActivityModal = true" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 text-sm font-medium">
                Add Activity
            </button>
            @if($subject->gcr_class_id)
            <button @click="syncFromGCR()" 
                    :disabled="syncing"
                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 text-sm font-medium disabled:opacity-50">
                <span x-show="!syncing">Sync from GCR</span>
                <span x-show="syncing">Syncing...</span>
            </button>
            @endif
        </div>
    </div>

    <!-- Activity Organization by Term and Type -->
    <div class="space-y-6">
        <template x-for="term in ['prelim', 'midterm', 'finals']" :key="term">
            <div class="bg-white rounded-lg border border-gray-200">
                <div class="px-4 py-3 bg-gray-50 border-b border-gray-200 rounded-t-lg">
                    <h4 class="font-medium text-gray-900 capitalize" x-text="term + 's'"></h4>
                </div>
                
                <div class="p-4">
                    <!-- Lecture Activities -->
                    <div class="mb-6">
                        <h5 class="text-sm font-medium text-gray-700 mb-3">Lecture Activities</h5>
                        <div class="space-y-2">
                            <template x-for="activity in getActivitiesByTermAndType(term, 'lecture')" :key="activity.id">
                                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-medium text-gray-900" x-text="activity.name"></span>
                                            <span x-show="activity.gcr_assignment_id" 
                                                  class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                GCR
                                            </span>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            Max Score: <span x-text="activity.max_score"></span>
                                            <span x-show="activity.weight"> | Weight: <span x-text="activity.weight"></span>%</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button @click="editActivity(activity)" 
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Edit
                                        </button>
                                        <button @click="deleteActivity(activity)" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </template>
                            <div x-show="getActivitiesByTermAndType(term, 'lecture').length === 0" 
                                 class="text-sm text-gray-500 italic p-3 bg-gray-50 rounded-lg">
                                No lecture activities for this term
                            </div>
                        </div>
                    </div>

                    <!-- Lab Activities (only if subject has lab) -->
                    <div x-show="'{{ $subject->type }}' === 'lecture_lab'">
                        <h5 class="text-sm font-medium text-gray-700 mb-3">Laboratory Activities</h5>
                        <div class="space-y-2">
                            <template x-for="activity in getActivitiesByTermAndType(term, 'lab')" :key="activity.id">
                                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                    <div class="flex-1">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-medium text-gray-900" x-text="activity.name"></span>
                                            <span x-show="activity.gcr_assignment_id" 
                                                  class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                GCR
                                            </span>
                                        </div>
                                        <div class="text-sm text-gray-600">
                                            Max Score: <span x-text="activity.max_score"></span>
                                            <span x-show="activity.weight"> | Weight: <span x-text="activity.weight"></span>%</span>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2">
                                        <button @click="editActivity(activity)" 
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            Edit
                                        </button>
                                        <button @click="deleteActivity(activity)" 
                                                class="text-red-600 hover:text-red-800 text-sm font-medium">
                                            Delete
                                        </button>
                                    </div>
                                </div>
                            </template>
                            <div x-show="getActivitiesByTermAndType(term, 'lab').length === 0" 
                                 class="text-sm text-gray-500 italic p-3 bg-gray-50 rounded-lg">
                                No laboratory activities for this term
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <!-- Add Activity Modal -->
    <div x-show="showAddActivityModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
         style="display: none;">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Activity</h3>
                
                <form @submit.prevent="addActivity()" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Activity Name</label>
                        <input type="text" 
                               x-model="newActivity.name" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                            <select x-model="newActivity.type" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Type</option>
                                <option value="lecture">Lecture</option>
                                @if($subject->type === 'lecture_lab')
                                <option value="lab">Laboratory</option>
                                @endif
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Term</label>
                            <select x-model="newActivity.term" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Select Term</option>
                                <option value="prelim">Prelims</option>
                                <option value="midterm">Midterm</option>
                                <option value="finals">Finals</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Max Score</label>
                            <input type="number" 
                                   x-model="newActivity.max_score" 
                                   required
                                   min="0" 
                                   step="0.01"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Weight (%)</label>
                            <input type="number" 
                                   x-model="newActivity.weight" 
                                   min="0" 
                                   max="100" 
                                   step="0.01"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-3 pt-4">
                        <button type="button" 
                                @click="showAddActivityModal = false; resetNewActivity()"
                                class="px-4 py-2 text-gray-600 hover:text-gray-800">
                            Cancel
                        </button>
                        <button type="submit" 
                                :disabled="submitting"
                                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                            <span x-show="!submitting">Add Activity</span>
                            <span x-show="submitting">Adding...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function activityManager(subjectId) {
    return {
        activities: [],
        showAddActivityModal: false,
        syncing: false,
        submitting: false,
        newActivity: {
            name: '',
            type: '',
            term: '',
            max_score: '',
            weight: '',
            subject_id: subjectId
        },
        
        init() {
            this.loadActivities();
        },
        
        async loadActivities() {
            try {
                const response = await fetch(`/api/subjects/${subjectId}/activities/organized`);
                const data = await response.json();
                this.activities = data.activities;
            } catch (error) {
                console.error('Error loading activities:', error);
            }
        },
        
        getActivitiesByTermAndType(term, type) {
            return this.activities[term] && this.activities[term][type] ? this.activities[term][type] : [];
        },
        
        async addActivity() {
            this.submitting = true;
            try {
                const response = await fetch('/activities', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(this.newActivity)
                });
                
                if (response.ok) {
                    await this.loadActivities();
                    this.showAddActivityModal = false;
                    this.resetNewActivity();
                    alert('Activity added successfully!');
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to add activity'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                this.submitting = false;
            }
        },
        
        editActivity(activity) {
            window.location.href = `/activities/${activity.id}/edit`;
        },
        
        async deleteActivity(activity) {
            if (!confirm(`Are you sure you want to delete "${activity.name}"?`)) {
                return;
            }
            
            try {
                const response = await fetch(`/activities/${activity.id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    await this.loadActivities();
                    alert('Activity deleted successfully!');
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to delete activity'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            }
        },
        
        async syncFromGCR() {
            this.syncing = true;
            try {
                const response = await fetch(`/classroom/sync/${subjectId}/activities`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                if (response.ok) {
                    await this.loadActivities();
                    alert('Activities synced from Google Classroom successfully!');
                } else {
                    const error = await response.json();
                    alert('Error: ' + (error.message || 'Failed to sync activities'));
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                this.syncing = false;
            }
        },
        
        resetNewActivity() {
            this.newActivity = {
                name: '',
                type: '',
                term: '',
                max_score: '',
                weight: '',
                subject_id: subjectId
            };
        }
    }
}
</script>