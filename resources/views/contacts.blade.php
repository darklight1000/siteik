@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <h1>Контакты</h1>
        <p class="lead">Свяжитесь с нами любым удобным способом</p>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Наши контакты</h5>
                <p class="card-text">
                    <strong>Телефон:</strong> +7 (123) 456-78-90<br>
                    <strong>Email:</strong> info@myshop.ru<br>
                    <strong>Адрес:</strong> г. Москва, ул. Примерная, д. 123
                </p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Режим работы</h5>
                <p class="card-text">
                    Понедельник - Пятница: 09:00 - 20:00<br>
                    Суббота: 10:00 - 18:00<br>
                    Воскресенье: выходной
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Напишите нам</h5>
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Имя</label>
                        <input type="text" class="form-control" id="name">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Сообщение</label>
                        <textarea class="form-control" id="message" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection