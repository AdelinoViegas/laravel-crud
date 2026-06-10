<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
  public function store(Request $request)
  {
    try {
      $request->validate([
          'name' => 'required|string|max:255',
          'age' => 'required|integer|min:1',
          'contact' => 'required|string|max:50',
          'province' => 'required|string|max:100',
          'birthDate' => 'required|date',
      ]);

      User::create([
          'name' => $request->name,
          'age' => $request->age,
          'contact' => $request->contact,
          'province' => $request->province,
          'birthDate' => $request->birthDate,
      ]);

      return redirect()->back()->with('success', 'Usuário foi criado com sucesso!');

    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Erro ao criar o usuário!');
    }
  }
}