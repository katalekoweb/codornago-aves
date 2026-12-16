@extends('layouts.public')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Plano de Início</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-950">Como começar na criação de aves</h1>
            <p class="text-lg text-stone-600 leading-relaxed">
                Começar bem significa dimensionar o investimento, preparar o espaço antes da chegada das aves e manter registos claros desde o primeiro dia.
            </p>
        </div>

        <ol class="space-y-4">
            <li class="bg-white p-6 rounded-2xl border border-stone-200">
                <span class="text-xs font-bold uppercase text-amber-700">Passo 1</span>
                <h2 class="font-bold text-lg text-stone-950 mt-0.5">Defina o objetivo e o orçamento inicial</h2>
                <p class="text-sm text-stone-600 mt-1">Estabeleça se o foco inicial é postura comercial de ovos, reprodução/incubação ou um modelo misto, reservando margem para ração, sanidade e imprevistos.</p>
            </li>
            <li class="bg-white p-6 rounded-2xl border border-stone-200">
                <span class="text-xs font-bold uppercase text-amber-700">Passo 2</span>
                <h2 class="font-bold text-lg text-stone-950 mt-0.5">Prepare alojamento, comedouros, bebedouros e biossegurança</h2>
                <p class="text-sm text-stone-600 mt-1">Deixe o espaço limpo, seco e ventilado antes da entrada do lote, garantindo acesso fácil a água limpa e ração.</p>
            </li>
            <li class="bg-white p-6 rounded-2xl border border-stone-200">
                <span class="text-xs font-bold uppercase text-amber-700">Passo 3</span>
                <h2 class="font-bold text-lg text-stone-950 mt-0.5">Cadastre o lote e inicie o controlo diário</h2>
                <p class="text-sm text-stone-600 mt-1">Registe a entrada do lote, a recolha diária de ovos, saídas por venda ou consumo, ciclos de incubação e todas as entradas/saídas financeiras.</p>
            </li>
            <li class="bg-white p-6 rounded-2xl border border-stone-200">
                <span class="text-xs font-bold uppercase text-amber-700">Passo 4</span>
                <h2 class="font-bold text-lg text-stone-950 mt-0.5">Revise resultados mensalmente e escale com segurança</h2>
                <p class="text-sm text-stone-600 mt-1">Analise a evolução mensal de produção, vendas, despesas e saldo líquido para decidir quando expandir o plantel.</p>
            </li>
        </ol>

        <div class="bg-amber-600 text-white rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div>
                <h2 class="font-bold text-xl">Precisa de ajuda para estruturar a sua operação?</h2>
                <p class="text-sm text-amber-100 mt-1">Entre em contacto e fale diretamente com a nossa equipa.</p>
            </div>
            <a href="{{ route('contact') }}" class="px-5 py-3 rounded-xl bg-white text-stone-950 font-bold hover:bg-stone-100 transition shrink-0">
                Ir para Contactos
            </a>
        </div>
    </section>
@endsection
