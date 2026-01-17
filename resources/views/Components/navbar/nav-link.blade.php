<a {{ $attributes }}
   class="px-4 py-2 text-sm font-medium transition-colors
   {{ request()->fullUrlIs(url($href))
        ? 'text-blue-900 border-b-2 border-blue-900'
        : 'text-gray-700 hover:text-blue-900' }}">
    {{ $slot }}
</a>

