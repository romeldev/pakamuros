<template>
    <v-row>
        <v-col cols="12" sm="12" md="12" lg="7">
            <Solicitudes ref="Solicitudes"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
                :Paciente="paciente"
                :readMode="!ateProcEditable"
                :IdOrdenProcedimiento="orden.IdOrden"
            />
        </v-col>
        <v-col cols="12" sm="12" md="12" lg="5">
            <ApoyoDx ref="ApoyoDx"
                :readonly="!ateProcEditable"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasServ"
            />
        </v-col>
    </v-row>
    
</template>

<script>

import { mapState } from 'vuex'
import Solicitudes from '@moduleAnatoPato/components/Solicitudes/Index.vue'
import ApoyoDx from '../../components/ApoyoDx/Index.vue'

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
