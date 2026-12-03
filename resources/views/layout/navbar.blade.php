<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid container">
        <a class="navbar-brand" href="{{route('welcome')}}">Музей потерянных воспоминаний</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{route('registration')}}">Регистрация</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('artifacts')}}">Просмотр экспанатов</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="{{route('artifacts.create')}}">Добавить экспонат</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
                </li>
            </ul>
            @auth()
                <div class="d-flex">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 d-flex align-items-center">
                        <li class="nav-item">
                            <a href="{{route('user.logout')}}" class="nav-link">Выйти</a>
                        </li>
                        @if(\Illuminate\Support\Facades\Auth::user()->role == 2)
                            <li class="nav-item">
                                <a href="{{route('admin')}}" class="nav-link">Панель администратора</a>
                            </li>
                        @endif
                        @if(\Illuminate\Support\Facades\Auth::user()->role == 1)
                            <li class="nav-item">
                                <a href="{{route('tutor')}}" class="nav-link">Панель куратора</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a href="{{route('admin')}}" class="nav-link"></a>
                            {{\Illuminate\Support\Facades\Auth::user()->login}}
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>
