<template>
    <v-row>
        <v-col cols="12" sm="12" md="7">
            <Procedimientos
                :readonly="!ateImgEditable"
                :IdAtencion="atencion.IdAtencion"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="procedimientos"
                :atencion="atencion"
                :IdClasificacionDx="1"
                :HisProgramas="atencion.HisProgramas"            
            />
        </v-col>
        <v-col cols="12" sm="12" md="5">
            <Recetas ref="Recetas"
                :readonly="!ateImgEditable"
                :atencion="atencion"
                :diagnosticos="diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
                :enablePrescriptor="enablePrescriptor"
            />
        </v-col>
        <v-col cols="12" sm="12" md="7">
            <v-textarea :clearable="ateImgEditable"
                v-model="form.DescripcionProcedimiento"
                filled
                auto-grow
                class="mx-2"
                background-color="grey lighten-5"
                label="Descripción"
                rows="6"
                append-icon="mdi-comment"
                shaped
                hide-details="auto"
                ></v-textarea>
            <div class="text-right mt-2">
                <v-btn color="primary" dark small
                    :loading="saving"
                    @click="saveDatos()"
                    :disabled="!ateImgEditable"
                    >
                    Guardar
                </v-btn>
            </div>
        </v-col>

    </v-row>
</template>

<script>

import { mapState } from 'vuex'
//import Procedimientos from '../../components/Procedimiento/Index.vue'
import Procedimientos from '@moduleCE/components/Procedimiento/Index.vue'
import Recetas from '@moduleCE/components/Receta/Index.vue'

export default {
    components: {
        Procedimientos,
        Recetas
    },

    data(){
        return {
            apiUrl: '/procedimiento/atenciones',
            form: new Form({
                DescripcionProcedimiento: null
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
            procedimientos: (state) => state.procedimiento.atencion.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            servicios: (state) => state.repo.maestras.servicios,
            recetasFarm: (state) => state.procedimiento.atencion.recetasFarm,
            datosAdicionales: (state) => state.procedimiento.atencion.datosAdicionales,
            
        }),

        enablePrescriptor() {
            const servicio = this.servicios.find(x => x.IdServicio == this.atencion.IdServicioIngreso)
            return servicio?.GeneraFuaEnBuzon===true
        },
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
