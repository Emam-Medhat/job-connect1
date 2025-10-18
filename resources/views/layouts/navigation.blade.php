<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-xl font-bold text-indigo-600">
                    Job<span class="text-gray-800">Portal</span>
                </a>
            </div>

            <!-- Main Links -->
            <div class="hidden sm:flex space-x-6 items-center">
                <a href="{{ url('/') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Home</a>
                <a href="{{ route('jobs.create') }}" class="text-gray-700 hover:text-indigo-600 font-medium">Jobs create</a>
                <a href="{{ url('jobs.apply') }}" class="text-gray-700 hover:text-indigo-600 font-medium">jobs.apply</a>

                @auth
                    @if(Auth::user()->isAdmin())
                        <a href="{{ url('/admin/dashboard') }}" class="text-indigo-600 font-semibold">Admin Panel</a>
                    @elseif(Auth::user()->isEmployer())
                        <a href="{{ url('/employer/dashboard') }}" class="text-indigo-600 font-semibold">My Jobs</a>
                    @elseif(Auth::user()->isJobSeeker())
                        <a href="{{ url('/jobseeker/dashboard') }}" class="text-indigo-600 font-semibold">My Applications</a>
                    @endif
                @endauth
            </div>

            <!-- User Menu -->
            <div class="flex items-center space-x-4">
                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">Register</a>
                @else
                    <div class="relative">
                        <button id="userMenuButton" onclick="toggleUserMenu()" class="flex items-center space-x-2 text-gray-700 hover:text-indigo-600 focus:outline-none">
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Dropdown -->
                        <div id="userMenu" class="hidden absolute right-0 mt-2 w-48 bg-white border rounded-lg shadow-lg">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Logout</button>
                            </form>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div class="sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">Home</a>
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">Jobs</a>
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">Companies</a>
            <a href="{{ url('/') }}" class="block text-gray-700 hover:text-indigo-600">Contact</a>
        </div>
    </div>
</nav>

<script>
    function toggleUserMenu() {
        document.getElementById('userMenu').classList.toggle('hidden');
    }
</script>
