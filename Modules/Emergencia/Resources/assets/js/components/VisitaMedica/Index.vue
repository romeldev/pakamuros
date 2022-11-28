<template>
    <div>
        <!-- <pre>{{_devInfo}}</pre> -->
        <ResourceList ref="ResourceList" @click:crud="$refs.ResourceForm.openForm($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"
            :IdMedicoActual="IdMedicoActual"
            :IdServicioActual="IdServicioActual"
            :IdEstanciaActual="IdEstanciaActual"
            :estancia="estancia"
        />
        <ResourceForm ref="ResourceForm" @submited="$refs.ResourceList.updateItem($event)"
            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"

            :IdEstanciaActual="IdEstanciaActual"
        />
    </div>
</template>

<script>
import ResourceForm from './VisitaMedicaForm.vue'
import ResourceList from './VisitaMedicaList.vue'

export default {
    components: {
        ResourceForm,
        ResourceList,
    },

    props: {
        IdCuenta: { type: Number },
        IdAtencion: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdMedicoActual: { type: Number },
        IdServicioActual: { type: Number },
        IdEstanciaActual: { type: Number },
    },

    computed: {
        _devInfo() {
            return {
                IdCuenta: this.IdCuenta,
                IdAtencion: this.IdAtencion,
                IdTipoFinanciamiento: this.IdTipoFinanciamiento,
                IdMedicoActual: this.IdMedicoActual,
                IdServicioActual: this.IdServicioActual,
                IdEstanciaActual: this.IdEstanciaActual
            }
        },
    },

    data() {
        return {
            estancia: new Form({
                IdEstancia: null,
                IdMedicoRecibe: null,
                IdServicio: null,
                LlegoAlServicio: false,
            }),
        }
    },

    methods: {
        getData(estancia) {
            this.estancia.fill(estancia)
            this.$refs.ResourceList.getData()
        }
    }
}
</script>
