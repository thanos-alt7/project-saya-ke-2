<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Skill
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('post.skills.create') }}"
                    class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded">
                    + Tambah Skill
                </a>
            </div>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b">
                            <th class="p-4">Nama Skill</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($skills as $skill)
                        <tr class="border-b">
                            <td class="p-4">
                                {{ $skill->name }}
                            </td>

                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">

                                    {{-- Tombol Edit --}}
                                    <a href="{{ route('post.skills.edit', $skill->id) }}"
                                        class="inline-flex items-center bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded">
                                        Edit
                                    </a>

                                    {{-- Tombol Hapus --}}
                                    <form action="{{ route('post.skills.destroy', $skill->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus skill ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="2" class="p-4 text-center">
                                Belum ada data Skill.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>