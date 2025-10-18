<x-app-layout>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Apply for {{ $job->title }}</h1>

        <form action="{{ route('jobs.apply.store', $job) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <textarea name="cover_letter" class="w-full border p-2 rounded mb-3" placeholder="Your cover letter"></textarea>
            <input type="file" name="cv" class="border p-2 rounded mb-3 w-full" />
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">Submit Application</button>
        </form>
    </div>
</x-app-layout>
