@extends('layouts.app')

@section('content')
<div class="container" style="min-height: 80vh;">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">📝 Criar Nova Conta</h3>
                    
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nome</label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control form-control-lg" 
                                   value="{{ old('name') }}" 
                                   required
                                   placeholder="Seu nome completo">
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" 
                                   name="email" 
                                   class="form-control form-control-lg" 
                                   value="{{ old('email') }}" 
                                   required
                                   placeholder="seu@email.com">
                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Senha</label>
                            <input type="password" 
                                   name="password" 
                                   class="form-control form-control-lg" 
                                   required
                                   placeholder="Mínimo 8 caracteres">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Confirmar Senha</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   class="form-control form-control-lg" 
                                   required
                                   placeholder="Digite a senha novamente">
                        </div>

                        <button type="submit" class="btn btn-warning w-100 btn-lg">
                            Cadastrar
                        </button>

                        <div class="text-center mt-3">
                            <a href="{{ route('login') }}" class="text-decoration-none">
                                Já tem conta? Faça login
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection