@props([
    'headers' => [],
    'striped' => true,
    'hover' => true,
])

<div class="overflow-x-auto rounded-xl border border-outline-variant/20">
    <table class="w-full text-left">
        <thead class="bg-surface-container-low border-b border-outline-variant/30">
            <tr>
                @foreach ($headers as $header)
                    <th class="px-4 py-3 font-label-md text-label-md text-on-surface-variant">{{ $header }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/20">
            {{ $slot }}
        </tbody>
    </table>
</div>
