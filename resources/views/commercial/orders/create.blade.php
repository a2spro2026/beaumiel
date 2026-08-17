@extends('layouts.commercial')

@section('title', 'Nouvelle commande')
@section('page-title', 'Nouvelle commande')
@section('eyebrow', 'Ventes')

@section('content')
    <form id="order-form" method="POST" action="{{ route('commercial.orders.store') }}" class="grid gap-6 xl:grid-cols-[1fr_340px]">
        @csrf

        <div class="space-y-6">
            <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#f1d99e] font-bold text-[#6d470b]">1</span>
                    <div>
                        <h2 class="font-['Fraunces'] text-lg font-bold">Client</h2>
                        <p class="text-xs text-stone-500">Sélectionnez un client existant ou créez-le rapidement.</p>
                    </div>
                </div>

                <div class="mb-5 flex flex-wrap gap-3">
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#ded6c4] px-4 py-3 text-sm">
                        <input type="radio" name="client_mode" value="existing" @checked(old('client_mode', 'existing') === 'existing')>
                        Client existant
                    </label>
                    <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-[#ded6c4] px-4 py-3 text-sm">
                        <input type="radio" name="client_mode" value="new" @checked(old('client_mode') === 'new')>
                        Nouveau client
                    </label>
                </div>

                <div id="existing-client-fields">
                    <label for="client-search" class="mb-2 block text-sm font-semibold">Rechercher un client</label>
                    <input id="client-search" type="search" placeholder="Nom, téléphone ou ville" class="mb-3 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 text-sm outline-none focus:border-[#b97812] focus:ring-2 focus:ring-amber-100">
                    <select id="client-id" name="client_id" class="w-full rounded-xl border border-[#dcd4c2] bg-white px-4 py-3 text-sm">
                        <option value="">Sélectionner un client</option>
                        @foreach ($clients as $client)
                            <option
                                value="{{ $client->id }}"
                                data-search="{{ mb_strtolower($client->name.' '.$client->phone.' '.$client->city) }}"
                                @selected((string) old('client_id', request('client_id')) === (string) $client->id)
                            >
                                {{ $client->name }} — {{ $client->phone }}{{ $client->city ? ' · '.$client->city : '' }}
                            </option>
                        @endforeach
                    </select>
                    @if ($clients->isEmpty())
                        <p class="mt-2 text-sm text-amber-700">Aucun client actif. Utilisez l’option « Nouveau client ».</p>
                    @endif
                </div>

                <div id="new-client-fields" class="hidden grid gap-4 md:grid-cols-2">
                    <label class="text-sm font-semibold">
                        Nom complet *
                        <input name="new_client_name" value="{{ old('new_client_name') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">
                        Téléphone *
                        <input name="new_client_phone" value="{{ old('new_client_phone') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">
                        Email
                        <input type="email" name="new_client_email" value="{{ old('new_client_email') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">
                        Ville
                        <input name="new_client_city" value="{{ old('new_client_city') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold md:col-span-2">
                        Adresse
                        <input name="new_client_address" value="{{ old('new_client_address') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                </div>
            </section>

            <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5 flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-3">
                        <span class="flex size-9 items-center justify-center rounded-full bg-[#f1d99e] font-bold text-[#6d470b]">2</span>
                        <div>
                            <h2 class="font-['Fraunces'] text-lg font-bold">Produits</h2>
                            <p class="text-xs text-stone-500">Le prix appliqué provient du format sélectionné.</p>
                        </div>
                    </div>
                    <button id="add-item" type="button" class="rounded-xl border border-[#b97812] px-4 py-2.5 text-sm font-semibold text-[#8a590c] hover:bg-amber-50">
                        + Ajouter une ligne
                    </button>
                </div>

                @if ($formats->isEmpty())
                    <x-empty-state title="Aucun format disponible" message="Aucun produit actif n’est actuellement disponible à la vente." />
                @else
                    <div id="items-container" class="space-y-3"></div>
                @endif
            </section>

            <section class="rounded-2xl border border-[#e2dac8] bg-white p-5 shadow-sm md:p-6">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex size-9 items-center justify-center rounded-full bg-[#f1d99e] font-bold text-[#6d470b]">3</span>
                    <div>
                        <h2 class="font-['Fraunces'] text-lg font-bold">Livraison</h2>
                        <p class="text-xs text-stone-500">Les champs vides reprendront les informations du client.</p>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-2">
                    <label class="text-sm font-semibold">Nom destinataire
                        <input name="delivery_name" value="{{ old('delivery_name') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Téléphone
                        <input name="delivery_phone" value="{{ old('delivery_phone') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Ville
                        <input name="delivery_city" value="{{ old('delivery_city') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold">Adresse
                        <input name="delivery_address" value="{{ old('delivery_address') }}" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">
                    </label>
                    <label class="text-sm font-semibold md:col-span-2">Remarque de livraison
                        <textarea name="delivery_notes" rows="3" class="mt-2 w-full rounded-xl border border-[#dcd4c2] px-4 py-3 font-normal">{{ old('delivery_notes') }}</textarea>
                    </label>
                </div>
            </section>
        </div>

        <aside class="h-fit rounded-2xl border border-[#d7c8a8] bg-[#fffaf0] p-5 shadow-sm xl:sticky xl:top-28">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-[#a06d14]">Récapitulatif</p>
            <h2 class="mt-2 font-['Fraunces'] text-xl font-bold">Votre commande</h2>
            <div id="summary-items" class="my-5 space-y-3 border-y border-[#e5dac1] py-5 text-sm">
                <p class="text-stone-500">Ajoutez un produit pour calculer le total.</p>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-stone-500">Sous-total</span><strong id="subtotal">0,00 DH</strong></div>
                <label class="flex items-center justify-between gap-4">
                    <span class="text-stone-500">Remise</span>
                    <input id="discount" type="number" name="discount_total" value="{{ old('discount_total', 0) }}" min="0" step="0.01" class="w-28 rounded-lg border border-[#dcd4c2] px-3 py-2 text-right font-semibold">
                </label>
                <div class="flex justify-between border-t border-[#e5dac1] pt-4 text-lg">
                    <span class="font-['Fraunces'] font-bold">Total</span>
                    <strong id="grand-total" class="font-['Fraunces'] text-xl text-[#80540e]">0,00 DH</strong>
                </div>
            </div>
            <button type="submit" @disabled($formats->isEmpty()) class="mt-6 w-full rounded-xl bg-[#b97812] px-5 py-3.5 font-semibold text-white shadow-lg shadow-amber-900/10 transition hover:bg-[#925b0c] disabled:cursor-not-allowed disabled:opacity-40">
                Confirmer la commande
            </button>
            <p class="mt-3 text-center text-xs text-stone-500">La commande sera enregistrée au statut « Nouvelle ». Aucun stock ne sera déduit.</p>
        </aside>
    </form>

    @if ($formats->isNotEmpty())
        <template id="item-template">
            <div class="item-row grid gap-3 rounded-xl border border-[#e4ddcc] bg-[#fcfaf5] p-4 md:grid-cols-[1fr_110px_130px_auto] md:items-end">
                <label class="text-sm font-semibold">Produit et format
                    <select data-field="format" class="mt-2 w-full rounded-xl border border-[#dcd4c2] bg-white px-4 py-3 font-normal">
                        <option value="">Sélectionner</option>
                        @foreach ($formats as $format)
                            <option value="{{ $format->id }}" data-price="{{ $format->price }}">
                                {{ $format->product->name }} — {{ $format->label }} · {{ number_format((float) $format->price, 2, ',', ' ') }} DH
                            </option>
                        @endforeach
                    </select>
                </label>
                <label class="text-sm font-semibold">Quantité
                    <input data-field="quantity" type="number" min="1" max="10000" value="1" class="mt-2 w-full rounded-xl border border-[#dcd4c2] bg-white px-4 py-3 font-normal">
                </label>
                <div>
                    <p class="text-sm font-semibold">Total ligne</p>
                    <p data-field="line-total" class="mt-2 rounded-xl bg-[#eee6d5] px-4 py-3 text-right font-bold">0,00 DH</p>
                </div>
                <button data-action="remove" type="button" class="rounded-xl border border-red-200 px-3 py-3 text-sm font-semibold text-red-700 hover:bg-red-50">Retirer</button>
            </div>
        </template>
    @endif
@endsection

@push('scripts')
    <script>
        (() => {
            const container = document.getElementById('items-container');
            const template = document.getElementById('item-template');
            const addButton = document.getElementById('add-item');
            const discountInput = document.getElementById('discount');
            const oldItems = @json(old('items', []));
            let nextIndex = 0;

            const money = (value) => new Intl.NumberFormat('fr-FR', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            }).format(value) + ' DH';

            const escapeHtml = (value) => {
                const element = document.createElement('div');
                element.textContent = value;
                return element.innerHTML;
            };

            const updateNames = () => {
                container?.querySelectorAll('.item-row').forEach((row, index) => {
                    row.querySelector('[data-field="format"]').name = `items[${index}][product_format_id]`;
                    row.querySelector('[data-field="quantity"]').name = `items[${index}][quantity]`;
                });
            };

            const updateSummary = () => {
                const rows = [...(container?.querySelectorAll('.item-row') ?? [])];
                let subtotal = 0;
                const summary = [];

                rows.forEach((row) => {
                    const select = row.querySelector('[data-field="format"]');
                    const quantity = Math.max(1, Number(row.querySelector('[data-field="quantity"]').value || 1));
                    const option = select.selectedOptions[0];
                    const price = Number(option?.dataset.price || 0);
                    const total = price * quantity;
                    subtotal += total;
                    row.querySelector('[data-field="line-total"]').textContent = money(total);

                    if (select.value) {
                        summary.push(`<div class="flex justify-between gap-3"><span class="truncate">${escapeHtml(option.textContent.trim())} × ${quantity}</span><strong class="whitespace-nowrap">${money(total)}</strong></div>`);
                    }
                });

                const discount = Math.max(0, Number(discountInput?.value || 0));
                document.getElementById('summary-items').innerHTML = summary.length
                    ? summary.join('')
                    : '<p class="text-stone-500">Ajoutez un produit pour calculer le total.</p>';
                document.getElementById('subtotal').textContent = money(subtotal);
                document.getElementById('grand-total').textContent = money(Math.max(0, subtotal - discount));
            };

            const addRow = (values = {}) => {
                if (!template || !container) return;
                const row = template.content.firstElementChild.cloneNode(true);
                const select = row.querySelector('[data-field="format"]');
                const quantity = row.querySelector('[data-field="quantity"]');
                select.value = values.product_format_id ?? '';
                quantity.value = values.quantity ?? 1;

                row.addEventListener('input', updateSummary);
                row.addEventListener('change', updateSummary);
                row.querySelector('[data-action="remove"]').addEventListener('click', () => {
                    row.remove();
                    updateNames();
                    updateSummary();
                });

                container.appendChild(row);
                nextIndex++;
                updateNames();
                updateSummary();
            };

            addButton?.addEventListener('click', () => addRow());
            discountInput?.addEventListener('input', updateSummary);

            if (oldItems.length) {
                oldItems.forEach(addRow);
            } else if (template) {
                addRow();
            }

            const toggleClientMode = () => {
                const mode = document.querySelector('input[name="client_mode"]:checked')?.value;
                document.getElementById('existing-client-fields')?.classList.toggle('hidden', mode !== 'existing');
                document.getElementById('new-client-fields')?.classList.toggle('hidden', mode !== 'new');
            };

            document.querySelectorAll('input[name="client_mode"]').forEach((radio) => radio.addEventListener('change', toggleClientMode));
            toggleClientMode();

            document.getElementById('client-search')?.addEventListener('input', (event) => {
                const term = event.target.value.toLocaleLowerCase('fr').trim();
                document.querySelectorAll('#client-id option[data-search]').forEach((option) => {
                    option.hidden = term !== '' && !option.dataset.search.includes(term);
                });
            });

            document.getElementById('order-form')?.addEventListener('submit', (event) => {
                if (!window.confirm('Confirmer la création de cette commande au statut « Nouvelle » ?')) {
                    event.preventDefault();
                }
            });
        })();
    </script>
@endpush
