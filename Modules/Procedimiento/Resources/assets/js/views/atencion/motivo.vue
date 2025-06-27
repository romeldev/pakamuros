<template>
    <v-row>
        <v-col cols="12" sm="8">
            <Diagnosticos
                :readonly="!ateProcEditable"
                :IdAtencion="atencion.IdAtencion"
                :IdClasificacionDx="1"
                :items="diagnosticos"
                :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                :HisProgramas="atencion.HisProgramas"
            />
        </v-col>

        <v-col cols="12" sm="4">
            <v-textarea 
                :clearable="ateProcEditable"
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
                :readonly="!ateProcEditable"
                ></v-textarea>
            <div class="text-right mt-2">
                <v-btn color="primary" dark small
                    :loading="saving"
                    :disabled="!ateProcEditable"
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
            apiUrl: '/procedimiento/ordenes',
            form: new Form({
                DescripcionMotivo: null
            }),
            saving: false,
            
        }

    },

    mounted(){
        console.log('atencion=>>'+JSON.stringify(this.orden))
        
        this.form.fill(this.datosOrden)        
    },

    computed: {
        ...mapState({
            orden: (state) => state.procedimiento.orden.orden,
            atencion: (state) => state.procedimiento.orden.atencion,
            diagnosticos: (state) => state.procedimiento.orden.diagnosticos,
            datosOrden: (state) => state.procedimiento.orden.datosOrden,
        }),
    },

    methods: {

        async saveDatos(){
            try {
                this.saving = true
                const {data} = await this.form.post(`${this.apiUrl}/${this.orden.IdOrden}/datos-orden`)           
                this.$store.commit('procedimiento/orden/SET_DATOS_ORDEN', data.data)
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
