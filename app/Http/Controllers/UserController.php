<?php

namespace App\Http\Controllers;

use App\Models\User;
use Exception;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function create (){
        //Carrega a View
        return view('users.create');
    }
    public function store(Request $request) {
        //dd($request);
        try{
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password
            ]);
            return redirect()->route('user.create')->with('sucesso',
            'Usuario cadastrado com sucesso');
        } catch( Exception $e) {
            return back()->withInput()->with('ERRO',
            'Cadastro não foi efetuador por duplicação de email');
        }
    }
    public function inicio (){
        return view('welcome');
    }
}

