@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="fw-bold">📂 Categorias</h1>
                @auth
                    <a href="{{ route('categories.create') }}" class="btn btn-success">
                        ➕ Nova Categoria
                    </a>
                @endauth
            </div>
            
            <div class="row">
                @forelse($categories as $category)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h3 class="card-title text-primary fw-bold">{{ $category->name }}</h3>
                                <span class="badge bg-primary rounded-pill">
                                    📊 {{ $category->recipes->count() }} receitas
                                </span>
                            </div>
                            
                            <p class="card-text text-muted">
                                {{ $category->description ?? 'Explore nossas receitas deliciosas!' }}
                            </p>
                            
                            <div class="mt-3">
                                <a href="{{ route('categories.show', $category) }}" class="btn btn-warning">
                                    👉 Ver Receitas
                                </a>
                                @auth
                                    <div class="btn-group float-end">
                                        <a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-outline-primary">
                                            ✏️
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="deleteCategory({{ $category->id }})">
                                            🗑️
                                        </button>
                                    </div>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <h4>😢 Nenhuma categoria cadastrada ainda</h4>
                        @auth
                            <p>Clique no botão "Nova Categoria" para começar!</p>
                        @else
                            <p>Faça login para adicionar categorias!</p>
                        @endauth
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@auth
<form id="delete-form" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script>
function deleteCategory(id) {
    if (confirm('Tem certeza que deseja excluir esta categoria?')) {
        let form = document.getElementById('delete-form');
        form.action = '/categories/' + id;
        form.submit();
    }
}
</script>
@endauth
@endsection