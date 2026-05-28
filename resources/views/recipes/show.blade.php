@extends('layouts.app')

@section('content')
<style>
    .recipe-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0;
        color: white;
        margin-bottom: 40px;
    }
    
    .recipe-card-detail {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }
    
    .ingredient-list {
        list-style: none;
        padding: 0;
    }
    
    .ingredient-list li {
        padding: 12px 0;
        border-bottom: 1px solid #eee;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .ingredient-list li i {
        color: #28a745;
        width: 24px;
    }
    
    .preparation-step {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
        padding: 15px;
        background: #f8f9fa;
        border-radius: 12px;
        transition: all 0.3s;
    }
    
    .preparation-step:hover {
        background: #e9ecef;
        transform: translateX(5px);
    }
    
    .step-number {
        width: 35px;
        height: 35px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        flex-shrink: 0;
    }
    
    .info-badge {
        background: rgba(255,255,255,0.2);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-voltar {
        background: rgba(255,255,255,0.2);
        border: none;
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        transition: all 0.3s;
    }
    
    .btn-voltar:hover {
        background: rgba(255,255,255,0.3);
        color: white;
    }
</style>

<div class="recipe-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ url()->previous() }}" class="btn-voltar">
                <i class="bi bi-arrow-left"></i> Voltar
            </a>
            @auth
                @if(auth()->id() == $recipe->user_id)
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-three-dots"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('recipes.edit', $recipe) }}">
                                <i class="bi bi-pencil"></i> Editar
                            </a>
                        </li>
                        <li>
                            <button class="dropdown-item text-danger" onclick="confirmDelete({{ $recipe->id }}, '{{ $recipe->title }}', '{{ route('recipes.destroy', $recipe) }}')">
                                <i class="bi bi-trash"></i> Excluir
                            </button>
                        </li>
                    </ul>
                </div>
                @endif
            @endauth
        </div>
        
        <h1 class="display-4 fw-bold mt-4">{{ $recipe->title }}</h1>
        <p class="lead">{{ $recipe->description ?? 'Uma receita deliciosa para você!' }}</p>
        
        <div class="d-flex gap-3 mt-4 flex-wrap">
            <span class="info-badge">
                <i class="bi bi-clock"></i> {{ $recipe->preparation_time ?? '30' }} min
            </span>
            <span class="info-badge">
                <i class="bi bi-star-fill text-warning"></i> {{ number_format($recipe->rating ?? 4.5, 1) }}
            </span>
            @if($recipe->category)
            <span class="info-badge">
                <i class="bi bi-folder"></i> {{ $recipe->category->name }}
            </span>
            @endif
            <span class="info-badge">
                <i class="bi bi-people"></i> {{ $recipe->servings ?? 4 }} porções
            </span>
            <span class="info-badge">
                <i class="bi bi-thermometer-half"></i> {{ $recipe->difficulty ?? 'Médio' }}
            </span>
        </div>
    </div>
</div>

<div class="container mb-5">
    <div class="row">
        <!-- Coluna da Esquerda - Ingredientes -->
        <div class="col-md-5">
            <div class="recipe-card-detail">
                <h3 class="mb-4">
                    <i class="bi bi-basket text-success"></i> 🛒 Ingredientes
                </h3>
                <ul class="ingredient-list">
                    @php
                        $ingredientes = explode("\n", $recipe->ingredients ?? '');
                    @endphp
                    @foreach($ingredientes as $ingrediente)
                        @if(trim($ingrediente))
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            {{ trim($ingrediente) }}
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
        </div>
        
        <!-- Coluna da Direita - Modo de Preparo -->
        <div class="col-md-7">
            <div class="recipe-card-detail">
                <h3 class="mb-4">
                    <i class="bi bi-egg-fried text-primary"></i> 👨‍🍳 Modo de Preparo
                </h3>
                
                @php
                    $steps = explode("\n", $recipe->preparation_method ?? '');
                @endphp
                
                @foreach($steps as $index => $step)
                    @if(trim($step))
                    <div class="preparation-step">
                        <div class="step-number">{{ $index + 1 }}</div>
                        <div class="step-text">{{ trim($step) }}</div>
                    </div>
                    @endif
                @endforeach
            </div>
            
            <!-- Informações Adicionais -->
            <div class="recipe-card-detail">
                <h5 class="mb-3">ℹ️ Informações Adicionais</h5>
                <div class="row">
                    <div class="col-6">
                        <div class="bg-light p-3 rounded text-center">
                            <i class="bi bi-calendar fs-4 text-primary"></i>
                            <p class="mb-0 small text-muted">Publicado em</p>
                            <strong>{{ $recipe->created_at ? $recipe->created_at->format('d/m/Y') : date('d/m/Y') }}</strong>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-light p-3 rounded text-center">
                            <i class="bi bi-person fs-4 text-primary"></i>
                            <p class="mb-0 small text-muted">Por</p>
                            <strong>{{ $recipe->user->name ?? 'Admin' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection