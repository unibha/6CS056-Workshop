@props(['action'])

<form action="{{ $action }}" method="POST" class="inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="bg-red-50 text-red-700 border border-red-200
                   px-4 py-2 rounded-md text-sm font-medium
                   cursor-pointer hover:bg-red-100 transition-colors">
        Delete
    </button>

</form>