<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
                {{ session('success') }}
            </div>
            @endif

            @if (session('error'))
            <div class="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
                {{ session('error') }}
            </div>
            @endif

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <x-stat-card label="Total Projects" :value="$totalProjects" />

                <x-stat-card
                    label="Published"
                    :value="$totalPublished"
                    color="text-green-600" />

                <x-stat-card
                    label="Draft"
                    :value="$totalDraft"
                    color="text-yellow-600" />

                <x-stat-card
                    label="Categories"
                    :value="$totalCategories"
                    color="text-green-600" />

                <x-stat-card
                    label="Technologies"
                    :value="$totalTechnologies"
                    color="text-purple-600" />

                <x-stat-card
                    label="Skills"
                    :value="$totalSkills"
                    color="text-orange-600" />

                <x-stat-card
                    label="Total Messages"
                    :value="$totalContacts"
                    color="text-blue-600" />

                <x-stat-card
                    label="Unread Messages"
                    :value="$unreadContacts"
                    color="text-red-600" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        Project Terbaru
                    </h3>

                    @forelse ($latestProjects as $project)
                    <div class="flex justify-between items-center border-b py-3">
                        <div>
                            <p class="font-medium">{{ $project->name }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $project->category->name ?? 'Tanpa Kategori' }}
                            </p>
                        </div>

                        <span class="text-sm {{ $project->status === 'published' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($project->status) }}
                        </span>
                    </div>
                    @empty
                    <p>Belum ada project.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        Skill Teratas
                    </h3>

                    @forelse ($topSkills as $skill)
                    <div class="flex justify-between border-b py-3">
                        <span>{{ $skill->name }}</span>

                        <span class="font-semibold">
                            {{ $skill->projects_count }} Projects
                        </span>
                    </div>
                    @empty
                    <p>Belum ada data skill.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        Project per Kategori
                    </h3>

                    @forelse ($categories as $category)
                    <div class="flex justify-between border-b py-3">
                        <span>{{ $category->name }}</span>

                        <span class="font-semibold">
                            {{ $category->projects_count }} Projects
                        </span>
                    </div>
                    @empty
                    <p>Belum ada kategori.</p>
                    @endforelse
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        Cache Status
                    </h3>

                    <div class="space-y-3">
                        <div class="flex justify-between border-b pb-3">
                            <span>Experience</span>
                            <span class="font-semibold {{ $experienceCacheStatus ? 'text-green-600' : 'text-red-600' }}">
                                {{ $experienceCacheStatus ? 'Tersedia' : 'Kosong' }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span>Education</span>
                            <span class="font-semibold {{ $educationCacheStatus ? 'text-green-600' : 'text-red-600' }}">
                                {{ $educationCacheStatus ? 'Tersedia' : 'Kosong' }}
                            </span>
                        </div>
                    </div>

                    <form action="{{ route('post.dashboard.cache.clear') }}" method="POST" class="mt-6">
                        @csrf

                        <button
                            type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                            Bersihkan Cache
                        </button>
                    </form>
                </div>

                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold mb-4">
                        Queue Status
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="border rounded-lg p-4">
                            <p class="text-gray-600">Pending Jobs</p>
                            <p class="text-2xl font-bold text-blue-600">
                                {{ $pendingJobs }}
                            </p>
                        </div>

                        <div class="border rounded-lg p-4">
                            <p class="text-gray-600">Failed Jobs</p>
                            <p class="text-2xl font-bold text-red-600">
                                {{ $failedJobs }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</x-app-layout>