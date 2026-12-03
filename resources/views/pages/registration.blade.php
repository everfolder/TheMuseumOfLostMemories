@extends('layout.app')
@section('title')
    Регистрция
@endsection
@section('content')
    <h1>Зарегистратироваться</h1>
    <div>
        <form method="post" action="{{route('user.register')}}">
            @csrf
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" class="form-control @error('login') is-invalid @enderror " id="login" name="login" aria-describedby="emailHelp">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('login') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="fio" class="form-label">ФИО</label>
                <input type="text" class="form-control @error('fio') @enderror" id="fio" name="fio" placeholder="Иванов Иван Иванович">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('fio') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Адрес электронной почты</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" aria-describedby="emailHelp">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('email') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('password') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input @error('check') is-invalid @enderror" id="check" name="check">
                <label class="form-check-label" for="check">Подтверждение на обработку персональных данных</label>
                <div class="invalid-feedback" id="validationServerUsernameFeedback">
                    @error('check') {{$message}} @enderror
                </div>
            </div>
            <div class="mb-3">
                <a href="{{route('auth')}}">Еще не регистрировались? Авторизация</a>
            </div>
            <button type="submit" class="btn btn-primary">Зарегистрироваться</button>
        </form>
    </div>
@endsection
