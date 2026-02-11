@extends('frontend')

@section('title', 'Demande de visa – Formulaire')

@section('hero')
<div class="relative overflow-hidden">
    <div class="absolute inset-0">
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-emerald-400/30 blur-3xl"></div>
        <div class="absolute top-10 -right-28 w-96 h-96 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="absolute bottom-0 left-1/3 w-[30rem] h-[30rem] rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 opacity-95"></div>
    </div>

    <div class="relative max-w-6xl mx-auto px-4 py-10">
        <div class="flex items-center gap-3 mb-4">
            <a href="{{ route('user.dashboard') }}"
               class="text-white/90 hover:text-emerald-200 inline-flex items-center gap-2 transition">
                <span class="text-xl">←</span> Retour au tableau de bord
            </a>
            <span class="text-white/40">•</span>
            <span class="text-emerald-200 font-semibold">Dossier {{ $application->reference }}</span>
            <span class="text-white/40">•</span>
            <span class="text-white/80">Statut: <span class="font-semibold">{{ $application->status }}</span></span>
        </div>

        <h1 class="text-3xl md:text-5xl font-extrabold text-white tracking-tight">
            Formulaire de demande <span class="text-emerald-200">VizaFlow</span>
        </h1>
        <p class="mt-3 text-white/80 max-w-2xl">
            Expérience type TLSContact : étapes guidées, mais sur une seule page. Sauvegarde automatique premium.
        </p>

        <div class="mt-6 flex flex-wrap items-center gap-3">
            <div class="px-4 py-2 rounded-2xl bg-white/10 border border-white/10 text-white/90 backdrop-blur">
                Progression : <span class="font-semibold" x-text="progress + '%'">{{ (int) ($application->progress_percentage ?? 0) }}%</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/10 border border-white/10 text-white/90 backdrop-blur">
                Paiement : <span class="font-semibold">{{ $application->payment_status ?? 'unpaid' }}</span>
            </div>
            <div class="px-4 py-2 rounded-2xl bg-white/10 border border-white/10 text-white/90 backdrop-blur">
                Pays ID : <span class="font-semibold">{{ $application->country_id }}</span> • Visa ID : <span class="font-semibold">{{ $application->visa_type_id }}</span>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
@php
    $step = (int) request('step', 1);
    $meta = is_array($application->metadata) ? $application->metadata : [];
@endphp

