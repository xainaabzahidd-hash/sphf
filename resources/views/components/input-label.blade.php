<!-- resources/views/components/input-label.blade.php -->
<label {{ $attributes->merge(['class' => 'form-label']) }}>
    {{ $value ?? $slot }}
</label>
