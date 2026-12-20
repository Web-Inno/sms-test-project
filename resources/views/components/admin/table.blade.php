@props(['items' => null])

<div class="glass-panel rounded-3xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-200/60 text-sm">
            {{ $slot }}
        </table>
    </div>
    @if ($items && method_exists($items, 'hasPages') && $items->hasPages())
        <div class="px-4 sm:px-6 py-3 sm:py-4 border-t border-white/70 bg-white/35 overflow-x-auto">
            {{ $items->links() }}
        </div>
    @endif
</div>
