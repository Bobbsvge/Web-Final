@props([
    'title',
    'subtitle',
    'icon',
    'features' => [],
    'action' => 'Submit',
    'highlight' => false
])

<div
    class="relative rounded-2xl border p-8 bg-white transition-all duration-300
    {{ $highlight ? 'border-blue-600 shadow-xl scale-[1.03]' : 'hover:shadow-lg' }}"
>
    @if($highlight)
        <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-blue-600 text-white text-xs font-semibold px-4 py-1 rounded-full">
            Rekomendasi
        </span>
    @endif

    <div class="text-center space-y-6">
        <div class="text-5xl">{{ $icon }}</div>

        <div>
            <h3 class="text-xl font-semibold text-gray-900">
                {{ $title }}
            </h3>
            <p class="text-sm text-gray-500 mt-1">
                {{ $subtitle }}
            </p>
        </div>

        <ul class="text-sm text-gray-600 space-y-2 text-left">
            @foreach($features as $feature)
                <li class="flex items-start gap-2">
                    <span class="text-blue-600 mt-1">✔</span>
                    <span>{{ $feature }}</span>
                </li>
            @endforeach
        </ul>

        <a href="#"
           class="inline-block w-full mt-6 text-center px-5 py-3 rounded-xl font-medium
           {{ $highlight
                ? 'bg-blue-600 text-white hover:bg-blue-700'
                : 'bg-gray-100 text-gray-800 hover:bg-gray-200'
           }}">
            {{ $action }}
        </a>
    </div>
</div>
