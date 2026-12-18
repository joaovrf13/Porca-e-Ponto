<script setup>
defineProps({
    nomeInicial: String,
    documentoInicial: String, 
});
</script>

<template>
    <label for="nome" class="block font-semibold">Nome do cliente</label>
    <input type="text" id="nome" name="nome" class="mt-2 w-full rounded-lg border border-neutral-300 px-3 py-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-700 " :value=nomeInicial  required>
    <label for="documento" class="mt-4 block font-semibold">Documento</label>
   <input type="text" id="documento" name="documento" class="mt-2 w-full rounded-lg border border-neutral-300 px-3 py-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-neutral-700 " :value=documentoInicial required>
</template>
