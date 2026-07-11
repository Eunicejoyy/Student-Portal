<x-app-layout>
    <div class="mx-auto mt-8 max-w-4xl">
        <div class="rounded bg-white p-6 shadow">
            <h2 class="mb-4 text-2xl font-bold">Edit Student</h2>
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <input type="text" name="student_number" value="{{ $student->student_number }}" placeholder="Student Number" class="mb-3 w-full rounded border p-2">
                <input type="text" name="first_name" value="{{ $student->first_name }}" placeholder="First Name" class="mb-3 w-full rounded border p-2">
                <input type="text" name="last_name" value="{{ $student->last_name }}" placeholder="Last Name" class="mb-3 w-full rounded border p-2">
                <input type="text" name="course" value="{{ $student->course }}" placeholder="Course" class="mb-3 w-full rounded border p-2">
                <input type="number" name="year_level" value="{{ $student->year_level }}" placeholder="Year Level" class="mb-3 w-full rounded border p-2">
                <input type="email" name="email" value="{{ $student->email }}" placeholder="Email" class="mb-3 w-full rounded border p-2">
                <button class="rounded bg-blue-600 px-5 py-2 text-white">Update Student</button>
            </form>
        </div>
    </div>
</x-app-layout>
