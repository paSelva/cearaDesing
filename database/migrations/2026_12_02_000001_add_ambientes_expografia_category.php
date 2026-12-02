<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Nova categoria pedida pela organização em 02/12/2026: 3.9 Design de Ambientes e Expografia,
 * logo antes da categoria especial, que passa de 3.9 para 3.10. Só mexe em edição já semeada
 * (em banco novo, o EditionSeeder cria tudo) e não roda duas vezes.
 */
return new class extends Migration
{
    private const SLUG = 'design-ambientes-expografia';

    private const EXPORT_SLUG = 'produto-potencial-exportacao';

    private const CRITERIA = ['Conceito e criatividade', 'Qualidade do projeto', 'Adequação', 'Relevância'];

    public function up(): void
    {
        $export = DB::table('categories')->where('slug', self::EXPORT_SLUG)->first();

        if ($export === null || DB::table('categories')->where('slug', self::SLUG)->exists()) {
            return;
        }

        DB::transaction(function () use ($export): void {
            DB::table('categories')->where('id', $export->id)->update(['code' => '3.10', 'sort' => 10, 'updated_at' => now()]);

            $id = DB::table('categories')->insertGetId([
                'edition_id' => $export->edition_id,
                'code' => '3.9',
                'name' => 'Design de Ambientes e Expografia',
                'slug' => self::SLUG,
                'description' => 'Projetos de interiores residenciais, comerciais, corporativos e institucionais, design de ambientes, expografia, cenografia, museografia, exposições, estandes, vitrines, instalações e espaços temporários ou permanentes, que explorem a relação entre espaço, funcionalidade, estética, comunicação e experiência das pessoas.',
                'is_student_only' => false,
                'sort' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach (self::CRITERIA as $index => $name) {
                DB::table('criteria')->insert([
                    'category_id' => $id,
                    'name' => $name,
                    'sort' => $index + 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });
    }

    public function down(): void
    {
        $category = DB::table('categories')->where('slug', self::SLUG)->first();

        if ($category === null) {
            return;
        }

        if (DB::table('entries')->where('category_id', $category->id)->exists()) {
            throw new RuntimeException('A categoria 3.9 tem inscrições; não pode ser removida.');
        }

        DB::transaction(function () use ($category): void {
            DB::table('criteria')->where('category_id', $category->id)->delete();
            DB::table('categories')->where('id', $category->id)->delete();
            DB::table('categories')->where('slug', self::EXPORT_SLUG)->update(['code' => '3.9', 'sort' => 9, 'updated_at' => now()]);
        });
    }
};
