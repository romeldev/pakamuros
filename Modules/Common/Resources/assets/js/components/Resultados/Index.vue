<template>
    <div>
        <ResultadosList ref="list" :items="items" :loading="loading" :readMode="readMode" :idPuntoCarga="idPuntoCarga"
            :idCuenta="atencion.IdCuenta" @click:crud="$refs.form.open(atencion.IdCuenta)" :title="title" :icon="icon" />
        <AtencionFilesUpload ref="form" :readMode="readMode" :loading="loading" :idPuntoCarga="idPuntoCarga"
            @submited="$refs.list.getData()" />
    </div>
</template>

<script>
import ResultadosList from '@moduleCommon/components/Resultados/ResultadosList.vue'
export default {
    props: {
        readMode: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        atencion: { type: Object, default: () => { } },
        idPuntoCarga: { type: Number, required: true },
        title: { type: String, required: true },
        icon: { type: String, required: true },
    },
    components: {
        ResultadosList,
    },
}
</script>

<style></style>
