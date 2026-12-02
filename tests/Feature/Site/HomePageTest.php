<?php

use App\Models\Category;
use App\Models\Criterion;
use Illuminate\Support\Carbon;

describe('site público (P26)', function () {
    it('mostra o conteúdo do edital com categorias, critérios, faixas e datas do banco', function () {
        $edition = openEdition();
        $category = Category::factory()->for($edition)->create(['code' => '3.1', 'name' => 'Design Gráfico e Comunicação Visual', 'description' => 'Identidades visuais e marcas.']);
        Criterion::factory()->for($category)->create(['name' => 'Conceito e criatividade', 'sort' => 1]);

        $this->get('/')
            ->assertOk()
            ->assertSee('prêmio<br>ceará tem<br>design', false)
            ->assertSee('Inscrições gratuitas de 28 de setembro a 28 de outubro de 2026.')
            ->assertSee('A Associação Ceará Design realiza a primeira edição')
            ->assertSee('Design Gráfico e Comunicação Visual')
            ->assertSee('Identidades visuais e marcas.')
            ->assertSee('Qualidade da ideia, da abordagem e das soluções apresentadas.')
            ->assertSee('54 a 60 pontos')
            ->assertSee('36 a 41 pontos')
            ->assertSee('28 de setembro a 28 de outubro')
            ->assertSee('29 de outubro a 20 de novembro')
            ->assertSee('A inscrição não transfere para a Associação Ceará Design os direitos autorais do projeto.');
    });

    it('inscrições que atravessam o ano mostram o ano nas duas pontas', function () {
        $edition = openEdition();
        $edition->forceFill([
            'registration_starts_at' => '2026-11-26 00:00:00',
            'registration_ends_at' => '2027-01-31 23:59:59',
            'judging_starts_at' => '2027-02-01 00:00:00',
            'judging_ends_at' => '2027-03-01 23:59:59',
            'results_announce_on' => '2027-03-04',
            'ceremony_on' => '2027-03-24',
        ])->save();

        $this->get('/')
            ->assertSee('Inscrições gratuitas de 26 de novembro de 2026 a 31 de janeiro de 2027.')
            ->assertSeeInOrder([
                '26 de novembro de 2026', 'Lançamento do edital',
                '26 de novembro de 2026 a 31 de janeiro de 2027', 'Inscrições',
                '1º de fevereiro a 1º de março de 2027', 'Avaliação dos projetos',
                '4 de março de 2027', 'Divulgação do resultado',
                '24 de março de 2027', 'Cerimônia de premiação',
            ]);
    });

    it('faixas e máximo acompanham a configuração da edição', function () {
        $edition = openEdition();
        $edition->forceFill(['band_gold_min' => 55])->save();

        $this->get('/')->assertSee('55 a 60 pontos')->assertSee('48 a 54 pontos');
    });

    it('crédito do desenvolvimento no rodapé da capa e das demais páginas', function (string $path) {
        openEdition();

        $this->get($path)->assertOk()
            ->assertSee('Site desenvolvido por')
            ->assertSee('<a href="https://www.instagram.com/tech.uni7" class="site-link font-semibold text-tinta" rel="noopener">Tech Uni7 (@tech.uni7)</a>', false);
    })->with(['/', '/login', '/galeria', '/premiados']);

    it('menu fixo no topo na capa e nas demais páginas do site', function (string $path) {
        openEdition();

        $this->get($path)->assertOk()->assertSee('<header class="site-header">', false);
    })->with(['/', '/login', '/galeria', '/premiados']);

    // Sem a diretiva @fonts, os arquivos são gerados no build mas nenhuma página os usa.
    it('carrega as fontes da identidade, servidas pelo próprio site', function (string $path) {
        openEdition();

        $html = $this->get($path)->assertOk()->getContent();

        foreach (['Roboto Condensed' => 'roboto-condensed', 'Source Sans 3' => 'source-sans-3'] as $family => $file) {
            expect($html)->toMatch('/@font-face\s*\{[^}]*font-family:\s*"'.preg_quote($family, '/').'"/')
                ->toMatch('#<link rel="preload"[^>]*/build/assets/'.$file.'-[^"]+\.woff2"#');
        }
        expect($html)->not->toContain('fonts.bunny.net')->not->toContain('fonts.googleapis.com');
    })->with(['/', '/login', '/galeria', '/premiados']);

    it('botão de inscrição só aparece com as inscrições abertas', function () {
        openEdition();
        $this->get('/')->assertSee('Inscrever projeto');

        $this->travelTo(Carbon::parse('2026-10-29 00:00:00', 'America/Fortaleza'));
        $this->get('/')
            ->assertDontSee('site-button site-button--grande">Inscrever projeto', false)
            ->assertDontSee('votar');
    });

    it('não mostra parceiros, diretoria e avaliadores enquanto não houver conteúdo (P27, P59)', function () {
        openEdition();

        $this->get('/')
            ->assertDontSee('id="parceiros"', false)
            ->assertDontSee('id="avaliadores"', false);
    });

    it('funciona mesmo sem edição cadastrada', function () {
        $this->get('/')->assertOk()->assertSee('Sobre o prêmio');
    });
});
