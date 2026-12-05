@extends('layout')
@section('content')
    <form action="{{route('auth')}}" method="post">
        <h4>Вход в акк</h4>
    @csrf
      <div class="mb-3">
        <label class="form-label">Почта</label>
        <input type="email" class="form-control" name="email">
      </div>
      <div class="mb-3">
        <label class="form-label">Пароль</label>
        <input type="password" class="form-control" name="password">
      </div>
      <button type="submit" class="btn btn-primary">Войти</button>
    </form>
@endsection
