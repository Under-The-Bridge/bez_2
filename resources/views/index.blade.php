@extends('layout')
@section('content')
    @forelse($posts as $post)
        <div class="card mb-3" style="max-width: 540px;">
          <div class="row g-0">
            <div class="col-md-8">
              <div class="card-body">
                <h5 class="card-title">{{$post->title}}</h5>
                <p class="card-text">{{$post->desc}}</p>
                <p class="card-text"><small class="text-body-secondary">{{$post->user->name}}</small></p>
                @if (Auth::id() == $post->user->id)
                    <form action="{{route('delete_post',$post->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button type="submit" type="button" class="btn btn-danger">Удалить</button>
                    </form>
                @endif
              </div>
            </div>
          </div>
        </div>
	@empty
	<h3>пусто</h3>
    @endforelse
@endsection
