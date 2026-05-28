@extends('layouts.app')

@section('content')
<div class="container" style="min-height: 80vh;">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow-lg border-0" style="border-radius: 20px;">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">🔐 Acessar Sistema</h3>
                    
                    <!-- Mensagens de erro do Laravel -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Mensagem de sessão (logout, registro, etc) -->
                    @if (session('status'))
                        <div class="alert alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-bold">Email</label>
                            <input type="email" 
                                   name="email" 
                                   class="form-control form-control-lg" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus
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
                                   placeholder="••••••">
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Lembrar de mim
                            </label>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 btn-lg mb-3">
                            Entrar
                        </button>

                        <div class="text-center">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none small">
                                    Esqueceu sua senha?
                                </a>
                            @endif
                        </div>

                        <hr class="my-4">

                        <div class="text-center">
                            <p class="mb-2">Não tem uma conta?</p>
                            <a href="{{ route('register') }}" class="btn btn-outline-warning">
                                Criar nova conta
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection