<div class="space-y-6">
    <section class="rounded-3xl border border-white/10 bg-zinc-900/60 p-6 shadow-inner shadow-black/40">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.35em] text-zinc-500">Assistente de abertura</p>
                <h1 class="text-2xl font-semibold text-white">Informe os detalhes do seu pedido</h1>
                <p class="mt-2 max-w-3xl text-sm text-zinc-400">As informações abaixo ajudam o time certo a atuar rapidamente. SLA é calculado com base na área, tipo e categoria selecionados.</p>
            </div>
            <a href="{{ route('user.dashboard') }}" class="rounded-xl border border-white/10 bg-white/10 px-4 py-2 text-xs font-semibold text-white hover:bg-white/20">Voltar para painel</a>
        </header>
    </section>

    <form wire:submit.prevent="submit" class="space-y-6">
        <section class="grid gap-4 md:grid-cols-2">
            <div class="rounded-3xl border border-white/10 bg-zinc-900/50 p-5 shadow-inner shadow-black/40">
                <h2 class="text-sm font-semibold text-white">Categoria da demanda</h2>
                <p class="mt-1 text-xs text-zinc-500">Selecione área e tipo para direcionamento automático.</p>
                <div class="mt-4 space-y-3 text-sm text-zinc-200">
                    <div>
                        <label class="text-xs text-zinc-400">Área</label>
                        <select wire:model="form.area" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                            <option value="">Selecione</option>
                            @foreach ($areas as $area)
                                <option value="{{ $area }}">{{ $area }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Tipo</label>
                        <select wire:model="form.type" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                            <option value="">Selecione</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}">{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Categoria</label>
                        <select wire:model="form.category" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                            <option value="">Selecione</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}">{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Subcategoria</label>
                        <select wire:model="form.subcategory" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none">
                            <option value="">Selecione</option>
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory }}">{{ $subcategory }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Prioridade percebida</label>
                        <div class="mt-2 flex flex-wrap gap-2 text-xs">
                            @foreach ($priorities as $priority)
                                <button type="button" wire:click="$set('form.priority', '{{ $priority }}')" class="rounded-lg border px-3 py-1 font-semibold transition {{ $form['priority'] === $priority ? 'border-edp-warning/60 bg-edp-warning/10 text-edp-warning' : 'border-white/10 bg-white/5 text-zinc-300 hover:bg-white/10' }}">
                                    {{ $priority }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-white/10 bg-zinc-900/50 p-5 shadow-inner shadow-black/40">
                <h2 class="text-sm font-semibold text-white">Detalhes</h2>
                <p class="mt-1 text-xs text-zinc-500">Descreva o que ocorreu. Campos ricos suportam markdown básico.</p>
                <div class="mt-4 space-y-3 text-sm text-zinc-200">
                    <div>
                        <label class="text-xs text-zinc-400">Título</label>
                        <input type="text" wire:model="form.title" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" placeholder="Ex.: Erro ao sincronizar com SICODE" />
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Descrição</label>
                        <textarea wire:model="form.description" rows="6" class="mt-1 w-full rounded-xl border border-white/10 bg-white/5 px-3 py-2 focus:border-edp-iceblue-100 focus:outline-none" placeholder="Conte em detalhes o que aconteceu, passos para reproduzir, prints..."></textarea>
                    </div>
                    <div>
                        <label class="text-xs text-zinc-400">Anexos</label>
                        <div class="mt-2 flex flex-col items-center justify-center rounded-2xl border border-dashed border-white/20 bg-white/5 p-6 text-center text-xs text-zinc-500">
                            <span class="text-2xl">📎</span>
                            <p>Arraste arquivos ou clique para selecionar</p>
                            <button type="button" class="mt-3 rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-[11px] font-semibold text-white hover:bg-white/20">Selecionar arquivos</button>
                        </div>
                        <p class="mt-1 text-[11px] text-zinc-500">Formatos aceitos: PDF, PNG, JPG, TXT até 10MB.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-3xl border border-white/10 bg-zinc-900/50 p-5 shadow-inner shadow-black/40 text-sm text-zinc-200">
            <h2 class="text-sm font-semibold text-white">Confirmação</h2>
            <div class="mt-3 flex items-center gap-3 text-xs text-zinc-400">
                <input id="terms" type="checkbox" wire:model="acceptedTerms" class="h-4 w-4 rounded border-white/20 bg-white/5" />
                <label for="terms">Autorizo o registro deste ticket e confirmo que as informações fornecidas são corretas.</label>
            </div>
            <div class="mt-4 flex flex-wrap gap-3 text-xs">
                <button type="submit" class="rounded-xl border border-edp-iceblue-100/40 bg-edp-iceblue-100/10 px-4 py-2 font-semibold text-edp-iceblue-70 transition hover:bg-edp-iceblue-100/20 disabled:cursor-not-allowed disabled:opacity-50" @disabled(! $acceptedTerms)>
                    Enviar ticket
                </button>
                <button type="button" class="rounded-xl border border-white/10 bg-white/5 px-4 py-2 text-zinc-300 hover:bg-white/10">Salvar rascunho</button>
            </div>
            <p class="mt-2 text-[11px] text-zinc-500">Após o envio você receberá o código (XXYY-AAMM-SEQ) e notificações via email e portal.</p>
        </section>
    </form>
</div>
