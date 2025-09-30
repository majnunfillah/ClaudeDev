{{--
    Reusable Form Field Component

    Usage:
    <x-form-field
        name="username"
        label="Username"
        type="text"
        :value="old('username')"
        required
        help="Enter your username"
    />

    <x-form-field
        name="status"
        label="Status"
        type="select"
        :options="['1' => 'Active', '0' => 'Inactive']"
        :value="old('status')"
    />
--}}

@props([
    'name' => '',
    'label' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'help' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'options' => [],
    'multiple' => false,
    'rows' => 3,
    'size' => 'md', // sm, md, lg
    'icon' => null,
    'addon' => null,
    'class' => '',
    'containerClass' => '',
    'labelClass' => ''
])

@php
    $hasError = $errors->has($name);
    $fieldId = $name . '_' . uniqid();
    $sizeClass = $size === 'sm' ? 'form-control-sm' : ($size === 'lg' ? 'form-control-lg' : '');
@endphp

<div class="mb-3 form-field {{ $containerClass }}">
    {{-- Label --}}
    @if($label)
    <label for="{{ $fieldId }}" class="form-label {{ $labelClass }}">
        {{ $label }}
        @if($required)
            <span class="text-danger">*</span>
        @endif
    </label>
    @endif

    {{-- Input Group Wrapper --}}
    @if($icon || $addon)
    <div class="input-group">
        @if($icon)
        <span class="input-group-text">
            <i class="{{ $icon }}"></i>
        </span>
        @endif
    @endif

    {{-- Form Control --}}
    @switch($type)
        @case('select')
            <select
                name="{{ $name }}{{ $multiple ? '[]' : '' }}"
                id="{{ $fieldId }}"
                class="form-select {{ $sizeClass }} {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                {{ $multiple ? 'multiple' : '' }}
                {{ $attributes->except(['name', 'id', 'class', 'required', 'disabled', 'multiple']) }}
            >
                @if(!$multiple && !$required)
                    <option value="">-- Select {{ $label ?: $name }} --</option>
                @endif

                @foreach($options as $optionValue => $optionLabel)
                    @if(is_array($optionLabel))
                        <optgroup label="{{ $optionValue }}">
                            @foreach($optionLabel as $subValue => $subLabel)
                                <option
                                    value="{{ $subValue }}"
                                    {{ (is_array($value) ? in_array($subValue, $value) : $subValue == $value) ? 'selected' : '' }}
                                >
                                    {{ $subLabel }}
                                </option>
                            @endforeach
                        </optgroup>
                    @else
                        <option
                            value="{{ $optionValue }}"
                            {{ (is_array($value) ? in_array($optionValue, $value) : $optionValue == $value) ? 'selected' : '' }}
                        >
                            {{ $optionLabel }}
                        </option>
                    @endif
                @endforeach
            </select>
            @break

        @case('textarea')
            <textarea
                name="{{ $name }}"
                id="{{ $fieldId }}"
                rows="{{ $rows }}"
                class="form-control {{ $sizeClass }} {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                placeholder="{{ $placeholder ?: $label }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                {{ $readonly ? 'readonly' : '' }}
                {{ $attributes->except(['name', 'id', 'rows', 'class', 'placeholder', 'required', 'disabled', 'readonly']) }}
            >{{ $value }}</textarea>
            @break

        @case('checkbox')
            <div class="form-check">
                <input
                    type="checkbox"
                    name="{{ $name }}"
                    id="{{ $fieldId }}"
                    value="1"
                    class="form-check-input {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                    {{ $value ? 'checked' : '' }}
                    {{ $required ? 'required' : '' }}
                    {{ $disabled ? 'disabled' : '' }}
                    {{ $attributes->except(['name', 'id', 'value', 'class', 'checked', 'required', 'disabled']) }}
                >
                <label class="form-check-label" for="{{ $fieldId }}">
                    {{ $label }}
                    @if($required)
                        <span class="text-danger">*</span>
                    @endif
                </label>
            </div>
            @break

        @case('radio')
            @foreach($options as $optionValue => $optionLabel)
            <div class="form-check">
                <input
                    type="radio"
                    name="{{ $name }}"
                    id="{{ $fieldId }}_{{ $loop->index }}"
                    value="{{ $optionValue }}"
                    class="form-check-input {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                    {{ $optionValue == $value ? 'checked' : '' }}
                    {{ $required ? 'required' : '' }}
                    {{ $disabled ? 'disabled' : '' }}
                >
                <label class="form-check-label" for="{{ $fieldId }}_{{ $loop->index }}">
                    {{ $optionLabel }}
                </label>
            </div>
            @endforeach
            @break

        @case('file')
            <input
                type="file"
                name="{{ $name }}{{ $multiple ? '[]' : '' }}"
                id="{{ $fieldId }}"
                class="form-control {{ $sizeClass }} {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                {{ $multiple ? 'multiple' : '' }}
                {{ $attributes->except(['name', 'id', 'class', 'required', 'disabled', 'multiple']) }}
            >
            @break

        @case('password')
            <div class="password-field-container">
                <input
                    type="password"
                    name="{{ $name }}"
                    id="{{ $fieldId }}"
                    class="form-control {{ $sizeClass }} {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                    placeholder="{{ $placeholder ?: $label }}"
                    value="{{ $value }}"
                    {{ $required ? 'required' : '' }}
                    {{ $disabled ? 'disabled' : '' }}
                    {{ $readonly ? 'readonly' : '' }}
                    {{ $attributes->except(['name', 'id', 'type', 'class', 'placeholder', 'value', 'required', 'disabled', 'readonly']) }}
                >
                <button
                    type="button"
                    class="password-toggle-btn"
                    data-field-id="{{ $fieldId }}"
                    aria-label="Show password"
                >
                    <i class="fas fa-eye" id="{{ $fieldId }}_toggle"></i>
                </button>
            </div>
            @break

        @default
            <input
                type="{{ $type }}"
                name="{{ $name }}"
                id="{{ $fieldId }}"
                class="form-control {{ $sizeClass }} {{ $hasError ? 'is-invalid' : '' }} {{ $class }}"
                placeholder="{{ $placeholder ?: $label }}"
                value="{{ $value }}"
                {{ $required ? 'required' : '' }}
                {{ $disabled ? 'disabled' : '' }}
                {{ $readonly ? 'readonly' : '' }}
                {{ $attributes->except(['name', 'id', 'type', 'class', 'placeholder', 'value', 'required', 'disabled', 'readonly']) }}
            >
    @endswitch

    {{-- Close Input Group --}}
    @if($addon)
        <span class="input-group-text">{{ $addon }}</span>
    @endif

    @if($icon || $addon)
    </div>
    @endif

    {{-- Error Message --}}
    @if($hasError)
    <div class="invalid-feedback">
        {{ $errors->first($name) }}
    </div>
    @endif

    {{-- Help Text --}}
    @if($help && !$hasError)
    <div class="form-text">{{ $help }}</div>
    @endif
</div>

{{-- External CSS for clean architecture --}}
@once
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/components/form-field.css') }}">
    @endpush
@endonce

{{-- External JavaScript for clean architecture --}}
@if($type === 'password')
@once
    @push('scripts')
        <script src="{{ asset('js/components/form-field.js') }}"></script>
    @endpush
@endonce
@endif