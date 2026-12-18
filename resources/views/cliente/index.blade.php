@vite(['resources/css/app.css', 'resources/js/formulario.js'])

<h1>Clientes</h1>


@if (session('sucesso'))
    <p role="status" class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-green-800">
        {{ session('sucesso') }}
    </p>
@endif

<button type="button" id="abrir-novo-cliente" class="rounded-lg bg-[#FFC722] px-4 py-2 font-semibold text-neutral-950">
    Novo cliente
</button>

<ul>
    @forelse ($clientes as $cliente)
        <li>{{ $cliente->nome }}</li>
    @empty
        <li>Nenhum cliente cadastrado.</li>
    @endforelse
</ul>

<dialog  id="novo-cliente" class="fixed inset-0 m-auto w-[calc(100%_-_2rem)] max-w-xl rounded-2xl backdrop:bg-black/60">
    @include('cliente._formulario', ['emJanela' => true])
</dialog>