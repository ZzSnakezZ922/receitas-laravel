<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RecipeSeeder extends Seeder
{
    public function run()
    {
        // Primeiro, garantir que temos um usuário padrão
        $userId = DB::table('users')->insertGetId([
            'name' => 'Admin Receitas',
            'email' => 'admin@receitas.com',
            'password' => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ============ CATEGORIAS ============
        $categorias = [
            'Massas' => DB::table('categories')->insertGetId(['name' => 'Massas', 'created_at' => now(), 'updated_at' => now()]),
            'Lanches' => DB::table('categories')->insertGetId(['name' => 'Lanches', 'created_at' => now(), 'updated_at' => now()]),
            'Fitness' => DB::table('categories')->insertGetId(['name' => 'Fitness', 'created_at' => now(), 'updated_at' => now()]),
        ];

        // ============ RECEITAS ============
        
        // 🍝 MASSAS (4 receitas)
        $massas = [
            [
                'title' => 'Espaguete à Carbonara',
                'description' => 'Clássico italiano com ovos, queijo pecorino, pancetta e pimenta preta.',
                'preparation_time' => 25,
                'servings' => 4,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Massas'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Lasanha à Bolonhesa',
                'description' => 'Camadas de massa, molho bolonhesa, queijo derretido e bechamel.',
                'preparation_time' => 60,
                'servings' => 6,
                'difficulty' => 'Difícil',
                'category_id' => $categorias['Massas'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Fettuccine ao Pesto',
                'description' => 'Massa fresca com molho pesto de manjericão, pinhões e parmesão.',
                'preparation_time' => 20,
                'servings' => 2,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Massas'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Nhoque ao Molho Sugo',
                'description' => 'Nhoque de batata com molho de tomate fresco e manjericão.',
                'preparation_time' => 40,
                'servings' => 4,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Massas'],
                'user_id' => $userId,
            ],
        ];

        // 🍔 LANCHES (6 receitas)
        $lanches = [
            [
                'title' => 'Hambúrguer Artesanal',
                'description' => 'Pão brioche, blend de carnes, queijo cheddar, alface, tomate e molho especial.',
                'preparation_time' => 30,
                'servings' => 2,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Cachorro-Quente Premium',
                'description' => 'Salsicha alemã, purê de batata, vinagrete, batata palha e molhos.',
                'preparation_time' => 20,
                'servings' => 4,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Wrap de Frango com Cream Cheese',
                'description' => 'Tortilha, frango desfiado, cream cheese, rúcula e tomate seco.',
                'preparation_time' => 15,
                'servings' => 2,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
            [
                'title' => 'X-Tudo Completo',
                'description' => 'Pão de hambúrguer, 2 carnes, bacon, ovo, presunto, queijo, alface, tomate e milho.',
                'preparation_time' => 35,
                'servings' => 2,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Sanduíche de Frango Empanado',
                'description' => 'Filé de frango empanado, maionese temperada, alface americana e queijo mussarela.',
                'preparation_time' => 25,
                'servings' => 2,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Taco Mexicano',
                'description' => 'Tortilhas de milho, carne moída temperada, guacamole, sour cream e queijo.',
                'preparation_time' => 30,
                'servings' => 3,
                'difficulty' => 'Médio',
                'category_id' => $categorias['Lanches'],
                'user_id' => $userId,
            ],
        ];

        // 💪 FITNESS (3 receitas)
        $fitness = [
            [
                'title' => 'Salada de Quinoa com Frango',
                'description' => 'Quinoa, frango grelhado, abacate, rúcula, tomate cereja e limão.',
                'preparation_time' => 20,
                'servings' => 2,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Fitness'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Omelete de Claras com Espinafre',
                'description' => 'Claras de ovos, espinafre fresco, cogumelos e queijo branco light.',
                'preparation_time' => 15,
                'servings' => 1,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Fitness'],
                'user_id' => $userId,
            ],
            [
                'title' => 'Bowl de Açaí Fit',
                'description' => 'Açaí sem xarope, granola sem açúcar, banana, morango e pasta de amendoim.',
                'preparation_time' => 10,
                'servings' => 1,
                'difficulty' => 'Fácil',
                'category_id' => $categorias['Fitness'],
                'user_id' => $userId,
            ],
        ];

        // Juntar todas as receitas
        $todasReceitas = array_merge($massas, $lanches, $fitness);

        // Inserir receitas e guardar os IDs
        $receitasIds = [];
        foreach ($todasReceitas as $receita) {
            $receitasIds[] = DB::table('recipes')->insertGetId($receita);
        }

        // ============ INGREDIENTES ============
        
        // Ingredientes para Massas
        $ingredientesMassas = [
            ['name' => 'Massa espaguete', 'unit' => 'g'],
            ['name' => 'Ovos', 'unit' => 'unidade'],
            ['name' => 'Queijo Pecorino', 'unit' => 'g'],
            ['name' => 'Pancetta', 'unit' => 'g'],
            ['name' => 'Pimenta preta', 'unit' => 'g'],
            ['name' => 'Massa para lasanha', 'unit' => 'unidade'],
            ['name' => 'Carne moída', 'unit' => 'kg'],
            ['name' => 'Molho de tomate', 'unit' => 'ml'],
            ['name' => 'Queijo mussarela', 'unit' => 'g'],
            ['name' => 'Manjericão', 'unit' => 'g'],
            ['name' => 'Fettuccine', 'unit' => 'g'],
            ['name' => 'Pinhões', 'unit' => 'g'],
            ['name' => 'Nhoque', 'unit' => 'g'],
            ['name' => 'Batata', 'unit' => 'kg'],
        ];

        // Ingredientes para Lanches
        $ingredientesLanches = [
            ['name' => 'Pão brioche', 'unit' => 'unidade'],
            ['name' => 'Carne bovina', 'unit' => 'g'],
            ['name' => 'Queijo cheddar', 'unit' => 'g'],
            ['name' => 'Alface', 'unit' => 'unidade'],
            ['name' => 'Tomate', 'unit' => 'unidade'],
            ['name' => 'Salsicha alemã', 'unit' => 'unidade'],
            ['name' => 'Purê de batata', 'unit' => 'g'],
            ['name' => 'Batata palha', 'unit' => 'g'],
            ['name' => 'Tortilha', 'unit' => 'unidade'],
            ['name' => 'Frango', 'unit' => 'g'],
            ['name' => 'Cream cheese', 'unit' => 'g'],
            ['name' => 'Rúcula', 'unit' => 'g'],
            ['name' => 'Bacon', 'unit' => 'g'],
            ['name' => 'Ovo', 'unit' => 'unidade'],
            ['name' => 'Milho', 'unit' => 'g'],
            ['name' => 'Maionese', 'unit' => 'g'],
            ['name' => 'Tortilha de milho', 'unit' => 'unidade'],
            ['name' => 'Abacate', 'unit' => 'unidade'],
        ];

        // Ingredientes para Fitness
        $ingredientesFitness = [
            ['name' => 'Quinoa', 'unit' => 'g'],
            ['name' => 'Frango grelhado', 'unit' => 'g'],
            ['name' => 'Abacate', 'unit' => 'unidade'],
            ['name' => 'Claras de ovos', 'unit' => 'ml'],
            ['name' => 'Espinafre', 'unit' => 'g'],
            ['name' => 'Cogumelos', 'unit' => 'g'],
            ['name' => 'Queijo branco light', 'unit' => 'g'],
            ['name' => 'Açaí', 'unit' => 'ml'],
            ['name' => 'Granola sem açúcar', 'unit' => 'g'],
            ['name' => 'Banana', 'unit' => 'unidade'],
            ['name' => 'Morango', 'unit' => 'g'],
            ['name' => 'Pasta de amendoim', 'unit' => 'g'],
        ];

        $todosIngredientes = array_merge($ingredientesMassas, $ingredientesLanches, $ingredientesFitness);
        
        // Inserir ingredientes e guardar IDs (evitar duplicados)
        $ingredientesIds = [];
        foreach ($todosIngredientes as $ing) {
            $exists = DB::table('ingredients')->where('name', $ing['name'])->first();
            if (!$exists) {
                $ingredientesIds[$ing['name']] = DB::table('ingredients')->insertGetId([
                    'name' => $ing['name'],
                    'unit' => $ing['unit'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $ingredientesIds[$ing['name']] = $exists->id;
            }
        }

        // ============ RELACIONAMENTO recipe_ingredient ============
        // Simplificando: vou associar ingredientes às receitas
        // Você pode detalhar mais as quantidades depois
        
        $relacoes = [
            // Massa 1: Espaguete Carbonara
            ['recipe_index' => 0, 'ingredients' => ['Massa espaguete', 'Ovos', 'Queijo Pecorino', 'Pancetta', 'Pimenta preta']],
            // Massa 2: Lasanha
            ['recipe_index' => 1, 'ingredients' => ['Massa para lasanha', 'Carne moída', 'Molho de tomate', 'Queijo mussarela', 'Manjericão']],
            // Massa 3: Fettuccine Pesto
            ['recipe_index' => 2, 'ingredients' => ['Fettuccine', 'Manjericão', 'Pinhões', 'Queijo Pecorino']],
            // Massa 4: Nhoque
            ['recipe_index' => 3, 'ingredients' => ['Nhoque', 'Batata', 'Molho de tomate', 'Manjericão']],
        ];

        foreach ($relacoes as $rel) {
            $recipeId = $receitasIds[$rel['recipe_index']];
            foreach ($rel['ingredients'] as $ingName) {
                if (isset($ingredientesIds[$ingName])) {
                    DB::table('recipe_ingredient')->insert([
                        'recipe_id' => $recipeId,
                        'ingredient_id' => $ingredientesIds[$ingName],
                        'quantity' => rand(100, 500), // quantidade aleatória em gramas
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }

        $this->command->info('✅ Seed concluído!');
        $this->command->info('📊 Total de receitas inseridas: ' . count($todasReceitas));
        $this->command->info('🍝 Massas: 4');
        $this->command->info('🍔 Lanches: 6');
        $this->command->info('💪 Fitness: 3');
    }
}