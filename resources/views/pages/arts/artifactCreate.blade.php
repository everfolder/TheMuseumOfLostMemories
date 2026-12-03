@extends('layout.app')
@section('title')
    Добавить экспонат
@endsection
@section('content')
    <h1>Добавление</h1>

    <form method="post" action="{{route('artifacts.create.add')}}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Заголовок</label>
            <input type="text" class="form-control" id="title" name="title" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Укажите дату (необязательно)</label>
            <input type="date" class="form-control" id="date" name="date">
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Развернуто опишите</label>
            <textarea type="date" class="form-control" id="description" name="description"></textarea>
        </div>
        <select class="form-select" aria-label="Default select example" id="mood" name="mood">
            <option selected>Выбор настроения</option>
            <option value="One">One</option>
            <option value="Two">Two</option>
            <option value="Three">Three</option>
        </select>
        <select class="form-select" aria-label="Default select example" id="category" name="category">
            <option selected>Выбор категории</option>
            <option value="One">One</option>
            <option value="Two">Two</option>
            <option value="Three">Three</option>
        </select>
        <div class="mb-3">
            <label for="sound_path" class="form-label">Добавить музыку (необязательно)</label>
            <input type="file" class="form-control" id="date" name="date">
        </div>
        <button type="submit" class="btn btn-primary">Добавить</button>
    </form>

@endsection
