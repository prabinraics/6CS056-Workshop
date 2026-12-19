@php
    $course = $course ?? new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" />
<x-form-textarea name="description" label="Description" :value="$course->description" />

<div class="grid grid-cols-1 gap-x-4 md:grid-cols-2">
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" :value="$course->duration" />
    <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0" :value="$course->fee" />
</div>

<div class="mb-4">
    <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
    <select id="difficulty" name="difficulty" @class([
        'block w-full rounded-md border bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:outline-none focus:ring-2',
        'border-red-500 focus:border-red-500 focus:ring-red-200' => $errors->has('difficulty'),
        'border-gray-300 focus:border-blue-500 focus:ring-blue-200' => ! $errors->has('difficulty'),
    ])>
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4 flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
           class="h-4 w-4 cursor-pointer rounded border-gray-300 accent-blue-600"
           @checked(old('is_active', $course->is_active))>
    <label for="is_active" class="cursor-pointer text-sm font-medium text-gray-700">Active</label>
</div>
