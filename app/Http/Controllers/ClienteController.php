<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;
use Illuminate\Support\Facades\Validator;

class ClienteController extends Controller
{
    public function index(){
        $clientes = Cliente::orderBy('nome')->get();

        return view('cliente.index', ['clientes' => $clientes]);
    }



    public function create()
    {
        return view('cliente.create');
    }

    public function store(Request $request)
    {
       $dados = $request->validate([
            'nome' =>['required','string'],
            'documento' => ['required','string'],
       ]);

       $documentoLimpo = preg_replace('/[.\/-]/', '', $dados['documento']);

        $FormatoDocumento = preg_match('/\A[0-9]{11}\z|\A[A-Z0-9]{12}[0-9]{2}\z/', $documentoLimpo) === 1;

        if($FormatoDocumento &&  $documentoLimpo === str_repeat($documentoLimpo[0],11)){
            $FormatoDocumento = false;
        }

       if(!$FormatoDocumento){
        throw \Illuminate\Validation\ValidationException::withMessages([
            'documento' => 'Informe um documento válido',
        ]);
       }
       
       if (strlen($documentoLimpo) === 11){
            $baseCPF = substr($documentoLimpo, 0, 9);
            $Digito = $documentoLimpo[9];

            $somaDocumento = 0;

            for ($i = 0; $i < strlen($baseCPF);$i++){
                $somaDocumento += (int)$baseCPF[$i] * (10 - $i);
            }

            $resto = $somaDocumento % 11;

            if ($resto < 2){
                $digitoCalculado = 0;
            } else {
                $digitoCalculado = 11 - $resto;
            }

            if ($digitoCalculado !== (int)$Digito) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'documento' => 'Informe um documento válido',
                ]);
            }

            $baseSegundoDigito = $baseCPF . $digitoCalculado;

            $somaSegundoDigito = 0;

            for($i = 0; $i < strlen($baseSegundoDigito); $i++){
                $somaSegundoDigito += (int)$baseSegundoDigito[$i] * (11 - $i);
            }

            $restoSegundo = $somaSegundoDigito % 11;

            if ($restoSegundo < 2){
                $digitoCalculadoSegundo = 0;
            } else {
                $digitoCalculadoSegundo = 11 - $restoSegundo;
            }

            if ($digitoCalculadoSegundo !== (int)$documentoLimpo[10]){
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'documento' => 'Informe um documento válido',
                ]);
            }
        }

        $cliente = new cliente;
        $cliente->nome = $request->nome;
        $cliente->documento = $documentoLimpo;

        Validator::make(
            ['documento' => $documentoLimpo],
            ['documento' => ['unique:clientes,documento']],
            ['documento.unique' => 'Este CPF já está cadastrado.']
        )->validate();
       
        $cliente->save();

        return redirect()->route('cliente.index')
            ->with('sucesso', 'Cliente cadastrado com sucesso');
    }
}
