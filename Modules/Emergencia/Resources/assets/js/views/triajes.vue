<template>
    <div class="pt-3">
        <ResourceList
            ref="resourceList"
            @click:crud="$refs.resourceForm.openForm($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdServicioIngreso="IdServicioIngreso"
        />
        <ResourceForm
            ref="resourceForm"
            @submited="$refs.resourceList.updateItem($event)"
            :IdTipoServicio="IdTipoServicio"
            :IdServicioIngreso="IdServicioIngreso"
        />
    </div>
</template>

<script>
import ResourceForm from './../components/Triaje/TriajeForm.vue'
import ResourceList from './../components/Triaje/TriajeList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            IdTipoServicio: 2,
            IdServicioIngreso: 299,
        }
    },

    async mounted() {

        // this.$store.dispatch('emergencia/repo/buscarPacientePorDocumento', {NroDocumento: '72918104'})
        // this.$store.dispatch('emergencia/repo/getMedicosPorServicio', {IdServicio: '37'})
        // this.$store.dispatch('emergencia/repo/getMedicosPorEspecialidad', {IdEspecialidad: '1'})

        // this.$store.dispatch('repo/ubigeo/departamentos')
        this.$store.dispatch('repo/ubigeo/provincias', {IdDepartamento: 1})

    },

    methods: {
        getData(IdAtencion) {
            this.$refs.resourceList.getData(IdAtencion)
        }
    }
}
</script>
