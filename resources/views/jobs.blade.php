<x-layout>
       <x-slot:heading>
        Jobs listing
    </x-slot:heading>

<ul>
    @foreach ( $jobs as $job)
    <li>
        <a href="/jobs/{{ $job['id'] }}" class="text-red-500 hover:underline">
        <strong>{{ $job['title'] }}:</strong> <br>Pay {{$job['salary'] }} per year.
        </a>
    </li>
    @endforeach
</ul>
</x-layout>

