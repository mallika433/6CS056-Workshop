@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="form-group mb-4">
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>

    <input type="{{ $type }}" id="{{ $name }}" name="{{ $name }}"
           value="{{ old($name, $value) }}"
           {{ $attributes }}
           class="block w-full border border-gray-300 rounded-md bg-white px-3 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none">

    @error($name)
        <p class="error text-sm text-red-600 mt-1">{{ $message }}</p>
    @enderror
</div>
