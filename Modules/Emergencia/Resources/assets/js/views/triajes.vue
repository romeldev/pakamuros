<template>
    <div class="pt-3">

        <PreAdminForm ref="PreAdminForm" :IdTipoServicio="IdTipoServicio" @submited="$refs.ResourceList.updateItem($event)"/>

        <SignosVitalesForm ref="SignosVitalesForm"/>

        <TriajeForm ref="TriajeForm" :IdTipoServicio="IdTipoServicio"/>

        <ResourceList
            ref="ResourceList"
            :IdTipoServicio="IdTipoServicio"
            :IdServicioIngreso="IdServicioIngreso"
            @click:openTriaje="$refs.TriajeForm.openForm($event)"
            @click:openPreAdmin="$refs.PreAdminForm.openForm($event)"
            @click:openSignosVitales="$refs.SignosVitalesForm.openForm($event)"
        />

    </div>
</template>

<script>
import ResourceList from './../components/Triaje/TriajeList.vue'
import PreAdminForm from './../components/Triaje/PreAdminForm.vue'
import SignosVitalesForm from './../components/Triaje/SignosVitalesForm.vue'
import TriajeForm from './../components/Triaje/TriajeForm.vue'

export default {
    components: {
        ResourceList,
        TriajeForm,
        PreAdminForm,
        SignosVitalesForm,
    },

    data() {
        return {
            IdTipoServicio: 2,
            IdServicioIngreso: 299,
        }
    },

}
</script>
