<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CADATRO</title>
    <link rel="stylesheet" href="{{ asset ('css/css.css') }}" />
</head>
<body>
    <h1>Cadastro de Usuario</h1>
     @if (session('sucesso'))
         <h2 style="color:chartreuse">
            {{session('sucesso')}}
        </h2>
     @endif
     @if (session('ERRO'))
         <h2 style="color:red">
            {{session('ERRO')}}
         </h2>
     @endif

    <form action="{{ route('user.store') }}" method="POST">
        @csrf
    
        <div>
        <label for="name"> Nome: </label>
        <input type= "text" name="name" id="name" placeholder="Nome completo"
        values="{{ old('name') }}"required><br>
        </div>

        <div>
        <label for="email"> E-mail: </label>
        <input type= "email" name="email" id="email" placeholder="Digite seu e mail"
        values="{{ old('email') }}"required><br>
        </div>

        <div>
        <label for="password"> Senha: </label>
        <input type= "password" name="password" id="password" placeholder="Digite sua senha"
        values="{{ old('password') }}"required><br>
        </div>

        <button type="submit">Cadastrar</button>
    </form>
    <a href="{{ route('iniciar') }}">Voltar</a>
    <script  src= "{{ asset('javascript/js.js') }}"></script>
</body>
</html>
