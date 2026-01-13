@props(['title', 'desc', 'route'])

<a href="{{ route($route) }}"
   class="block p-6 border border-gray-200 rounded-xl bg-white
          hover:bg-blue-50 hover:border-blue-300 hover:shadow-md
          transition duration-200 group">
    <h4 class="font-bold text-lg text-blue-900 group-hover:text-blue-700">
        {{ $title }}
    </h4>
    <p class="text-sm text-slate-500 mt-2 group-hover:text-slate-600">
        {{ $desc }}
    </p>
</a>