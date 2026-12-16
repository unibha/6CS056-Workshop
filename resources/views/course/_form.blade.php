@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input
    name="name"
    label="Name"
    :value="$course->name"
/>

<x-form-textarea
    name="description"
    label="Description"
    :value="$course->description"
/>

<x-form-input
    name="duration"
    label="Duration (weeks)"
    type="number"
    min="1"
    :value="$course->duration"
/>

<x-form-input
    name="fee"
    label="Fee"
    type="number"
    step="0.01"
    min="0"
    :value="$course->fee"
/>

<div class="mb-5">

    <label for="difficulty"
           class="block mb-2 text-sm font-semibold text-stone-700">
        Difficulty
    </label>

    <select id="difficulty"
            name="difficulty"
            class="block w-full px-4 py-2.5 bg-white
                   border border-stone-300 rounded-md
                   text-sm text-stone-800
                   focus:outline-none focus:border-teal-600
                   focus:ring-2 focus:ring-teal-100">

        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option
                value="{{ $level }}"
                @selected(old('difficulty', $course->difficulty) === $level)
            >
                {{ $level }}
            </option>
        @endforeach

    </select>

    @error('difficulty')
        <p class="mt-2 text-xs font-medium text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>

<div class="mb-5 flex items-center gap-3">

    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="w-4 h-4 accent-teal-700 rounded
               border-stone-300 cursor-pointer"
        @checked(old('is_active', $course->is_active))
    >

    <label for="is_active"
           class="text-sm font-medium text-stone-700">
        Active
    </label>

</div>