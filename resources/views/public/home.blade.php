@extends('layouts.public')

@section('content')
    {{-- Hero com Gradiente --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-amber-100/80 via-stone-50 to-emerald-100/60 border-b border-stone-200">
        <div class="pointer-events-none absolute -top-24 -right-24 h-80 w-80 rounded-full bg-amber-300/25 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-emerald-300/20 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-24 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                @if ($settings->hero_badge)
                    <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-900 border border-amber-400/40">
                        {{ $settings->hero_badge }}
                    </span>
                @endif

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-stone-950 leading-tight">
                    {{ $settings->hero_title ?: 'Controle total da produção de ovos, lotes e finanças da sua exploração.' }}
                </h1>

                <p class="text-base sm:text-lg text-stone-700 leading-relaxed max-w-2xl">
                    {{ $settings->hero_subtitle ?: 'Evite vendas ou consumos acima do stock real, acompanhe a taxa de eclosão e criação de novos lotes e veja o lucro real de cada mês.' }}
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4 pt-2">
                    <a href="{{ $settings->hero_cta_url ?: route('contact') }}"
                       class="text-center px-6 py-3.5 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 text-white font-semibold hover:from-amber-700 hover:to-amber-800 shadow-md transition">
                        {{ $settings->hero_cta_text ?: 'Começar Agora' }}
                    </a>

                    @if ($settings->whatsappUrl())
                        <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener"
                           class="text-center px-6 py-3.5 rounded-xl bg-white/90 text-stone-900 font-semibold border border-stone-300 hover:bg-white transition">
                            Pedir Demonstração no WhatsApp
                        </a>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-6 border-t border-stone-300/70 text-sm">
                    <div class="bg-white/70 backdrop-blur-xs rounded-xl p-3.5 border border-white">
                        <p class="font-bold text-stone-950 text-lg">100% Online</p>
                        <p class="text-stone-600 text-xs">Stock controlado em tempo real</p>
                    </div>
                    <div class="bg-white/70 backdrop-blur-xs rounded-xl p-3.5 border border-white">
                        <p class="font-bold text-stone-950 text-lg">Lotes & Eclosão</p>
                        <p class="text-stone-600 text-xs">Rastreio do ovo ao lote de pintos</p>
                    </div>
                    <div class="bg-white/70 backdrop-blur-xs rounded-xl p-3.5 border border-white">
                        <p class="font-bold text-stone-950 text-lg">Receitas x Custos</p>
                        <p class="text-stone-600 text-xs">Margem líquida por período</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5">
                @if ($settings->hero_image_path)
                    <div class="rounded-3xl p-2 bg-gradient-to-br from-amber-300/60 via-white to-emerald-300/50 shadow-xl">
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($settings->hero_image_path) }}"
                             alt="{{ $settings->hero_title ?: $seo['siteName'] }}"
                             class="w-full rounded-2xl object-cover aspect-[4/3]">
                    </div>
                @else
                    <div class="rounded-3xl bg-gradient-to-br from-stone-900 via-stone-800 to-amber-950 p-6 sm:p-7 text-white shadow-2xl border border-stone-700/70 space-y-5">
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <span class="text-xs font-semibold uppercase tracking-wider text-amber-300">Painel da Exploração</span>
                            <span class="text-xs px-2.5 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30 font-medium">Stock Ativo</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                                <p class="text-xs text-stone-300">Postura Diária</p>
                                <p class="text-base sm:text-lg font-bold text-white mt-1">Recolha & Perdas</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                                <p class="text-xs text-stone-300">Saídas</p>
                                <p class="text-base sm:text-lg font-bold text-white mt-1">Vendas & Consumo</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                                <p class="text-xs text-stone-300">Incubadoras</p>
                                <p class="text-base sm:text-lg font-bold text-amber-300 mt-1">Taxa de Eclosão</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-white/5 border border-white/10">
                                <p class="text-xs text-stone-300">Financeiro</p>
                                <p class="text-base sm:text-lg font-bold text-emerald-400 mt-1">Saldo Líquido</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Funcionalidades com Cartões Gradiente Suave --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20">
        <div class="max-w-2xl mb-10 sm:mb-12">
            <p class="text-xs font-bold uppercase tracking-wider text-amber-700">Solução Completa</p>
            <h2 class="text-2xl sm:text-3xl font-bold text-stone-950 mt-1">
                Tudo o que precisa para gerir a criação de aves sem cadernos soltos
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-white via-white to-amber-50/70 p-6 sm:p-7 rounded-2xl border border-stone-200 shadow-2xs space-y-3">
                <div class="h-10 w-10 rounded-xl bg-amber-100 text-amber-800 flex items-center justify-center font-bold">01</div>
                <h3 class="font-bold text-lg text-stone-950">Produção e Stock Real</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Registe ovos recolhidos, partidos e rejeitados. O sistema calcula o stock disponível para evitar vendas ou consumos acima do saldo.</p>
            </div>
            <div class="bg-gradient-to-br from-white via-white to-emerald-50/70 p-6 sm:p-7 rounded-2xl border border-stone-200 shadow-2xs space-y-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">02</div>
                <h3 class="font-bold text-lg text-stone-950">Incubação e Novos Lotes</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Acompanhe datas de incubação, taxa de eclosão e crie automaticamente o lote de pintos nascidos quando a eclosão é concluída.</p>
            </div>
            <div class="bg-gradient-to-br from-white via-white to-blue-50/70 p-6 sm:p-7 rounded-2xl border border-stone-200 shadow-2xs space-y-3">
                <div class="h-10 w-10 rounded-xl bg-blue-100 text-blue-800 flex items-center justify-center font-bold">03</div>
                <h3 class="font-bold text-lg text-stone-950">Vendas e Saúde Financeira</h3>
                <p class="text-sm text-stone-600 leading-relaxed">Acompanhe receitas, despesas, pendentes e evolução mensal com a moeda e casas decimais da sua exploração.</p>
            </div>
        </div>
    </section>

    {{-- Trilha Educativa --}}
    <section class="bg-gradient-to-b from-stone-100 via-amber-50/40 to-stone-100 border-y border-stone-200 py-14 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-stone-950 mb-8">Guias práticos para o seu negócio avícola</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <a href="{{ route('why-poultry') }}" class="group bg-white p-6 rounded-2xl border border-stone-200 hover:border-amber-500 hover:shadow-md transition space-y-3">
                    <span class="text-xs font-semibold text-amber-700">01 · Potencial</span>
                    <h3 class="text-lg font-bold text-stone-950 group-hover:text-amber-700">Por que criar galinhas e aves?</h3>
                    <p class="text-sm text-stone-600">Ciclo de retorno rápido, proteína essencial, diversificação de receitas e escalabilidade.</p>
                </a>
                <a href="{{ route('care-and-yield') }}" class="group bg-white p-6 rounded-2xl border border-stone-200 hover:border-amber-500 hover:shadow-md transition space-y-3">
                    <span class="text-xs font-semibold text-amber-700">02 · Produtividade</span>
                    <h3 class="text-lg font-bold text-stone-950 group-hover:text-amber-700">Como cuidar e ter maior rendimento</h3>
                    <p class="text-sm text-stone-600">Nutrição, água limpa, ventilação, biossegurança e redução de ovos partidos ou perdas.</p>
                </a>
                <a href="{{ route('how-to-start') }}" class="group bg-white p-6 rounded-2xl border border-stone-200 hover:border-amber-500 hover:shadow-md transition space-y-3">
                    <span class="text-xs font-semibold text-amber-700">03 · Execução</span>
                    <h3 class="text-lg font-bold text-stone-950 group-hover:text-amber-700">Como começar do zero com segurança</h3>
                    <p class="text-sm text-stone-600">Do planeamento inicial e escolha do lote até ao controlo diário de stock e caixa.</p>
                </a>
            </div>
        </div>
    </section>

    {{-- CTA Final com Gradiente Escuro --}}
    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 sm:pt-16">
        <div class="rounded-3xl bg-gradient-to-r from-stone-900 via-stone-900 to-amber-950 text-white p-7 sm:p-12 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 shadow-xl">
            <div class="space-y-2 max-w-2xl">
                <h2 class="text-2xl sm:text-3xl font-bold">Pronto para profissionalizar a gestão da sua exploração?</h2>
                <p class="text-stone-300 text-sm sm:text-base">Fale connosco para configurar a sua exploração e começar a acompanhar números reais todos os dias.</p>
            </div>
            <div class="flex flex-col sm:flex-row w-full md:w-auto gap-3 shrink-0">
                <a href="{{ route('contact') }}" class="text-center px-5 py-3 rounded-xl bg-amber-500 text-stone-950 font-bold hover:bg-amber-400 transition">
                    Falar com a Equipa
                </a>
                @if ($settings->whatsappUrl())
                    <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener" class="text-center px-5 py-3 rounded-xl bg-emerald-600 text-white font-semibold hover:bg-emerald-500 transition">
                        WhatsApp Direto
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
