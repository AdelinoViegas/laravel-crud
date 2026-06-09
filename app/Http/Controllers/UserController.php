<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
  public function store(Request $request)
  {
    $request->validate([
      'name' => 'required',
      'age' => 'required|integer',
      'contact' => 'required',
      'province' => 'required',
      'birthDate' => 'required|date',
    ]);

    User::create([
      'name' => $request->name,
      'age' => $request->age,
      'contact' => $request->contact,
      'province' => $request->province,
      'birthDate' => $request->birthDate,
    ]);

    return redirect()->back()->with('success', 'Usuário criado com sucesso!');
  }
}