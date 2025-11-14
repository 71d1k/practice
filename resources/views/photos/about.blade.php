@extends('layouts.app')

@section('title', 'О приложении - Фотоальбом')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('photos.index') }}">Главная</a></li>
                <li class="breadcrumb-item active" aria-current="page">О приложении</li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header">
                <h2>О фотоальбоме</h2>
            </div>
            <div class="card-body">
                <p>Добро пожаловать в наше веб-приложение "Фотоальбом"! Это простое и удобное приложение для хранения и управления вашими фотографиями.</p>

                <h4>Возможности приложения:</h4>
                <ul>
                    <li>Просмотр списка всех фотографий</li>
                    <li>Добавление новых фотографий с описанием</li>
                    <li>Редактирование информации о фотографиях</li>
                    <li>Удаление фотографий</li>
                    <li>Подробный просмотр каждой фотографии</li>
                </ul>

                <h4>Технологии:</h4>
                <p>Приложение разработано с использованием фреймворка Laravel и Bootstrap для создания современного и responsive интерфейса.</p>

                <p class="mt-4">
                    <a href="{{ route('photos.index') }}" class="btn btn-primary">Перейти к фотоальбому</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection