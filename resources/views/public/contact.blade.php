@extends('layouts.public')

@section('content')
    <section class="bg-gradient-to-br from-amber-50 via-stone-50 to-emerald-50/40 border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-100 text-amber-800">
                Atendimento
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-stone-950 mt-3">Contactos</h1>
            <p class="text-stone-600 mt-2 max-w-2xl">
                Tire dúvidas, peça uma demonstração ou fale com a equipa de {{ $seo['siteName'] }}.
            </p>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Canais Diretos --}}
            <div class="lg:col-span-5 bg-gradient-to-br from-white to-stone-50 p-6 sm:p-7 rounded-2xl border border-stone-200 shadow-xs space-y-5 h-fit">
                <h2 class="font-bold text-lg text-stone-950">Canais Diretos</h2>

                @if ($settings->phone)
                    <div>
                        <p class="text-xs uppercase font-semibold text-stone-400">Telefone</p>
                        <a href="tel:{{ preg_replace('/\s+/', '', $settings->phone) }}" class="font-semibold text-stone-900 hover:text-amber-700">
                            {{ $settings->phone }}
                        </a>
                    </div>
                @endif

                @if ($settings->whatsapp)
                    <div>
                        <p class="text-xs uppercase font-semibold text-stone-400">WhatsApp</p>
                        <a href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener" class="font-semibold text-emerald-700 hover:underline">
                            {{ $settings->whatsapp }}
                        </a>
                    </div>
                @endif

                @if ($settings->email || $settings->support_email)
                    <div>
                        <p class="text-xs uppercase font-semibold text-stone-400">E-mail</p>
                        @if ($settings->email)
                            <p><a href="mailto:{{ $settings->email }}" class="font-semibold text-stone-900 hover:text-amber-700">{{ $settings->email }}</a></p>
                        @endif
                        @if ($settings->support_email && $settings->support_email !== $settings->email)
                            <p class="text-sm text-stone-600">Suporte: <a href="mailto:{{ $settings->support_email }}" class="underline">{{ $settings->support_email }}</a></p>
                        @endif
                    </div>
                @endif

                @if ($settings->address || $settings->city || $settings->country)
                    <div>
                        <p class="text-xs uppercase font-semibold text-stone-400">Localização</p>
                        <p class="text-sm text-stone-700">{{ collect([$settings->address, $settings->city, $settings->country])->filter()->implode(', ') }}</p>
                    </div>
                @endif

                @if ($settings->business_hours)
                    <div>
                        <p class="text-xs uppercase font-semibold text-stone-400">Horário</p>
                        <p class="text-sm text-stone-700">{{ $settings->business_hours }}</p>
                    </div>
                @endif
            </div>

            {{-- Formulário --}}
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200 shadow-xs">
                @if (session('contact_success'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
                        {{ session('contact_success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-name" class="block text-sm font-medium text-stone-700 mb-1.5">Nome *</label>
                            <input id="contact-name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="O seu nome completo"
                                   required
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 shadow-2xs focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                            @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="contact-email" class="block text-sm font-medium text-stone-700 mb-1.5">E-mail *</label>
                            <input id="contact-email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="exemplo@dominio.com"
                                   required
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 shadow-2xs focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                            @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="contact-phone" class="block text-sm font-medium text-stone-700 mb-1.5">Telefone / WhatsApp</label>
                            <input id="contact-phone"
                                   type="text"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="+244 900 000 000"
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 shadow-2xs focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                        </div>

                        <div>
                            <label for="contact-subject" class="block text-sm font-medium text-stone-700 mb-1.5">Assunto *</label>
                            <input id="contact-subject"
                                   type="text"
                                   name="subject"
                                   value="{{ old('subject') }}"
                                   placeholder="Ex.: Demonstração do sistema"
                                   required
                                   class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 shadow-2xs focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                            @error('subject') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block text-sm font-medium text-stone-700 mb-1.5">Mensagem *</label>
                        <textarea id="contact-message"
                                  name="message"
                                  rows="5"
                                  placeholder="Conte-nos sobre a sua exploração avícola e como podemos ajudar..."
                                  required
                                  class="w-full rounded-xl border border-stone-300 bg-white px-3.5 py-2.5 text-sm text-stone-900 placeholder:text-stone-400 shadow-2xs focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-500/20">{{ old('message') }}</textarea>
                        @error('message') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full sm:w-auto px-6 py-3 rounded-xl bg-gradient-to-r from-amber-600 to-amber-700 text-white text-sm font-semibold hover:from-amber-700 hover:to-amber-800 shadow-sm transition">
                        Enviar Mensagem
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
