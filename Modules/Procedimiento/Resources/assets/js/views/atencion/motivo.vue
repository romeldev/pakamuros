<template>
    <v-row>
        <v-col cols="12" sm="8">
            <Diagnosticos
                :readonly="!ateImgEditable"
                :IdAtencion="atencion.IdAtencion"
                :IdClasificacionDx="1"
                :items="diagnosticos"
                :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                :HisProgramas="atencion.HisProgramas"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <v-textarea 
                :clearable="ateImgEditable"
                v-model="form.DescripcionMotivo"
                filled
                auto-grow
                class="mx-2"
                background-color="grey lighten-5"
                label="Descripción"
                rows="3"
                append-icon="mdi-comment"
                shaped
                hide-details="auto"
                :readonly="!ateImgEditable"
                ></v-textarea>
            <div class="text-right mt-2">
                <v-btn color="primary" dark small
                    :loading="saving"
                    :disabled="!ateImgEditable"
                    @click="saveDatos()"
                    >
                    Guardar
                </v-btn>
            </div>
        </v-col>
    </v-row>
    
</template>

<script>

import { mapState } from 'vuex'
import Diagnosticos from '@moduleCE/components/Diagnostico2/Index.vue'

export default {
    components: {
        Diagnosticos,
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

    mounted(){
        this.form.fill(this.datosAdicionales)        
    },

    computed: {
        ...mapState({
            atencion: (state) => state.procedimiento.atencion.atencion,
            diagnosticos: (state) => state.procedimiento.atencion.diagnosticos,
            datosAdicionales: (state) => state.procedimiento.atencion.datosAdicionales,
        }),
    },

    methods: {

        async saveDatos(){
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiUrl}/${this.atencion.IdAtencion}/datos-adicionales`)           
                this.$store.commit('procedimiento/atencion/SET_DATOS_ADICIONALES', data.data)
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
