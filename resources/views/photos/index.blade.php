@extends('layouts.app')

@section('title', 'Главная - Фотоальбом')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Мои фотографии</h2>
            <a href="{{ route('photos.create') }}" class="btn btn-primary">Добавить фото</a>
        </div>

        @if($photos->count() > 0)
            <div class="row">
                @foreach($photos as $photo)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="{{ route('photos.show', $photo) }}" class="text-decoration-none">
                                        {{ $photo->title }}
                                    </a>
                                </h5>
                                <p class="card-text">{{ Str::limit($photo->description, 100) }}</p>
                                <p class="text-muted small">{{ $photo->filename }}</p>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('photos.edit', $photo) }}" class="btn btn-sm btn-outline-primary">Редактировать</a>
                                    <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Вы уверены, что хотите удалить эту фотографию?')">
                                            Удалить
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center">
                <p class="text-muted">Фотографий пока нет.</p>
                <a href="{{ route('photos.create') }}" class="btn btn-primary">Добавить первую фотографию</a>
            </div>
        @endif
    </div>
</div>
@endsection