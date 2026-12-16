@extends('layouts.public')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Vantagens do Setor</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-950">Por que criar galinhas e aves?</h1>
            <p class="text-lg text-stone-600 leading-relaxed">
                A criação de aves — tanto para postura de ovos como para reprodução e corte — combina procura alimentar contínua com possibilidade de escalar por lotes.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">1. Fluxo de caixa frequente</h2>
                <p class="text-sm text-stone-600 leading-relaxed">Ovos são um produto de consumo diário e recorrente, permitindo vendas regulares a mercados, mercearias, padarias, restaurantes e consumidores finais.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">2. Escalabilidade por lotes</h2>
                <p class="text-sm text-stone-600 leading-relaxed">Pode começar com um lote reduzido para validar processos e expandir gradualmente novos lotes de postura ou incubação conforme ganha margem.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">3. Alto valor nutricional e procura estável</h2>
                <p class="text-sm text-stone-600 leading-relaxed">Ovos são uma fonte acessível de proteína, mantendo procura consistente ao longo de todo o ano.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">4. Oportunidade de integração e rastreio</h2>
                <p class="text-sm text-stone-600 leading-relaxed">Com registo de produção, stock, incubação e finanças, o produtor deixa de depender de estimativas e passa a gerir margens reais.</p>
            </div>
        </div>

        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl text-stone-950">Quer transformar a criação de aves num negócio previsível?</h2>
                <p class="text-sm text-stone-700 mt-1">Veja como organizar a estrutura e os primeiros passos na prática.</p>
            </div>
            <a href="{{ route('how-to-start') }}" class="px-5 py-3 rounded-xl bg-amber-600 text-white font-semibold hover:bg-amber-700 transition shrink-0">
                Ver Como Começar
            </a>
        </div>
    </section>
@endsection
