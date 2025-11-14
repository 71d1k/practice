@extends('layouts.app')

@section('title', $photo->title . ' - Фотоальбом')

@section('content')
<div class="row">
    <div class="col-12">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('photos.index') }}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $photo->title }}</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-body">
                <h1 class="card-title">{{ $photo->title }}</h1>

                <div class="mb-3">
                    <h5>Описание:</h5>
                    <p class="card-text">{{ $photo->description }}</p>
                </div>

                <div class="mb-3">
                    <h5>Изображение:</h5>
                    <img src="{{ asset('images/' . $photo->filename) }}" alt="{{ $photo->title }}" class="img-fluid rounded">
                </div>

                <div class="mb-3">
                    <h5>Дата создания:</h5>
                    <p>{{ $photo->created_at->format('d.m.Y H:i') }}</p>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('photos.edit', $photo) }}" class="btn btn-primary">Редактировать</a>
                    <form action="{{ route('photos.destroy', $photo) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                                onclick="return confirm('Вы уверены, что хотите удалить эту фотографию?')">
                            Удалить
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection