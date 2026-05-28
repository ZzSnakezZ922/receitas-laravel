@extends('layouts.app')

@section('content')

{{-- HERO --}}
<div 
    class="text-center text-white py-5"
    style="
        background: linear-gradient(135deg, #667eea, #764ba2);
    "
>

    <div class="container">

        <h1 class="display-3 fw-bold mb-3">
            🍳 Sistema de Receitas
        </h1>

        <p class="lead mb-4">
            Gerencie receitas culinárias com Laravel, Bootstrap e MySQL.
        </p>

        <a href="/recipes" class="btn btn-light btn-lg shadow">
            Ver Receitas
        </a>

    </div>

</div>

{{-- CARDS --}}
<div class="container py-5">

    <div class="row g-4">

        {{-- Pizza --}}
        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <img
                    src="https://images.unsplash.com/photo-1513104890138-7c749659a591"
                    class="card-img-top"
                    style="height: 300px; object-fit: cover;"
                >

                <div class="card-body d-flex flex-column">

                    <h3 class="fw-bold">
                        Pizza Artesanal
                    </h3>

                    <p class="text-muted">
                        Receita italiana deliciosa com ingredientes frescos.
                    </p>

                    <a 
                        href="/recipes/1"
                        class="btn btn-primary mt-auto"
                    >
                        Ver Receita
                    </a>

                </div>

            </div>

        </div>

        {{-- Hambúrguer --}}
        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <img
                    src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd"
                    class="card-img-top"
                    style="height: 300px; object-fit: cover;"
                >

                <div class="card-body d-flex flex-column">

                    <h3 class="fw-bold">
                        Hambúrguer Gourmet
                    </h3>

                    <p class="text-muted">
                        Hambúrguer artesanal com queijo cheddar e bacon.
                    </p>

                    <a 
                        href="/recipes/2"
                        class="btn btn-primary mt-auto"
                    >
                        Ver Receita
                    </a>

                </div>

            </div>

        </div>

        {{-- Massa --}}
        <div class="col-md-4">

            <div class="card shadow border-0 h-100">

                <img
                    src="https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9"
                    class="card-img-top"
                    style="height: 300px; object-fit: cover;"
                >

                <div class="card-body d-flex flex-column">

                    <h3 class="fw-bold">
                        Massa Italiana
                    </h3>

                    <p class="text-muted">
                        Macarrão ao molho especial preparado artesanalmente.
                    </p>

                    <a 
                        href="/recipes/3"
                        class="btn btn-primary mt-auto"
                    >
                        Ver Receita
                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection