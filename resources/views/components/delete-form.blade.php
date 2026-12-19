@props(['action'])
<form action="{{ $action }}" method="POST" class="inline-flex"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="cursor-pointer rounded-md px-2 py-1 text-sm font-medium text-red-600 transition-colors hover:bg-red-50">Delete</button>
</form>
