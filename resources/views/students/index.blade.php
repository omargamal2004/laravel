<x-layout :title="$page_title">
    <h1>Students and their Grades</h1>

    @foreach ($students as $student)
        <h2>{{ $student->name }} ({{ $student->email }})</h2>

        <ul>
            @foreach ($student->grades as $grade)
                <li>{{ $grade->subject }} - {{ $grade->grade }}</li>
            @endforeach
        </ul>
    @endforeach
</x-layout>
