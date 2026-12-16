@extends('layouts.public')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-10">
        <div class="space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-700">Institucional</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-950">Sobre {{ $seo['siteName'] }}</h1>
            <p class="text-lg text-stone-600 leading-relaxed">
                {{ $settings->footer_about ?: "A {$seo['siteName']} foi criada para dar aos produtores avícolas uma visão clara, organizada e confiável sobre a produção de ovos, stock disponível, incubação, lotes e finanças." }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">Missão</h2>
                <p class="text-sm text-stone-600">Simplificar a gestão diária das explorações avícolas com ferramentas práticas e dados confiáveis.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">Visão</h2>
                <p class="text-sm text-stone-600">Ser a referência digital para produtores que buscam eficiência operacional e crescimento sustentável.</p>
            </div>
            <div class="bg-white p-6 rounded-2xl border border-stone-200 space-y-2">
                <h2 class="font-bold text-lg text-stone-950">Valores</h2>
                <p class="text-sm text-stone-600">Transparência nos números, segurança dos dados, simplicidade de uso e foco no resultado do produtor.</p>
            </div>
        </div>
    </section>
@endsection
