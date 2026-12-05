@extends('layout')
@section('content')
    <form action="{{route('reg')}}" method="post">
        <h4>Регистрация акк</h4>
        @csrf
      <div class="mb-3">
        <label class="form-label">Почта</label>
        <input type="email" class="form-control" name="email">
      </div>
      <div class="mb-3">
        <label class="form-label">Ник</label>
        <input type="text" class="form-control" name="name">
      </div>
      <div class="mb-3">
        <label class="form-label">Пароль</label>
        <input type="password" class="form-control" name="password">
      </div>
      <button type="submit" class="btn btn-primary">Зарегать</button>
    </form>
@endsection
