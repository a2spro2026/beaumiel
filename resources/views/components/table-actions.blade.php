@props([
    'view' => null,
    'edit' => null,
    'delete' => null,
    'deleteConfirm' => 'Supprimer cet élément ? Les données historiques restent conservées.',
    'hide' => null,
    'hidden' => false,
])

<div class="table-actions">
    @if ($view)
        <a href="{{ $view }}" class="table-action" title="Voir" aria-label="Voir">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.3 12s3.5-7 9.7-7 9.7 7 9.7 7-3.5 7-9.7 7-9.7-7-9.7-7Z"/>
                <circle cx="12" cy="12" r="2.4" stroke-width="1.8"/>
            </svg>
        </a>
    @endif

    @if ($edit)
        <a href="{{ $edit }}" class="table-action" title="Modifier" aria-label="Modifier">
            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 17.3V20h2.7L18.1 8.6a1.9 1.9 0 0 0-2.7-2.7L4 17.3Z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m13.8 6.1 4.1 4.1"/>
            </svg>
        </a>
    @endif

    @if ($hide)
        <form method="POST" action="{{ $hide }}" class="inline">
            @csrf
            @method('PATCH')
            <button
                type="submit"
                class="table-action"
                title="{{ $hidden ? 'Afficher' : 'Masquer' }}"
                aria-label="{{ $hidden ? 'Afficher' : 'Masquer' }}"
                onclick="return confirm({{ json_encode($hidden ? 'Réafficher ce produit sur la vitrine ?' : 'Masquer ce produit de la vitrine ?') }})"
            >
                @if ($hidden)
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.3 12s3.5-7 9.7-7 9.7 7 9.7 7-3.5 7-9.7 7-9.7-7-9.7-7Z"/>
                        <circle cx="12" cy="12" r="2.4" stroke-width="1.8"/>
                    </svg>
                @else
                    <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3l18 18M9.9 9.9A3 3 0 0 0 14 14M6.1 6.1C4 7.7 2.3 12 2.3 12s3.5 7 9.7 7c2 0 3.7-.6 5.1-1.5M17.9 17.9C20 16.3 21.7 12 21.7 12S18.2 5 12 5c-.7 0-1.4.1-2 .2"/>
                    </svg>
                @endif
            </button>
        </form>
    @endif

    @if ($delete)
        <form method="POST" action="{{ $delete }}" class="inline">
            @csrf
            @method('PATCH')
            <button
                type="submit"
                class="table-action table-action-danger"
                title="Supprimer"
                aria-label="Supprimer"
                onclick="return confirm({{ json_encode($deleteConfirm) }})"
            >
                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 7h14M10 7V5h4v2m-7 0 1 13h8l1-13"/>
                </svg>
            </button>
        </form>
    @endif
</div>
