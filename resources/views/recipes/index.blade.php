@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="text-center mb-5">

        <h1 class="display-4 fw-bold">
            🍽️ Sistema de Receitas
        </h1>

        <p class="lead text-muted">
            Gerencie receitas culinárias com Laravel
        </p>

    </div>

    <div class="row">

        @foreach($recipes as $recipe)

        <div class="col-md-4 mb-4">

            <div class="card shadow border-0 h-100">

                <img
                    src="{{ $recipe->imagem }}"
                    class="card-img-top"
                    style="height: 250px; object-fit: cover;"
                >

                <div class="card-body d-flex flex-column">

                    <h3 class="fw-bold">
                        {{ $recipe->nome }}
                    </h3>

                    <p class="text-muted">
                        {{ $recipe->descricao }}
                    </p>

                    <span class="badge bg-primary mb-3">
                        Tempo: {{ $recipe->tempo }}
                    </span>

                    <a
                        href="{{ route('recipes.show', $recipe->id) }}"
                        class="btn btn-primary mt-auto"
                    >
                        Ver Receita
                    </a>

                </div>

            </div>

        </div>

        @endforeach

    </div>

</div>

@endsection