<div class="max-w-6xl mx-auto px-4 py-10"
     x-data="visaWizard({{ $step }}, {{ (int) ($application->progress_percentage ?? 0) }}, '{{ route('user.applications.wizard.autosave', $application) }}')"
     x-init="init()">

    @if(session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 text-emerald-900 px-5 py-4 shadow-sm">
            <div class="font-semibold">✅ {{ session('success') }}</div>
        </div>
    @endif

    <div class="grid lg:grid-cols-12 gap-6">

        <!-- Left sticky panel -->
        <aside class="lg:col-span-4">
            <div class="sticky top-6 space-y-5">

                <div class="rounded-3xl border border-slate-200 bg-white shadow-xl overflow-hidden">
                    <div class="p-6 bg-gradient-to-br from-slate-900 to-slate-800 text-white relative">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <div class="text-sm text-white/70">Assistant</div>
                                <div class="text-xl font-bold">Check-list dossier</div>
                                <div class="mt-3 text-white/80 text-sm">
                                    Navigation étapes (TLSContact) + autosave silencieux.
                                </div>
                            </div>

                            <!-- Autosave badge -->
                            <div class="px-3 py-1.5 rounded-2xl text-xs font-semibold border border-white/10 bg-white/10 backdrop-blur">
                                <span x-show="saveState==='idle'">🟢 Prêt</span>
                                <span x-show="saveState==='saving'">⏳ Sauvegarde…</span>
                                <span x-show="saveState==='saved'">✅ Sauvegardé</span>
                                <span x-show="saveState==='error'">⚠️ Erreur</span>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="h-2 bg-white/10 rounded-full overflow-hidden">
                                <div class="h-2 bg-emerald-400 rounded-full transition-all duration-500"
                                     :style="`width:${Math.round((step/5)*100)}%`"></div>
                            </div>
                            <div class="mt-2 flex justify-between text-xs text-white/70">
                                <span x-text="labels[step]"></span>
                                <span x-text="Math.round((step/5)*100) + '%'"></span>
                            </div>
                        </div>
                    </div>

                    <div class="p-4">
                        <template x-for="i in 5" :key="i">
                            <button type="button"
                                    class="w-full text-left px-4 py-3 rounded-2xl border mb-2 transition flex items-start gap-3"
                                    :class="i === step
                                        ? 'border-emerald-300 bg-emerald-50'
                                        : 'border-slate-200 hover:bg-slate-50' "
                                    @click="go(i)">
                                <div class="mt-0.5 w-8 h-8 rounded-xl flex items-center justify-center font-bold"
                                     :class="i === step ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-700'">
                                    <span x-text="i"></span>
                                </div>
                                <div>
                                    <div class="font-semibold text-slate-900" x-text="labels[i]"></div>
                                    <div class="text-xs text-slate-500" x-text="hints[i]"></div>
                                </div>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white shadow-lg p-5">
                    <div class="text-sm text-slate-500">Astuce</div>
                    <div class="font-semibold text-slate-900 mt-1">WOW++</div>
                    <div class="text-sm text-slate-600 mt-2">
                        Tape → autosave. Clique “Suivant” → validation + passage étape.
                    </div>
                    <div class="text-xs text-slate-500 mt-2" x-show="lastSavedAt">
                        Dernière sauvegarde : <span class="font-semibold" x-text="lastSavedAt"></span>
                    </div>
                </div>

            </div>
        </aside>

        <!-- Main -->
        <main class="lg:col-span-8">
            <form x-ref="form" method="POST" action="{{ route('user.applications.wizard.update', $application) }}" class="space-y-6"
                  @input.debounce.650ms="autosave()"
                  @change.debounce.650ms="autosave()">
                @csrf
                @method('PUT')

                <input type="hidden" name="current_step" :value="step">

                <!-- Top stepper -->
                <div class="rounded-3xl border border-slate-200 bg-white shadow-xl p-5">
                    <div class="flex items-center justify-between gap-2">
                        <template x-for="i in 5" :key="i">
                            <button type="button"
                                    class="flex-1 px-3 py-2 rounded-2xl border text-left transition"
                                    :class="i === step ? 'border-emerald-300 bg-emerald-50' : 'border-slate-200 hover:bg-slate-50'"
                                    @click="go(i)">
                                <div class="text-xs text-slate-500">Étape <span x-text="i"></span>/5</div>
                                <div class="font-semibold text-sm text-slate-900" x-text="labels[i]"></div>
                            </button>
                        </template>
                    </div>

                    <div class="mt-4 h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-2 bg-gradient-to-r from-indigo-600 via-cyan-500 to-emerald-500 rounded-full transition-all duration-500"
                             :style="`width:${(step/5)*100}%`"></div>
                    </div>
                </div>

                <!-- STEP 1 -->
                <section x-show="step === 1" x-cloak class="rounded-3xl border border-slate-200 bg-white shadow-xl p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-900">Étape 1 — Identité du demandeur</h2>
                            <p class="text-sm text-slate-500 mt-1">Informations personnelles & passeport.</p>
                        </div>
                        <div class="px-3 py-1.5 rounded-2xl bg-slate-900 text-white text-xs font-semibold">Obligatoire</div>
                    </div>

                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet *</label>
                            <input type="text" name="applicant_full_name"
                                   value="{{ old('applicant_full_name', $application->applicant_full_name) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition"
                                   required>
                            @error('applicant_full_name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom de famille</label>
                            <input type="text" name="applicant_last_name"
                                   value="{{ old('applicant_last_name', $application->applicant_last_name) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition">
                            @error('applicant_last_name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Numéro de passeport *</label>
                            <input type="text" name="applicant_passport_number"
                                   value="{{ old('applicant_passport_number', $application->applicant_passport_number) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition"
                                   required>
                            @error('applicant_passport_number') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Expiration passeport *</label>
                            <input type="date" name="applicant_passport_expiry_date"
                                   value="{{ old('applicant_passport_expiry_date', optional($application->applicant_passport_expiry_date)->format('Y-m-d')) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition"
                                   required>
                            @error('applicant_passport_expiry_date') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email</label>
                            <input type="email" name="applicant_email"
                                   value="{{ old('applicant_email', $application->applicant_email ?? auth()->user()->email) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition">
                            @error('applicant_email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Téléphone *</label>
                            <input type="tel" name="applicant_phone"
                                   value="{{ old('applicant_phone', $application->applicant_phone) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-emerald-200 focus:border-emerald-400 transition"
                                   required>
                            @error('applicant_phone') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </section>

                <!-- STEP 2 -->
                <section x-show="step === 2" x-cloak class="rounded-3xl border border-slate-200 bg-white shadow-xl p-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Étape 2 — Voyage & séjour</h2>
                    <p class="text-sm text-slate-500 mt-1">Dates, durée et motif.</p>

                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Date de voyage</label>
                            <input type="date" name="travel_date"
                                   value="{{ old('travel_date', $meta['travel_date'] ?? null) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-cyan-200 focus:border-cyan-400 transition">
                            @error('travel_date') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Durée (jours)</label>
                            <input type="number" name="duration" min="1" max="365"
                                   value="{{ old('duration', $meta['duration'] ?? null) }}"
                                   class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-cyan-200 focus:border-cyan-400 transition">
                            @error('duration') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">Motif du voyage</label>
                            <textarea name="purpose" rows="4"
                                      class="w-full px-4 py-3 rounded-2xl border border-slate-200 focus:ring-4 focus:ring-cyan-200 focus:border-cyan-400 transition"
                                      placeholder="Ex: visite familiale, tourisme, rendez-vous professionnel...">{{ old('purpose', $meta['purpose'] ?? null) }}</textarea>
                            @error('purpose') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </section>

                <!-- STEP 3 -->
                <section x-show="step === 3" x-cloak class="rounded-3xl border border-slate-200 bg-white shadow-xl p-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Étape 3 — Documents</h2>
                    <p class="text-sm text-slate-500 mt-1">Placeholder (upload à brancher).</p>

                    <div class="mt-6 rounded-3xl border border-dashed border-slate-300 bg-slate-50 p-6">
                        <div class="font-semibold text-slate-900">Zone documents</div>
                        <div class="text-sm text-slate-600 mt-1">
                            À brancher: passeport scanné, photo, justificatif, billet…
                        </div>
                    </div>
                </section>

                <!-- STEP 4 -->
                <section x-show="step === 4" x-cloak class="rounded-3xl border border-slate-200 bg-white shadow-xl p-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Étape 4 — Paiement</h2>
                    <p class="text-sm text-slate-500 mt-1">Placeholder (Firstpayment/OM/MoMo).</p>

                    <div class="mt-6 grid md:grid-cols-2 gap-5">
                        <div class="rounded-3xl border border-slate-200 p-5">
                            <div class="font-semibold text-slate-900">Méthode</div>
                            <div class="text-sm text-slate-600 mt-1">À connecter au module paiement.</div>
                        </div>
                        <div class="rounded-3xl border border-slate-200 p-5">
                            <div class="font-semibold text-slate-900">Récapitulatif</div>
                            <div class="text-sm text-slate-600 mt-1">Montant, devise, statut.</div>
                        </div>
                    </div>
                </section>

                <!-- STEP 5 -->
                <section x-show="step === 5" x-cloak class="rounded-3xl border border-slate-200 bg-white shadow-xl p-6">
                    <h2 class="text-xl font-extrabold text-slate-900">Étape 5 — Vérification & soumission</h2>
                    <p class="text-sm text-slate-500 mt-1">Dernière revue avant soumission.</p>

                    <div class="mt-6 rounded-3xl border border-slate-200 p-5 bg-gradient-to-br from-slate-50 to-white">
                        <div class="font-semibold text-slate-900">Résumé (extrait)</div>
                        <div class="text-sm text-slate-700 mt-2">
                            <div>👤 <span class="font-semibold">{{ $application->applicant_full_name }}</span></div>
                            <div>🛂 Passeport: <span class="font-semibold">{{ $application->applicant_passport_number }}</span></div>
                            <div>✈️ Voyage: <span class="font-semibold">{{ $meta['travel_date'] ?? '—' }}</span> • Durée: <span class="font-semibold">{{ $meta['duration'] ?? '—' }}</span></div>
                            <div>🎯 Motif: <span class="font-semibold">{{ $meta['purpose'] ?? '—' }}</span></div>
                        </div>
                    </div>

                    <div class="mt-5 rounded-3xl border border-emerald-200 bg-emerald-50 p-5">
                        <div class="font-semibold text-emerald-900">Prêt à soumettre ?</div>
                        <div class="text-sm text-emerald-900/80 mt-1">
                            (Tu brancheras ici la logique “submit” + lock dossier.)
                        </div>
                    </div>
                </section>

                <!-- Navigation -->
                <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                    <button type="submit" name="action" value="prev"
                            class="px-7 py-3 rounded-2xl border border-slate-200 bg-white hover:bg-slate-50 font-semibold text-slate-800 transition"
                            :disabled="step===1">
                        ← Précédent
                    </button>

                    <div class="flex gap-3">
                        <button type="submit" name="action" value="save"
                                class="px-7 py-3 rounded-2xl bg-slate-900 text-white hover:bg-slate-800 font-semibold shadow-lg transition">
                            Enregistrer
                        </button>

                        <button type="submit" name="action" value="next"
                                class="px-8 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 via-cyan-500 to-emerald-500 text-white font-extrabold shadow-xl hover:opacity-95 transition">
                            Suivant →
                        </button>
                    </div>
                </div>
            </form>
        </main>
    </div>
</div>

<script>
function visaWizard(initialStep, initialProgress, autosaveUrl){
    return {
        step: initialStep || 1,
        progress: initialProgress || 0,
        autosaveUrl,
        saveState: 'idle', // idle|saving|saved|error
        lastSavedAt: '',
        _t: null,

        labels: {
            1: 'Demandeur',
            2: 'Voyage',
            3: 'Documents',
            4: 'Paiement',
            5: 'Vérification'
        },
        hints: {
            1: 'Identité, contact, passeport',
            2: 'Dates, durée, motif',
            3: 'Pièces justificatives',
            4: 'Frais & règlement',
            5: 'Contrôle final'
        },

        init(){
            this.step = Math.min(5, Math.max(1, this.step));
        },

        go(i){
            this.step = Math.min(5, Math.max(1, i));
            window.history.replaceState({}, '', `?step=${this.step}`);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },

        autosave(){
            // Debounce interne (en plus du debounce Alpine)
            clearTimeout(this._t);
            this._t = setTimeout(async () => {
                try {
                    this.saveState = 'saving';

                    const form = this.$refs.form;
                    const fd = new FormData(form);
                    fd.set('current_step', this.step);

                    const res = await fetch(this.autosaveUrl, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                        },
                        body: fd
                    });

                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const data = await res.json();

                    this.progress = data.progress ?? this.progress;
                    this.saveState = 'saved';

                    const d = new Date();
                    this.lastSavedAt = d.toLocaleTimeString();

                    setTimeout(() => {
                        if (this.saveState === 'saved') this.saveState = 'idle';
                    }, 1200);

                } catch (e) {
                    this.saveState = 'error';
                    setTimeout(() => this.saveState = 'idle', 2000);
                }
            }, 250);
        }
    }
}
</script>
@endsection