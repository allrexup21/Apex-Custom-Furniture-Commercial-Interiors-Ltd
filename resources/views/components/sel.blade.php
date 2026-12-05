@props(['name', 'options', 'label' => null, 'value' => null, 'blank' => null])
<div class="mb-2">
    <label class="form-label">{{ $label ?? ucfirst(str_replace('_', ' ', $name)) }}</label>
    <select name="{{ $name }}" {{ $attributes->merge(['class' => 'form-select']) }}>
        @if ($blank !== null)<option value="">{{ $blank }}</option>@endif
        @foreach ($options as $k => $v)
            <option value="{{ $k }}" @selected((string) old($name, $value) === (string) $k)>{{ $v }}</option>
        @endforeach
    </select>
</div>
