@extends('layouts.public')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Alta Produtividade</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-950">Como cuidar de aves e ter maior rendimento</h1>
            <p class="text-lg text-stone-600 leading-relaxed">
                O rendimento de um lote depende da disciplina diária: água, ração, conforto térmico, sanidade e controlo rigoroso de perdas.
            </p>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl border border-stone-200">
                <h2 class="font-bold text-lg text-stone-950">Água fresca e nutrição equilibrada</h2>
                <p class="text-sm text-stone-600 mt-1 leading-relaxed">A falta de água afeta a postura rapidamente. Garanta bebedouros limpos, água sem excesso de calor e alimentação adequada à fase do lote.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200">
                <h2 class="font-bold text-lg text-stone-950">Ventilação, espaço e higiene</h2>
                <p class="text-sm text-stone-600 mt-1 leading-relaxed">Evite sobrelotação, mantenha a cama seca e assegure renovação de ar sem correntes frias diretas sobre as aves, reduzindo estresse e doenças.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200">
                <h2 class="font-bold text-lg text-stone-950">Recolha frequente e redução de quebras</h2>
                <p class="text-sm text-stone-600 mt-1 leading-relaxed">Recolher os ovos com regularidade e separar ovos partidos ou rejeitados no registo diário evita perdas físicas e mantém o stock real fiável.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200">
                <h2 class="font-bold text-lg text-stone-950">Acompanhamento de lotes, incubação e custos</h2>
                <p class="text-sm text-stone-600 mt-1 leading-relaxed">Compare a produção de cada lote, monitore taxas de eclosão e registe todas as despesas para saber exatamente quanto custa produzir e qual é o lucro líquido.</p>
            </div>
        </div>

        <div class="bg-stone-900 text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl">Acompanhe cada métrica sem complicação</h2>
                <p class="text-sm text-stone-300 mt-1">Centralize produção, vendas, consumo, incubação e transações na sua exploração.</p>
            </div>
            <a href="{{ route('contact') }}" class="px-5 py-3 rounded-xl bg-amber-500 text-stone-950 font-bold hover:bg-amber-400 transition shrink-0">
                Solicitar Acesso
            </a>
        </div>
    </section>
@endsection
