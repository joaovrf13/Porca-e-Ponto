import { createApp } from 'vue';
import FormularioCliente from './components/FormularioCliente.vue';


const destino = document.querySelector('#formulario-cliente');

if (destino) {
    createApp(FormularioCliente).mount(destino);
}