@php
    use Illuminate\Support\Str;
@endphp

<div class="flex items-center space-x-2" title="{{ $getState() }}">
    <img
        src="{{ $record->profile_photo_url }}"
        alt="{{ $record->name }}"
        class="h-10 w-10 rounded-full object-cover shadow-md border-2 border-gray-200"
    >

    <span
        class="px-2 py-1 text-xs font-semibold rounded-full
        bg-gray-700 text-white"
    >
        {{ Str::headline($record->getRoleNames()->implode(', ')) }}
    </span>
</div>
