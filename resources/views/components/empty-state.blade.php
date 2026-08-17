@props(['title', 'message', 'action' => null, 'actionLabel' => null])

<div {{ $attributes->class('rounded-2xl border border-dashed border-[#d8cfbb] bg-white/60 px-6 py-12 text-center') }}>
    <span class="mx-auto flex size-12 items-center justify-center rounded-full bg-[#f2e7cc] text-xl text-[#a06d14]">◇</span>
    <h3 class="mt-4 font-['Fraunces'] text-lg font-bold text-[#26372b]">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm text-stone-500">{{ $message }}</p>
    @if ($action && $actionLabel)
        <a href="{{ $action }}" class="mt-5 inline-flex rounded-xl bg-[#b97812] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#925b0c]">
            {{ $actionLabel }}
        </a>
    @endif
</div>
