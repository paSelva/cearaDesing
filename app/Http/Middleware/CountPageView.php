<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Enums\Role;
use App\Support\Analytics\PageViews;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Conta visitas das páginas públicas, sem cookie e sem dado pessoal: só soma 1 ao total do
 * dia, da página e da origem. Roda depois de a resposta ser enviada e nunca derruba a página.
 */
final class CountPageView
{
    /** Robôs, pré-visualizações de link e ferramentas de linha de comando. */
    private const BOTS = '/bot|crawl|spider|slurp|curl|wget|python|httpclient|headless|lighthouse|facebookexternalhit|whatsapp|telegram|preview|monitor|uptime|go-http|java\/|okhttp|axios|node-fetch|scrapy|libwww|guzzle|playwright|puppeteer/i';

    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        try {
            $route = $request->route()?->getName();

            if (! $this->shouldCount($request, $response, $route)) {
                return;
            }

            app(PageViews::class)->record((string) $route, $this->source($request));
        } catch (Throwable $e) {
            Log::warning('Contagem de visita falhou: '.$e->getMessage());
        }
    }

    private function shouldCount(Request $request, Response $response, ?string $route): bool
    {
        if ($route === null || ! array_key_exists($route, PageViews::ROUTES)) {
            return false;
        }

        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200) {
            return false;
        }

        $purpose = strtolower((string) ($request->header('Sec-Purpose') ?? $request->header('Purpose')));
        if (str_contains($purpose, 'prefetch')) {
            return false;
        }

        $agent = (string) $request->userAgent();
        if ($agent === '' || preg_match(self::BOTS, $agent) === 1) {
            return false;
        }

        // A própria organização e os jurados não inflam os números.
        $role = $request->user()?->role;

        return $role !== Role::Admin && $role !== Role::Jurado;
    }

    /** utm_source da divulgação ou o domínio de quem mandou o visitante; senão, "direto". */
    private function source(Request $request): string
    {
        $utm = strtolower((string) $request->query('utm_source', ''));
        $utm = preg_replace('/[^a-z0-9._-]/', '', $utm) ?? '';
        if ($utm !== '') {
            return mb_substr($utm, 0, 40);
        }

        $host = strtolower((string) parse_url((string) $request->headers->get('referer'), PHP_URL_HOST));
        $host = (string) preg_replace('/^(www|m|l|lm|mobile)\./', '', $host);

        if ($host === '' || $host === preg_replace('/^www\./', '', strtolower($request->getHost()))) {
            return PageViews::DIRECT;
        }

        if (preg_match('/^google\./', $host) === 1) {
            return 'google';
        }

        return mb_substr($host, 0, 100);
    }
}
