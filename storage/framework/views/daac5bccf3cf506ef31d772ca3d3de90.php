<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => 'Nouveau message',
    'subtitle' => 'Envoyez un message clair et bien ciblÃ©.',
    'action',
    'method' => 'POST',
    'backUrl' => null,
    'backLabel' => 'Retour',
    'submitLabel' => 'Envoyer',
    'subjectValue' => null,
    'bodyValue' => null,
    'tabs' => [],
]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter(([
    'title' => 'Nouveau message',
    'subtitle' => 'Envoyez un message clair et bien ciblÃ©.',
    'action',
    'method' => 'POST',
    'backUrl' => null,
    'backLabel' => 'Retour',
    'submitLabel' => 'Envoyer',
    'subjectValue' => null,
    'bodyValue' => null,
    'tabs' => [],
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
use Illuminate\Support\Js;

$composerTabs = collect($tabs ?? [])->filter(function ($tab) {
    return isset($tab['key'], $tab['items']);
})->map(function ($tab) {
    return [
        'key' => (string)$tab['key'],
        'label' => $tab['label'] ?? 'Tab',
        'description' => $tab['description'] ?? '',
        'items' => collect($tab['items'])->map(function ($item) {
            $label = $item['label'] ?? data_get($item, 'name') ?? 'Entrée';
            return [
                'id' => (string)($item['id'] ?? $item['value'] ?? ''),
                'label' => $label,
                'meta' => $item['meta'] ?? data_get($item, 'meta') ?? '',
                'details' => $item['details'] ?? '',
            ];
        })->values()->all(),
        'multi' => $tab['multi'] ?? false,
        'field' => $tab['field'] ?? null,
        'placeholder' => $tab['placeholder'] ?? 'Rechercher...',
        'initialSelected' => collect($tab['initialSelected'] ?? [])->filter(fn ($value) => $value !== null && $value !== '')->map(fn ($value) => (string)$value)->values()->all(),
    ];
})->values()->all();
?>

<script>
    if (!window.messageComposer) {
        window.messageComposer = function (initialTabs = []) {
            const sanitizedTabs = Array.isArray(initialTabs)
                ? initialTabs.filter((tab) => tab && tab.key)
                : [];
            const selected = {};
            sanitizedTabs.forEach((tab) => {
                selected[tab.key] = Array.isArray(tab.initialSelected) ? [...tab.initialSelected] : [];
            });

            return {
                tabs: sanitizedTabs,
                activeTab: sanitizedTabs[0]?.key ?? null,
                searchTerm: '',
                selected,
                get currentTab() {
                    return this.tabs.find((tab) => tab.key === this.activeTab) ?? null;
                },
                get activeItems() {
                    const tab = this.currentTab;
                    if (!tab) return [];
                    const term = this.searchTerm.trim().toLowerCase();
                    return tab.items
                        .map((item) => ({
                            ...item,
                            initials: this.makeInitials(item.label),
                        }))
                        .filter((item) => {
                            if (!term) return true;
                            const meta = item.meta ? item.meta.toLowerCase() : '';
                            return item.label.toLowerCase().includes(term) || meta.includes(term);
                        });
                },
                get selectedCount() {
                    return Object.values(this.selected).reduce((total, arr) => total + (Array.isArray(arr) ? arr.length : 0), 0);
                },
                get hasSelection() {
                    return this.selectedCount > 0;
                },
                get selectedChips() {
                    const chips = [];
                    this.tabs.forEach((tab) => {
                        (this.selected[tab.key] || []).forEach((value) => {
                            const item = tab.items.find((it) => String(it.id) === String(value));
                            if (item) {
                                chips.push({
                                    tab: tab.key,
                                    tabLabel: tab.label,
                                    id: value,
                                    label: item.label,
                                });
                            }
                        });
                    });
                    return chips;
                },
                makeInitials(label) {
                    if (!label) return '';
                    const words = label.split(/\s+/).filter(Boolean);
                    if (!words.length) return '';
                    if (words.length === 1) {
                        return words[0].slice(0, 2).toUpperCase();
                    }
                    return (words[0][0] + words[1][0]).toUpperCase();
                },
                setTab(key) {
                    if (this.activeTab === key) return;
                    this.activeTab = key;
                    this.searchTerm = '';
                },
                toggleSelection(tabKey, itemId) {
                    const tab = this.tabs.find((t) => t.key === tabKey);
                    if (!tab) return;
                    const normalizedId = String(itemId);
                    const current = this.selected[tabKey] || [];
                    if (tab.multi) {
                        if (current.includes(normalizedId)) {
                            this.selected[tabKey] = current.filter((value) => value !== normalizedId);
                        } else {
                            this.selected[tabKey] = [...current, normalizedId];
                        }
                    } else {
                        this.selected[tabKey] = current[0] === normalizedId ? [] : [normalizedId];
                    }
                },
                deselect(tabKey, itemId) {
                    this.toggleSelection(tabKey, itemId);
                },
                selectAll(tabKey) {
                    const tab = this.tabs.find((t) => t.key === tabKey);
                    if (!tab) return;
                    if (!tab.multi) {
                        this.selected[tabKey] = tab.items.length ? [String(tab.items[0].id)] : [];
                        return;
                    }
                    this.selected[tabKey] = tab.items.map((item) => String(item.id));
                },
                clearSelection(tabKey) {
                    if (!(tabKey in this.selected)) return;
                    this.selected[tabKey] = [];
                },
            };
        };
    }
</script>

<div
    x-data="messageComposer(<?php echo e(Js::from($composerTabs)); ?>)"
    class="bg-slate-50 py-8"
>
    <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
        <section class="rounded-[32px] bg-gradient-to-r from-indigo-600 via-sky-500 to-cyan-500 p-6 text-white shadow-[0_30px_80px_-40px_rgba(15,23,42,0.8)]">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-white/30 shadow-lg">
                    <svg class="h-6 w-6 text-white" viewBox="0 0 24 24" fill="none">
                        <path d="M4 8h16M4 12h14M4 16h10" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-[0.4em] text-white/80">Messagerie</p>
                    <h1 class="text-3xl font-semibold leading-tight"><?php echo e($title); ?></h1>
                    <p class="text-sm text-white/90"><?php echo e($subtitle); ?></p>
                </div>
                <?php if(!empty($backUrl)): ?>
                    <a
                        href="<?php echo e($backUrl); ?>"
                        class="ml-auto inline-flex items-center justify-center gap-1 rounded-2xl border border-white/40 bg-white/20 px-4 py-2 text-sm font-semibold text-white transition hover:bg-white/30 hover:text-slate-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-white"
                    >
                        <span aria-hidden="true">←</span>
                        <?php echo e($backLabel); ?>

                    </a>
                <?php endif; ?>
            </div>
        </section>

        <section class="rounded-[32px] border border-slate-100 bg-white/90 p-5 shadow-[0_40px_70px_-45px_rgba(15,23,42,0.9)]">
            <form
                action="<?php echo e($action); ?>"
                method="POST"
                class="grid gap-6 pt-1 lg:grid-cols-[minmax(0,1.15fr)_minmax(320px,0.85fr)]"
            >
                <?php echo csrf_field(); ?>
                <?php if(strtoupper($method ?? 'POST') !== 'POST'): ?>
                    <?php echo method_field($method); ?>
                <?php endif; ?>

                <div class="space-y-4 rounded-3xl border border-slate-100 bg-white/90 p-6 shadow-sm">
                    <?php if($errors->any()): ?>
                        <div class="rounded-2xl border border-rose-100 bg-rose-50/80 p-4 text-sm text-rose-700 shadow-sm">
                            <div class="font-semibold text-rose-700">Erreurs détectées</div>
                            <ul class="mt-2 list-disc space-y-1 pl-4 text-xs text-rose-700">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Sujet</label>
                        <input
                            name="subject"
                            value="<?php echo e(old('subject', $subjectValue ?? '')); ?>"
                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                            placeholder="Résumé bref du message"
                        />
                        <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="space-y-2">
                        <label class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Message</label>
                        <textarea
                            name="body"
                            rows="9"
                            class="min-h-[220px] w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 transition focus:outline-none focus:ring-2 focus:ring-indigo-400/70"
                            placeholder="Détaillez votre message..."
                        ><?php echo e(old('body', $bodyValue ?? '')); ?></textarea>
                        <?php $__errorArgs = ['body'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <p class="text-xs text-rose-600"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button
                            type="submit"
                            class="inline-flex grow items-center justify-center rounded-2xl bg-gradient-to-r from-indigo-600 to-sky-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/40 transition hover:-translate-y-0.5 hover:shadow-indigo-500/60 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-500 disabled:cursor-not-allowed disabled:bg-slate-300 disabled:shadow-none"
                            :disabled="!hasSelection"
                        >
                            <?php echo e($submitLabel); ?>

                        </button>
                    </div>
                </div>

                <div class="space-y-4 rounded-3xl border border-slate-100 bg-slate-50/80 p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-[0.3em] text-slate-500">Destinataires</div>
                            <p class="text-sm font-semibold text-slate-900" x-text="selectedCount + ' sélectionné(s)'"></p>
                        </div>
                        <div class="flex flex-wrap gap-2 text-xs font-semibold text-slate-600">
                            <button
                                type="button"
                                class="rounded-full bg-white px-3 py-1 transition hover:bg-white/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-400/70"
                                @click="selectAll(activeTab)"
                            >
                                Tout
                            </button>
                            <button
                                type="button"
                                class="rounded-full bg-white px-3 py-1 transition hover:bg-white/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-400/70"
                                @click="clearSelection(activeTab)"
                            >
                                Effacer
                            </button>
                        </div>
                    </div>

                    <div class="min-h-[52px]">
                        <template x-for="chip in selectedChips" :key="chip.tab + chip.id">
                            <span class="inline-flex items-center gap-2 rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-100">
                                <span x-text="chip.label"></span>
                                <button
                                    type="button"
                                    class="rounded-full p-1 text-indigo-500 transition hover:text-indigo-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-400/70"
                                    @click="deselect(chip.tab, chip.id)"
                                >
                                    &times;
                                </button>
                            </span>
                        </template>
                        <p
                            class="text-xs text-slate-400"
                            x-show="selectedCount === 0"
                        >
                            Choisissez une classe ou plusieurs personnes.
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white px-3 py-2 shadow-inner">
                        <div class="relative flex items-center">
                            <svg class="absolute left-3 h-4 w-4 text-slate-400" viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2"></circle>
                                <path d="M16 16l4.5 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                            </svg>
                            <input
                                x-model="searchTerm"
                                type="search"
                                placeholder="Rechercher un destinataire"
                                class="w-full rounded-2xl bg-transparent pl-10 text-sm text-slate-700 outline-none transition focus:ring-2 focus:ring-indigo-300"
                            />
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <template x-for="tab in tabs" :key="tab.key">
                            <button
                                type="button"
                                class="rounded-full border px-4 py-1 text-xs font-semibold uppercase tracking-[0.3em] transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-400/70"
                                :class="{
                                    'border-indigo-500 bg-indigo-50 text-indigo-600': activeTab === tab.key,
                                    'border-slate-200 bg-white text-slate-600 hover:border-indigo-200': activeTab !== tab.key
                                }"
                                @click="setTab(tab.key)"
                            >
                                <span x-text="tab.label"></span>
                            </button>
                        </template>
                    </div>

                    <div class="max-h-[320px] overflow-y-auto rounded-2xl border border-slate-200 bg-white p-3">
                        <template x-if="activeItems.length === 0">
                            <p class="text-center text-xs text-slate-400">Aucun destinataire disponible.</p>
                        </template>
                        <template x-for="item in activeItems" :key="item.id">
                            <button
                                type="button"
                                class="flex w-full items-center gap-3 rounded-2xl border px-3 py-2 text-left transition hover:-translate-y-0.5 hover:border-indigo-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-indigo-400/70"
                                :class="selected[activeTab]?.includes(String(item.id)) ? 'border-indigo-400 bg-indigo-50 shadow-[0_10px_30px_-20px_rgba(37,99,235,0.8)]' : 'border-slate-200 bg-white'"
                                @click="toggleSelection(activeTab, item.id)"
                            >
                                <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-indigo-50 text-sm font-semibold text-indigo-700 shadow-inner">
                                    <span x-text="item.initials"></span>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-slate-900" x-text="item.label"></p>
                                    <p class="text-xs text-slate-400" x-text="item.meta"></p>
                                </div>
                                <svg
                                    class="h-4 w-4 text-indigo-500"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    :class="selected[activeTab]?.includes(String(item.id)) ? 'opacity-100' : 'opacity-0'"
                                >
                                    <path d="M5 13l4 4 10-10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </template>
                    </div>

                    <template x-for="tab in tabs" :key="tab.key + '-hidden'">
                        <template x-if="tab.field">
                            <template x-for="value in selected[tab.key]" :key="tab.key + '-' + value">
                                <input type="hidden" :name="tab.field" :value="value" />
                            </template>
                        </template>
                    </template>
                </div>
            </form>
        </section>
    </div>

</div>
<?php /**PATH C:\xampp\htdocs\schoolapp\resources\views\components\messaging-composer.blade.php ENDPATH**/ ?>