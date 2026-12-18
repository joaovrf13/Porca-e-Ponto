import { createApp } from 'vue';
import FormularioCliente from './components/FormularioCliente.vue';


const destino = document.querySelector('#formulario-cliente');
const botaoNovoCliente = document.querySelector('#abrir-novo-cliente');
const janelaNovoCliente = document.querySelector('#novo-cliente');
const botaoCancelar = document.querySelector('#cancelar-novo-cliente');



if (destino) {
    createApp(FormularioCliente,{
        nomeInicial: destino.querySelector('#nome').value,
        documentoInicial: destino.querySelector('#documento').value,
    }).mount(destino);
}

if (botaoNovoCliente && janelaNovoCliente) {
    botaoNovoCliente.addEventListener('click', () =>{
        janelaNovoCliente.showModal();
    });
}

if (botaoCancelar && janelaNovoCliente) {
    botaoCancelar.addEventListener('click', () =>{
        janelaNovoCliente.close();
    });
}