<template>
    <div>
        <ResultadosList ref="list" :items="items" :loading="loading" :permissions="permissions" :idPuntoCarga="idPuntoCarga"
            :idCuenta="atencion.IdCuenta" @click:crud="$refs.form.open(atencion.IdCuenta)" :title="title" :icon="icon" />
        <AtencionFilesUpload ref="form" :permissions="permissions" :loading="loading" :idPuntoCarga="idPuntoCarga"
            @submited="$refs.list.getData()" />
    </div>
</template>

<script>
import ResultadosList from '@moduleCommon/components/Resultados/ResultadosList.vue'
export default {
    props: {
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        atencion: { type: Object, default: () => { } },
        idPuntoCarga: { type: Number, required: true },
        title: { type: String, required: true },
        icon: { type: String, required: true },
        permissions: { type: String, required: true },
    },
    components: {
        ResultadosList,
    },
}
</script>

<style></style>
