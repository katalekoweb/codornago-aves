@extends('layouts.public')

@section('content')
    <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-14 space-y-6">
        <div class="border-b border-stone-200 pb-4">
            <h1 class="text-3xl font-extrabold text-stone-950">Política de Privacidade</h1>
            <p class="text-sm text-stone-500 mt-1">Última atualização: {{ date('d/m/Y') }} · {{ $seo['siteName'] }}</p>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-stone-200 space-y-6 text-sm text-stone-700 leading-relaxed">
            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">1. Dados Recolhidos</h2>
                <p>Recolhemos os dados necessários para o funcionamento da conta, gestão das explorações agrícolas e atendimento de pedidos enviados através dos nossos canais de contacto.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">2. Finalidade do Tratamento</h2>
                <p>Os dados são utilizados para prestar o serviço de gestão avícola, gerar relatórios operacionais e financeiros, melhorar a experiência de utilização e responder a solicitações de suporte.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">3. Segurança e Partilha</h2>
                <p>Adotamos medidas técnicas e organizacionais adequadas para proteger as informações contra acesso não autorizado. Não comercializamos os dados da sua exploração a terceiros.</p>
            </section>

            <section class="space-y-2">
                <h2 class="font-bold text-base text-stone-950">4. Direitos do Titular</h2>
                <p>Pode solicitar a atualização ou eliminação dos seus dados de contacto através da página de <a href="{{ route('contact') }}" class="text-amber-700 underline">Contactos</a>{{ $settings->support_email ? " ou pelo e-mail {$settings->support_email}" : ($settings->email ? " ou pelo e-mail {$settings->email}" : '') }}.</p>
            </section>
        </div>
    </section>
@endsection
