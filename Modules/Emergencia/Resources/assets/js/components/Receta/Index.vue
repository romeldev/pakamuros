<template>
    <div>
        <ResourceList ref="ResourceList"
            @click:crud="$refs.ResourceForm.openForm($event)"
            :puntosCarga="puntosCarga"
            :diagnosticos="diagnosticos"

            :IdAtencion="IdAtencion"
            :IdCuenta="IdCuenta"
            :IdTipoFinanciamiento="IdTipoFinanciamiento"

            :IdServicio="IdServicio"
            :IdMedico="IdMedico"
            :IdVisitaMedica="IdVisitaMedica"

            @update:recetas="$emit('update:recetas', $event)"
        />
        <ResourceForm ref="ResourceForm"
            @submited="$refs.ResourceList.updateItem($event)"
            :puntosCarga="puntosCarga"
            :diagnosticos="diagnosticos"

            :IdTipoFinanciamiento="IdTipoFinanciamiento"
        />
    </div>
</template>

<script>
import ResourceForm from '../Receta/RecetaForm.vue'
import ResourceList from '../Receta/RecetaList.vue'

import {mapState} from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        IdTipoFinanciamiento: { type: Number },

        IdServicio: { type: Number },
        IdMedico: { type: Number },
        IdVisitaMedica: { type: Number },
    },

    components: {
        ResourceForm,
        ResourceList,
    },

    data() {
        return {
            // IdServicio: null,
            // IdMedico: null,
            // IdVisitaMedica: null,

            puntosCarga: [
                { value: 5, text: 'Farmacia' },
                { value: 21, text: 'Rayos X' },
                { value: 20, text: 'Ecografía General' },
                { value: 23, text: 'Ecografía Obstetricia' },
                { value: 22, text: 'Tomografía' },
                { value: 2, text: 'Patologia Clinica' },
                { value: 3, text: 'Anatomia Patologia' },
                { value: 11, text: 'Banco Sangre' },
            ]
        }
    },

    computed: {
        ...mapState({
            diagnosticos: (state) => state.emergencia.atencion.diagnosticos
        }),
    },

    methods: {
        getData(config) {
            this.IdServicio = config.IdServicio
            this.IdMedico = config.IdMedico
            this.IdVisitaMedica = config.IdVisitaMedica
            // console.log('Receta > Index > getData() > config:', this.config.data())
            this.$nextTick(() => {
                this.$refs.ResourceList.getData()
            })
        },

        openForm(config){
            this.$nextTick(() => {
                this.$refs.ResourceForm.openForm(config)
            })
        }

    }
}
</script>
