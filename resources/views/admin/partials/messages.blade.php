@if (session('success'))
    <div class="rounded-lg bg-green-50 border border-green-200 text-green-800 p-4">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="rounded-lg bg-red-50 border border-red-200 text-red-800 p-4">
        <p class="font-semibold mb-1">Ada hal yang perlu diperbaiki:</p>
        <ul class="list-disc pl-5 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
