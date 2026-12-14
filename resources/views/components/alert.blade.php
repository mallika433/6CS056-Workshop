@props(['type' => 'success'])

@if(session($type))
    <div class="alert alert-{{ $type }} p-4 rounded-lg border border-green-200 bg-green-50 text-green-800 mb-4">
        {{ session($type) }}
    </div>
@endif
