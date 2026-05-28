@extends('layouts.app')

@section('content')
<div class="container">
    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb" class="mt-3">
        <ol class="breadcrumb-custom">
            <li class="breadcrumb-item">
                <i class="bi bi-house-door-fill breadcrumb-icon"></i>
                <a href="{{ route('home') }}">Home</a>
            </li>
            <li class="breadcrumb-separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="breadcrumb-item">
                <i class="bi bi-folder-fill breadcrumb-icon"></i>
                <a href="{{ route('categories.index') }}">Categorias</a>
            </li>
            <li class="breadcrumb-separator">
                <i class="bi bi-chevron-right"></i>
            </li>
            <li class="breadcrumb-item active">
                <i class="bi bi-tag-fill breadcrumb-icon"></i>
                {{ $category->name }}
            </li>
        </ol>
    </nav>
</div>

<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <!-- Cabeçalho da Categoria -->
            <div class="card bg-dark text-white mb-4 shadow">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h1 class="display-5 fw-bold">{{ $category->name }}</h1>
                            <p class="lead">{{ $category->description ?? 'Receitas deliciosas para você!' }}</p>
                            <p class="mb-0">
                                <span class="badge bg-warning text-dark">
                                    📊 {{ $category->recipes->count() }} receitas encontradas
                                </span>
                            </p>
                        </div>
                        <div>
                            <a href="{{ route('categories.index') }}" class="btn btn-outline-light">
                                ← Voltar
                            </a>
                            @auth
                                <a href="{{ route('recipes.create') }}?category={{ $category->id }}" class="btn btn-success">
                                    ➕ Nova Receita
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lista de Receitas -->
            @if($category->recipes->count() > 0)
                <div class="row">
                    @foreach($category->recipes as $recipe)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100 shadow-sm border-0">
                            @if($recipe->image)
                                <img src="{{ asset('storage/' . $recipe->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $recipe->title }}"
                                     style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-secondary bg-opacity-25 text-center p-5">
                                    <span style="font-size: 3rem;">🍽️</span>
                                </div>
                            @endif
                            
                            <div class="card-body">
                                <h5 class="card-title fw-bold">{{ $recipe->title }}</h5>
                                <p class="card-text text-muted">
                                    {{ Str::limit($recipe->description ?? 'Sem descrição', 100) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <span>⏱️ {{ $recipe->preparation_time ?? '30' }} min</span>
                                        @if($recipe->user)
                                            <br>👤 {{ $recipe->user->name }}
                                        @endif
                                    </small>
                                    <a href="{{ route('recipes.show', $recipe) }}" class="btn btn-sm btn-primary">
                                        Ver Receita →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-info text-center">
                    <h4>😢 Nenhuma receita encontrada nesta categoria</h4>
                    <p>Seja o primeiro a adicionar uma receita em <strong>{{ $category->name }}</strong>!</p>
                    @auth
                        <a href="{{ route('recipes.create') }}?category={{ $category->id }}" class="btn btn-primary mt-2">
                            ➕ Adicionar Receita
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary mt-2">
                            🔑 Faça login para adicionar receitas
                        </a>
                    @endauth
                </div>
            @endif
        </div>
    </div>
</div>
@endsection