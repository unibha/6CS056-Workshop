@props(['type' => 'success'])

@if(session($type))

    <div role="alert"
         class="mb-6 flex items-start gap-3 rounded-md
                border border-green-200 border-l-4
                border-l-green-600 bg-green-50
                px-4 py-3 text-sm text-green-800">

        <span class="font-semibold shrink-0">
            Success!
        </span>

        <span class="break-words">
            {{ session($type) }}
        </span>

    </div>

@endif