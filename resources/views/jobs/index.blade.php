<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Available Jobs</h1>

        @foreach ($jobs as $job)
            <div class="border p-4 mb-3 rounded shadow">
                <h2 class="text-xl font-semibold">{{ $job->title }}</h2>
                <p>{{ Str::limit($job->description, 100) }}</p>
                <p><strong>Location:</strong> {{ $job->location }}</p>
                <p><strong>Salary:</strong> {{ $job->salary }}</p>
                <a href="{{ route('jobs.show', $job) }}" class="text-blue-500">View Details</a>
            </div>
        @endforeach
    </div>
</x-app-layout>
