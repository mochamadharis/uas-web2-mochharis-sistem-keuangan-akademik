@props(['title', 'action' => null, 'actionText' => null])

<div class="bg-white dark:bg-gray-800 shadow rounded-xl p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-semibold">{{ $title }}</h2>

        @if($action)
            <a href="{{ $action }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                {{ $actionText }}
            </a>
        @endif
    </div>

    {{ $slot }}
</div>