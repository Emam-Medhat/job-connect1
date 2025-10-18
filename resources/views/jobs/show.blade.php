<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold">{{ $job->title }}</h1>
        <p>{{ $job->description }}</p>
        <p><strong>Location:</strong> {{ $job->location }}</p>
        <p><strong>Salary:</strong> {{ $job->salary }}</p>

        @auth
            @if(Auth::user()->role === 'seeker')
                <a href="{{ route('jobs.apply', $job) }}" class="bg-blue-600 text-white px-4 py-2 rounded mt-3 inline-block">Apply Now</a>
            @endif
        @endauth
    </div>
</x-app-layout>
