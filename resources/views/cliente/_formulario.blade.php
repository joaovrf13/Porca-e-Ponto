  <div class="mx-auto max-w-xl rounded-2xl bg-white p-8 shadow-lg">

        <h1 class="mb-5 border-b border-neutral-200 pb-4 text-2xl font-bold">
            Novo Cliente
        </h1>


        <form method="POST" action="{{ route('cliente.store') }}" class= "max-w-xl">
            @csrf

            <div id="formulario-cliente" @class([
                '[&_#documento]:border-red-700' => $errors->has('documento'),
            ])>
                <label for="nome" class="block font-semibold">Nome do cliente</label>
                <input type="text" id="nome" name="nome" class="mt-2 w-full rounded-lg border border-neutral-300 px-3 py-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-700" value="{{ old('nome') }}" required>
                <label for="documento" class="mt-4 block font-semibold ">Documento</label>
                <input type="text" id="documento" name="documento" class="mt-2 w-full rounded-lg border border-neutral-300 px-3 py-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-700" value="{{ old('documento') }}" required>
            </div>
             
             @error('documento')
                <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
             @enderror

            @if ($emJanela ?? false)
                <button type="button" id="cancelar-novo-cliente" class="rounded-lg border border-neutral-300 px-4 py-2">
                    Cancelar
                </button>
            @endif
            <div class="mt-8 flex justify-end border-t border-neutral-200 pt-4">
                <button type="submit" class="rounded-lg bg-[#FFC722] px-4 py-2 font-semibold text-neutral-950">
                    Salvar cliente
                </button>
            </div>
        </form>
    </div>