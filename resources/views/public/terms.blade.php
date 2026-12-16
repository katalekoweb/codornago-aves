@extends('layouts.public')

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-6">
        <div class="border-b border-stone-200 pb-4">
            <h1 class="text-3xl font-extrabold text-stone-950">Termos de Uso</h1>
            <p class="text-sm text-stone-500 mt-1">Última atualização: {{ date('d/m/Y') }} · {{ $seo['siteName'] }}</p>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-stone-200 space-y-6 text-sm text-stone-700 leading-relaxed">
            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">1. Aceitação das Condições</h2>
                <p>Ao aceder e utilizar a plataforma {{ $seo['siteName'] }}, o utilizador concorda com os presentes Termos de Uso e com a legislação aplicável.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">2. Utilização da Conta e Explorações</h2>
                <p>O utilizador é responsável pela veracidade dos dados registados (produção, vendas, consumo, incubação, lotes e transações) e pela confidencialidade das suas credenciais de acesso.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">3. Disponibilidade e Manutenção</h2>
                <p>Empreendemos esforços contínuos para manter o serviço disponível, podendo ocorrer janelas de manutenção programada ou alterações técnicas para melhoria da plataforma.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">4. Contacto</h2>
                <p>Em caso de dúvidas sobre estes termos, contacte-nos através da página de <a href="{{ route('contact') }}" class="text-amber-700 underline">Contactos</a>{{ $settings->email ? " ou pelo e-mail {$settings->email}" : '' }}.</p>
            </section>
        </div>
    </section>
@endsection
