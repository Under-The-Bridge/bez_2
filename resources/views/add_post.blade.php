@extends('layout')
@section('content')
    <form action="{{route('create_post')}}" method="post">
    <h4>Создать пост</h4>
    @csrf
      <div class="mb-3">
        <label class="form-label">Заголовок</label>
        <input type="text" class="form-control" name="title">
      </div>
      <div class="mb-3">
        <label class="form-label">Описание</label>
        <input type="text" class="form-control" name="desc">
      </div>
      <button type="submit" class="btn btn-primary">Создать</button>
    </form>
@endsection
