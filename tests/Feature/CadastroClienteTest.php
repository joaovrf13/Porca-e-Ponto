<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class CadastroClienteTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejeita_cpf_com_segundo_digito_invalido(): void
    {
        $response = $this->post(route('clientes.store'),   [
            'nome' => 'João Victor',
            'documento' => '012.345.678-91',
        ]);

        $response->assertSessionHasErrors('documento');
        $this->assertDatabaseCount('clientes', 0);
    }

    public function test_aceita_cpf_valido(): void
    {
        $response = $this->post(route('clientes.store'),   [
            'nome' => 'João Victor',
            'documento' => '012.345.678-90',
        ]);

        $dados = [
         'nome' =>  'João Victor',
           'documento' => '01234567890'
        ];


        $this->assertDatabaseHas('clientes',$dados);


        $response->assertSessionDoesntHaveErrors('documento');
    }
}
