<template>
    <v-row>
        <v-col cols="12" sm="12">
            <Solicitudes ref="Solicitudes"
                :IdAtencion="atencion.IdAtencion"
                :Atencion="atencion"
                :Paciente="paciente"
                :readMode="!ateImgEditable"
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
            apiUrl: '/procedimiento/atenciones',
            form: new Form({
                DescripcionMotivo: null
            }),
            saving: false,
            
        }

    },

    computed: {
        ...mapState({
            atencion: (state) => state.procedimiento.atencion.atencion,
            //diagnosticos: (state) => state.imagenologia.atencion.diagnosticos,
            paciente: (state) => state.procedimiento.atencion.paciente,
        }),
    },

    methods: {

        async saveDatos(){
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiUrl}/${this.atencion.IdAtencion}/datos-adicionales`)           
                this.$store.commit('imagenologia/atencion/SET_DATOS_ADICIONALES', data.data)
                this.$toast('success', 'Datos registrados!')    
            } catch (error) {
                this.$toast('error', error.message)
            }
            finally{
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
