<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-semibold text-gray-900">Faculty Grading System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    @if(request()->attributes->get('faculty'))
                        <span class="text-sm text-gray-700">{{ request()->attributes->get('faculty')->name }}</span>
                        <form method="POST" action="{{ route('auth.logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-800">Logout</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <div class="px-4 py-6 sm:px-0">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">Welcome to the Faculty Grading System</h2>
                    <p class="text-gray-600">This dashboard will be expanded in future tasks to show your subjects and grading interface.</p>
                    
                    @if(request()->attributes->get('faculty'))
                        @php $faculty = request()->attributes->get('faculty'); @endphp
                        <div class="mt-4 p-4 bg-gray-50 rounded-md">
                            <h3 class="text-sm font-medium text-gray-900">Your Information:</h3>
                            <dl class="mt-2 text-sm text-gray-600">
                                <dt class="inline font-medium">Name:</dt>
                                <dd class="inline ml-1">{{ $faculty->name }}</dd>
                                <br>
                                <dt class="inline font-medium">Email:</dt>
                                <dd class="inline ml-1">{{ $faculty->email }}</dd>
                                <br>
                                <dt class="inline font-medium">Token Status:</dt>
                                <dd class="inline ml-1">
                                    @if($faculty->hasValidToken())
                                        <span class="text-green-600">Valid</span>
                                    @else
                                        <span class="text-red-600">Expired/Invalid</span>
                                    @endif
                                </dd>
                            </dl>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </main>
</body>
</html>