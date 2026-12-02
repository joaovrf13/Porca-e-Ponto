<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrdemDeServicoController extends Controller
{
    public function index()
    {
        return view('ordem_de_servico.index');
    }
}
