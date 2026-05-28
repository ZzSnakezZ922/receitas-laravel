@extends('layouts.app')

@section('content')
<div class="container py-4">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark text-white border-0 shadow">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="display-5 fw-bold mb-2">
                                👋 Olá, {{ Auth::user()->name }}!
                            </h1>
                            <p class="lead mb-0">
                                Bem-vindo ao seu Dashboard de Receitas
                            </p>
                            <small>Email: {{ Auth::user()->email }}</small>
                        </div>
                        <div class="text-center">
                            <div class="bg-white bg-opacity-25 rounded-circle p-3">
                                <span style="font-size: 3rem;">🍔</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <span style="font-size: 2rem;">📚</span>
                    </div>
                    <h3 class="fw-bold">{{ $totalRecipes ?? 0 }}</h3>
                    <p class="text-muted mb-0">Total de Receitas</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <span style="font-size: 2rem;">📁</span>
                    </div>
                    <h3 class="fw-bold">{{ $totalCategories ?? 0 }}</h3>
                    <p class="text-muted mb-0">Categorias</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <span style="font-size: 2rem;">🥚</span>
                    </div>
                    <h3 class="fw-bold">{{ $totalIngredients ?? 0 }}</h3>
                    <p class="text-muted mb-0">Ingredientes</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3 d-inline-block mb-3">
                        <span style="font-size: 2rem;">📅</span>
                    </div>
                    <h3 class="fw-bold">{{ date('d/m/Y') }}</h3>
                    <p class="text-muted mb-0">Data de Hoje</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <h4 class="mb-0 fw-bold">⚡ Ações Rápidas</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('recipes.create') }}" class="text-decoration-none">
                                <div class="card border-0 bg-primary bg-opacity-10 text-center p-3">
                                    <span style="font-size: 2rem;">➕</span>
                                    <h6 class="mt-2 mb-0 text-dark">Nova Receita</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('categories.create') }}" class="text-decoration-none">
                                <div class="card border-0 bg-success bg-opacity-10 text-center p-3">
                                    <span style="font-size: 2rem;">📂</span>
                                    <h6 class="mt-2 mb-0 text-dark">Nova Categoria</h6>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('profile.edit') }}" class="text-decoration-none">
                                <div class="card border-0 bg-info bg-opacity-10 text-center p-3">
                                    <span style="font-size: 2rem;">⚙️</span>
                                    <h6 class="mt-2 mb-0 text-dark">Editar Perfil</h6>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Recipes -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold">🍽️ Últimas Receitas</h4>
                        <a href="{{ route('recipes.index') }}" class="btn btn-sm btn-outline-dark">
                            Ver todas →
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(isset($recentRecipes) && $recentRecipes->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Receita</th>
                                        <th>Categoria</th>
                                        <th>Data</th>
                                        <th>Ação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentRecipes as $recipe)
                                    <tr>
                                        <td>{{ $recipe->title }}</td>
                                        <td>
                                            @if($recipe->category)
                                                {{ $recipe->category->name }}
                                            @else
                                                Sem categoria
                                            @endif
                                        </td>
                                        <td>{{ $recipe->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-primary">
                                                Ver
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p>Nenhuma receita cadastrada ainda.</p>
                            <a href="{{ route('recipes.create') }}" class="btn btn-primary">
                                Criar primeira receita
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection