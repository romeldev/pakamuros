<template>
    <v-row>
        <v-col cols="12" sm="12">
            <Solicitudes ref="Solicitudes"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
                :Paciente="paciente"
                :readMode="!ateProcEditable"
                :IdOrdenProcedimiento="orden.IdOrden"
            />
        </v-col>
    </v-row>
    
</template>

<script>

import { mapState } from 'vuex'
import Solicitudes from '@moduleAnatoPato/components/Solicitudes/Index.vue'

export default {
    components: {
        Solicitudes
    },

    data(){
        return {
            apiUrl: '/procedimiento/ordenes',
            form: new Form({
                DescripcionMotivo: null
            }),
            saving: false,
            
        }

    },

    computed: {
        ...mapState({
            orden: (state) => state.procedimiento.orden.orden,
            atencion: (state) => state.procedimiento.orden.atencion,
            //diagnosticos: (state) => state.imagenologia.atencion.diagnosticos,
            paciente: (state) => state.procedimiento.orden.paciente,
        }),
    },

    methods: {

    }
}
</script>

<style>

</style>
