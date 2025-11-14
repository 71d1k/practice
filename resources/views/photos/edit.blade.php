@extends('layouts.app')

@section('title', 'Редактировать фотографию - Фотоальбом')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('photos.index') }}">Главная</a></li>
                <li class="breadcrumb-item"><a href="{{ route('photos.show', $photo) }}">{{ $photo->title }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Редактировать</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header">
                <h3>Редактировать фотографию</h3>
            </div>
            <div class="card-body">
                <form action="{{ route('photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">Название фотографии *</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror"
                               id="title" name="title" value="{{ old('title', $photo->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Описание *</label>
                        <textarea class="form-control @error('description') is-invalid @enderror"
                                  id="description" name="description" rows="4" required>{{ old('description', $photo->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="current_image" class="form-label">Текущее изображение</label>
                        <div>
                            <img src="{{ asset('images/' . $photo->filename) }}" alt="{{ $photo->title }}" class="img-thumbnail" style="max-width: 200px;">
                            <p class="mt-2 text-muted">{{ $photo->filename }}</p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Новое изображение (необязательно)</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                               id="image" name="image" accept=".jpg,.jpeg,.png">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Разрешены только файлы JPG, JPEG, PNG (макс. 2MB). Оставьте пустым, чтобы сохранить текущее изображение.</div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                        <a href="{{ route('photos.show', $photo) }}" class="btn btn-secondary">Отмена</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection