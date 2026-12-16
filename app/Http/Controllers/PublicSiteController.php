<?php

namespace App\Http\Controllers;

use App\Models\SaasSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;

class PublicSiteController extends Controller
{
    /**
     * @param  array<string, mixed>  $override
     * @return array<string, mixed>
     */
    private function seoData(SaasSetting $settings, array $override = []): array
    {
        $siteName = $settings->site_name ?: config('app.name', 'Gestão Avícola');
        $ogImage = $settings->og_image_path
            ? Storage::url($settings->og_image_path)
            : ($settings->logo_path ? Storage::url($settings->logo_path) : null);

        return array_merge([
            'title' => $settings->meta_title ?: "{$siteName} — Gestão Inteligente de Aves e Produção de Ovos",
            'description' => $settings->meta_description
                ?: ($settings->hero_subtitle ?: 'Controle a produção diária de ovos, stock, incubação, lotes e finanças da sua exploração avícola num só sistema.'),
            'keywords' => $settings->meta_keywords ?: 'gestão avícola, produção de ovos, criação de galinhas, incubação, controle de lotes, finanças agrícolas',
            'canonical' => url()->current(),
            'ogImage' => $ogImage,
            'siteName' => $siteName,
        ], $override);
    }

    public function home(): View
    {
        $settings = SaasSetting::current();

        return view('public.home', [
            'settings' => $settings,
            'seo' => $this->seoData($settings),
        ]);
    }

    public function whyPoultry(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.why-poultry', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Por Que Criar Galinhas e Aves? Rentabilidade e Segurança — {$siteName}",
                'description' => 'Descubra por que a criação de galinhas poedeiras e aves é uma das atividades agropecuárias com retorno mais rápido e procura constante.',
            ]),
        ]);
    }

    public function careAndYield(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.care-and-yield', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Como Cuidar de Aves e Ter Maior Rendimento na Postura — {$siteName}",
                'description' => 'Guia prático de maneio, nutrição, sanidade, controlo de perdas e incubação para aumentar a taxa de postura e o lucro por lote.',
            ]),
        ]);
    }

    public function howToStart(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.how-to-start', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Como Começar na Criação de Aves com Segurança — {$siteName}",
                'description' => 'Passo a passo do planeamento inicial, estrutura, compra de aves ou incubação, registo de stock e gestão financeira desde o primeiro dia.',
            ]),
        ]);
    }

    public function about(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.about', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Sobre Nós — {$siteName}",
                'description' => $settings->footer_about ?: "Conheça a missão do {$siteName} em ajudar produtores avícolas a tomar decisões baseadas em dados reais.",
            ]),
        ]);
    }

    public function contact(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.contact', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Contactos e Suporte — {$siteName}",
                'description' => "Fale com a equipa do {$siteName} por telefone, WhatsApp, e-mail ou formulário para tirar dúvidas e ativar a sua conta.",
            ]),
        ]);
    }

    public function sendContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $settings = SaasSetting::current();
        $recipient = $settings->support_email ?: $settings->email;

        if (filled($recipient)) {
            Mail::raw(
                "Nome: {$validated['name']}\n"
                    . "E-mail: {$validated['email']}\n"
                    . "Telefone: " . ($validated['phone'] ?? '—') . "\n"
                    . "Assunto: {$validated['subject']}\n\n"
                    . "Mensagem:\n{$validated['message']}",
                function ($mail) use ($recipient, $validated, $settings): void {
                    $mail->to($recipient)
                        ->replyTo($validated['email'], $validated['name'])
                        ->subject("[{$settings->site_name}] {$validated['subject']}");
                }
            );
        }

        return back()->with('contact_success', 'Mensagem enviada com sucesso! Entraremos em contacto em breve.');
    }

    public function terms(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.terms', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Termos de Uso — {$siteName}",
                'description' => "Condições gerais de utilização da plataforma {$siteName}.",
            ]),
        ]);
    }

    public function privacy(): View
    {
        $settings = SaasSetting::current();
        $siteName = $settings->site_name ?: config('app.name');

        return view('public.privacy', [
            'settings' => $settings,
            'seo' => $this->seoData($settings, [
                'title' => "Política de Privacidade — {$siteName}",
                'description' => "Saiba como o {$siteName} protege os dados da sua exploração, lotes, vendas e transações.",
            ]),
        ]);
    }

    public function generateSitemapFile(): string
    {
        $urls = [
            route('home'),
            route('why-poultry'),
            route('care-and-yield'),
            route('how-to-start'),
            route('about'),
            route('contact'),
            route('terms'),
            route('privacy'),
        ];

        $lastmod = now()->toAtomString();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . e($url) . "</loc>\n";
            $xml .= "    <lastmod>{$lastmod}</lastmod>\n";
            $xml .= "    <changefreq>weekly</changefreq>\n";
            $xml .= "    <priority>0.8</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>' . PHP_EOL;

        $path = public_path('sitemap.xml');
        File::put($path, $xml);

        return $path;
    }

    public function sitemap(): Response
    {
        $path = public_path('sitemap.xml');

        if (! File::exists($path)) {
            $this->generateSitemapFile();
        }

        return response(File::get($path), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
