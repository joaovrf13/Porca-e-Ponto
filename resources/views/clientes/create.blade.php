<h1>Novo Cliente</h1>


<form method="POST" action="{{ route('clientes.store') }}">
    @csrf
<label for="nome">Nome do Cliente:</label>
<input type="text" id="nome" name="nome" required>

<label for="documento">Documento:</label>
<input type="text" id="documento" name="documento" required>

@error('documento')
    <p style="color: red;">{{ $message }}</p>
@enderror

<button type="submit">Salvar</button>
</form>