@props(['name', 'label', 'type' => 'text', 'value' => ''])

<div class="mb-5">

    <label for="{{ $name }}"
           class="block mb-2 text-sm font-semibold text-stone-700">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'block w-full px-4 py-2.5 bg-white
                        border rounded-md text-sm text-stone-800
                        placeholder:text-stone-400
                        focus:outline-none focus:ring-2
                        focus:ring-teal-100 focus:border-teal-600
                        transition-colors ' .
                        ($errors->has($name)
                            ? 'border-red-500'
                            : 'border-stone-300')
        ]) }}
    >

    @error($name)
        <p class="mt-2 text-xs font-medium text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>