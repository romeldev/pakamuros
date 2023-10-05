<template>
    <div>
        <AnatomiaPatologicaList ref="list" :items="items" :loading="loading" :readMode="readMode"
            :idPuntoCarga="idPuntoCarga" @click:crud="$refs.form.open(atencion.IdCuenta)" />
        <AtencionFilesUpload ref="form" :readMode="readMode" :loading="loading" :idPuntoCarga="idPuntoCarga"
            @submited="$refs.list.getData(atencion.IdCuenta)" />
    </div>
</template>

<script>
import AnatomiaPatologicaList from '@moduleCommon/components/Resultados/AnatomiaPatologica/AnatomiaPatologicaList.vue'
export default {
    props: {
        readMode: { type: Boolean, default: false },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        atencion: { type: Object, default: () => { } },
        idPuntoCarga: { type: Number, default: 3 },
    },
    components: {
        AnatomiaPatologicaList,
    },
}
</script>

<style></style>
