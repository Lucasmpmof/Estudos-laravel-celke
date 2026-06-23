<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset ('css/css.css') }}" />
    <title>Document</title>
</head>
<body>
    <h1>OLA MUNDO</h1>
    <section class="opções">

        <div><a href="{{ route('user.create') }}">Cadastrar</a></div>
    </section>
    <script  src= "{{ asset('javascript/js.js') }}"></script>
</body>
</html>

