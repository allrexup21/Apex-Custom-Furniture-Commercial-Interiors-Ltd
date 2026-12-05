@props(['name', 'label' => null, 'value' => null, 'type' => 'text'])
<div class="mb-2">
    <label class="form-label">{{ $label ?? ucfirst(str_replace('_', ' ', $name)) }}</label>
    <input type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : old($name, $value) }}" {{ $attributes->merge(['class' => 'form-control']) }}>
</div>
