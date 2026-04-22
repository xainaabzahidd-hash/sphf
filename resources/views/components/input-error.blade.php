<!-- resources/views/components/input-error.blade.php -->
@props(['messages'])

@if($messages)
    <ul class="text-danger mt-1 text-sm">
        @foreach((array) $messages as $message)
            <li>{{ $message }}</li>
        @endforeach
    </ul>
@endif
