@extends('layout.app')
@section('title')
    Регистрция
@endsection
@section('content')
    <h1>Зарегистратироваться</h1>
    <div>
        <form method="post" action="{{route('user.login')}}">
            @csrf
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" class="form-control @error('login') is-invalid @enderror " id="login" name="login" aria-describedby="emailHelp">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('login') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('password') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <a href="{{route('registration')}}">Уже есть учетная запись? Войти</a>
            </div>
            <button type="submit" class="btn btn-primary">Авторизация</button>
        </form>
    </div>
@endsection
