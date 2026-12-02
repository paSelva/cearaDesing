<?php

use App\Models\User;
use App\Support\Analytics\PageViews;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

const BROWSER = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Instagram 350.0';

function views(): array
{
    return DB::table('page_views')->orderBy('route')->orderBy('source')
        ->get(['day', 'route', 'source', 'views'])
        ->map(fn ($row) => (array) $row)->all();
}

describe('contagem de visitas (sem cookie, sem dado pessoal)', function () {
    it('soma visitas por dia, página e origem', function () {
        openEdition();

        $this->withHeaders(['User-Agent' => BROWSER])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => BROWSER])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => BROWSER, 'Referer' => 'https://l.instagram.com/?u=https%3A%2F%2Fpremio'])->get('/')->assertOk();
        $this->withHeaders(['User-Agent' => BROWSER, 'Referer' => 'https://www.google.com.br/search?q=premio'])->get('/login')->assertOk();
        $this->withHeaders(['User-Agent' => BROWSER])->get('/register?utm_source=Newsletter!')->assertOk();

        expect(views())->toBe([
            ['day' => '2026-10-01', 'route' => 'home', 'source' => 'direto', 'views' => 2],
            ['day' => '2026-10-01', 'route' => 'home', 'source' => 'instagram.com', 'views' => 1],
            ['day' => '2026-10-01', 'route' => 'login', 'source' => 'google', 'views' => 1],
            ['day' => '2026-10-01', 'route' => 'register', 'source' => 'newsletter', 'views' => 1],
        ]);
    });

    it('link interno conta como direto', function () {
        openEdition();

        $this->withHeaders(['User-Agent' => BROWSER, 'Referer' => 'http://localhost/#categorias'])->get('/login')->assertOk();

        expect(views()[0]['source'])->toBe('direto');
    });

    it('não conta robôs, pré-carregamento, HEAD, POST, 404, páginas fora da lista nem a organização e os jurados', function () {
        openEdition();

        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->get('/');
        $this->withHeaders(['User-Agent' => 'WhatsApp/2.23'])->get('/');
        $this->withHeaders(['User-Agent' => 'curl/8.7.1'])->get('/');
        $this->withHeaders(['User-Agent' => ''])->get('/');
        $this->withHeaders(['User-Agent' => BROWSER, 'Sec-Purpose' => 'prefetch'])->get('/');
        $this->withHeaders(['User-Agent' => BROWSER])->head('/');
        $this->withHeaders(['User-Agent' => BROWSER])->post('/login', ['email' => 'x@example.test', 'password' => 'errada']);
        $this->withHeaders(['User-Agent' => BROWSER])->get('/pagina-que-nao-existe')->assertNotFound();
        $this->withHeaders(['User-Agent' => BROWSER])->get('/up');
        $this->withHeaders(['User-Agent' => BROWSER])->get('/admin/login');
        $this->actingAs(User::factory()->admin()->create())->withHeaders(['User-Agent' => BROWSER])->get('/');
        $this->actingAs(User::factory()->jurado()->create())->withHeaders(['User-Agent' => BROWSER])->get('/');

        expect(views())->toBe([]);
    });

    it('participante logado conta como visita', function () {
        openEdition();

        $this->actingAs(participant())->withHeaders(['User-Agent' => BROWSER])->get('/')->assertOk();

        expect(views()[0]['views'])->toBe(1);
    });

    it('falha ao gravar não derruba a página', function () {
        openEdition();
        app()->bind(PageViews::class, fn () => throw new RuntimeException('banco fora do ar'));

        $this->withHeaders(['User-Agent' => BROWSER])->get('/')->assertOk();
    });

    it('a tabela guarda só totais: sem IP, navegador, URL ou identificador', function () {
        expect(Schema::getColumnListing('page_views'))->toEqualCanonicalizing(['id', 'day', 'route', 'source', 'views']);
    });
});
