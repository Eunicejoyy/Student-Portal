<x-app-layout>
    <div class="py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="rounded-lg bg-white p-6 shadow">
                <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <h1 class="text-3xl font-bold">Student Portal</h1>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <form method="GET" action="{{ route('students.index') }}" class="flex gap-2">
                            <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Search students" class="rounded border px-3 py-2">
                            <button class="rounded bg-gray-800 px-4 py-2 text-white">Search</button>
                        </form>
                        <a href="{{ route('students.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white text-center">
                            Add Student
                        </a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-4 rounded bg-green-100 p-3">
                        {{ session('success') }}
                    </div>
                @endif

                <table class="w-full border">
                    <thead class="bg-gray-800 text-white">
                        <tr>
                            <th class="p-3 text-left">Student No.</th>
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Course</th>
                            <th class="p-3 text-left">Year</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr class="border-b">
                                <td class="p-3">{{ $student->student_number }}</td>
                                <td class="p-3">{{ $student->first_name }} {{ $student->last_name }}</td>
                                <td class="p-3">{{ $student->course }}</td>
                                <td class="p-3">{{ $student->year_level }}</td>
                                <td class="p-3">{{ $student->email }}</td>
                                <td class="p-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('students.edit', $student) }}" class="rounded bg-yellow-500 px-3 py-1 text-white">
                                            Edit
                                        </a>
                                        <form action="{{ route('students.destroy', $student) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded bg-red-600 px-3 py-1 text-white">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $students->links() }}
                </div>

                <div class="mt-8 rounded border bg-gray-50 p-4">
                    <h2 class="mb-3 text-xl font-semibold">Recent Activity</h2>
                    <ul class="space-y-2">
                        @forelse($activityLogs as $log)
                            <li class="text-sm text-gray-700">{{ $log->created_at->format('M d, Y H:i') }} - {{ $log->description }}</li>
                        @empty
                            <li class="text-sm text-gray-500">No activity yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
