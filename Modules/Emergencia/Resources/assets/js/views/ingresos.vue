<template>
    <div class="pt-3">
        <IngresoForm
            ref="IngresoForm"
            :IdTipoServicio="IdTipoServicio"
            @submited="$refs.IngresoList.updateItem($event)"
        />

        <IngresoList
            ref="IngresoList"
            :IdTipoServicio="IdTipoServicio"
            @click:crud="$refs.IngresoForm.openForm($event)"
            @click:crud-sv="$refs.SignosVitalesForm.openForm($event)"
            @click:crud-triaje="$refs.TriajeForm.openForm($event)"
        />

        <SignosVitalesForm
            ref="SignosVitalesForm"
            @submited="$refs.IngresoList.updateItemSV($event)"
        />

        <TriajeForm
            ref="TriajeForm"
            :IdTipoServicio="IdTipoServicio"
            @submited="$refs.IngresoList.updateItemTriaje($event)"
        />
    </div>
</template>

<script>
import IngresoList from './../components/Ingreso/IngresoList.vue'
import IngresoForm from './../components/Ingreso/IngresoForm.vue'
import TriajeForm from './../components/Ingreso/TriajeForm.vue'
import SignosVitalesForm from './../components/Ingreso/SignosVitalesForm.vue'

export default {
    components: {
        IngresoList,
        IngresoForm,
        TriajeForm,
        SignosVitalesForm,
    },

    data() {
        return {
            IdTipoServicio: 2,
        }
    },


}
</script>
