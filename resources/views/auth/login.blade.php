@extends('layouts.app')

@section('content')
{{-- <div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
                <div class="card" style="background: linear-gradient(to bottom right, #eff0f5, #eff0f5, #dedce9) !important;">

                <div class="card-header" style="color: white">Ingresar a Pakamuros</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('login') }}" >
                        @csrf

                        <div class="form-group row">

                            <div class="col-md-12 position-relative" >
                                <i class="fas fa-user position-absolute" style="top: 50%; left: 30px; transform: translateY(-50%); color: #aaa;"></i>
                                <input id="email" placeholder="USUARIO" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="" required autocomplete="email" autofocus onfocus="this.select()" style="padding-left: 40px;">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12 position-relative">
                                <i class="fas fa-lock position-absolute" style="top: 50%; left: 30px; transform: translateY(-50%); color: #aaa;"></i>
                                <input id="password" placeholder="CONTRASEÑA" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required value="" autocomplete="current-password" style="padding-left: 40px;">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                                    <label class="form-check-label" for="remember"  style="color: white">
                                        Recordar datos
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn" style="color: #1175da; background: #bef1f9">
                                    <i class="fas fa-sign-in-alt"></i> <b>INGRESAR</b>
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div> --}}




<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card" style="background: linear-gradient(to bottom right, #eff0f5, #eff0f5, #dedce9) !important; border-radius: 15px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); padding: 20px;">
                <div class="card-header" style="color: #333; font-size: 1.5rem; font-weight: bold; border-bottom: 2px solid #1e3a8a; border-radius: 15px 15px 0 0;">
                    Ingresar a Pakamuros
                </div>
                <img   style="margin-left: 28%;" src="http://pakamuros.test/img/logo-pakamuros1.png" alt="background" width="150vw" height="150vh"   >

                

                <div class="card-body" style="flex: 1; display: flex; flex-direction: column; justify-content: center;">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group row mb-3">
                            <div class="col-md-12 position-relative">
                                <i class="fas fa-user position-absolute" style="top: 50%; left: 30px; transform: translateY(-50%); color: #aaa;"></i>
                                <input id="email" placeholder="USUARIO" type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="" required autocomplete="email" autofocus onfocus="this.select()" style="padding-left: 40px; border-radius: 10px;">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-md-12 position-relative">
                                <i class="fas fa-lock position-absolute" style="top: 50%; left: 30px; transform: translateY(-50%); color: #aaa;"></i>
                                <input id="password" placeholder="CONTRASEÑA" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required value="" autocomplete="current-password" style="padding-left: 40px; border-radius: 10px;">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row mb-3">
                            <div class="col-md-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked >
                                    <label class="form-check-label" for="remember" style="color: #333;">
                                        Recordar datos
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-12 text-center">
                                <button type="submit" class="btn" style="color: #fff; background: #1e3a8a; border-radius: 10px; padding: 10px 20px; border: none;">
                                    <i class="fas fa-sign-in-alt"></i> <b>INGRESAR</b>
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}" style="color: #1175da;">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>





@endsection
