<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Daftar Mata Kuliah
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid gap-6 md:grid-cols-2">

                @forelse ($courses as $course)
                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900 dark:text-gray-100">

                            <h3 class="text-lg font-semibold">
                                {{ $course->name }}
                            </h3>

                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Kode: {{ $course->code }}
                            </p>

                            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                                Dosen: {{ $course->lecturer?->name ?? 'Belum ditentukan' }}
                            </p>

                            @if ($course->lecturer?->email)
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    Email Dosen:
                                    <a href="mailto:{{ $course->lecturer->email }}"
                                        class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
                                        {{ $course->lecturer->email }}
                                    </a>
                                </p>
                            @endif

                            @if ($course->description)
                                <p class="mt-3">
                                    {{ $course->description }}
                                </p>
                            @endif

                            <div class="mt-4">
    @if (in_array($course->id, $enrolledCourseIds))
    <div class="flex gap-2">

    <span style="display: inline-block; background-color: #16a34a; color: white; padding: 10px 16px; border-radius: 6px; font-weight: 700; font-size: 13px;">
        &#10003; SUDAH TERDAFTAR
    </span>

    <a
        href="{{ route('mahasiswa.courses.show', $course) }}"
        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-blue-500"
    >
        Masuk Kelas
    </a>

</div>
@else
        <form method="POST"
            action="{{ route('mahasiswa.courses.enroll', $course) }}">
            @csrf

            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-gray-600">
                Daftar
            </button>
        </form>
    @endif
</div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-lg">
                        <p class="text-gray-900 dark:text-gray-100">
                            Belum ada mata kuliah tersedia.
                        </p>
                    </div>
                @endforelse

            </div>

            @if ($courses->hasPages())
                <div class="mt-6">
                    {{ $courses->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>

