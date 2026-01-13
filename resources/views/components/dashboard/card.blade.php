@props(['title', 'value', 'icon', 'highlight' => false])

<div class="rounded-xl p-6 shadow-md transition-all duration-200 hover:shadow-lg border-l-4
    {{ $highlight 
        ? 'bg-blue-50 border-orange-500' 
        : 'bg-white border-blue-800' }}">
    
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium {{ $highlight ? 'text-blue-800' : 'text-slate-500' }}">
                {{ $title }}
            </p>
            <h2 class="text-2xl font-bold mt-1 text-blue-900">{{ $value }}</h2>
        </div>
        <div class="text-3xl p-3 rounded-full {{ $highlight ? 'bg-white text-orange-500' : 'bg-blue-50 text-blue-700' }}">
            {{ $icon }}
        </div>
    </div>
</div>