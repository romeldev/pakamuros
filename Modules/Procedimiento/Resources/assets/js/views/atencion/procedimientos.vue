<template>
    <v-row>
        <v-col cols="12" sm="12" md="12" lg="7">
            <Procedimientos
                :readonly="!ateProcEditable"
                :IdAtencion="atencion.IdAtencion"
                :diagnosticos="diagnosticos"
                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                :IdPuntoCarga="atencion.IdPuntoCargaSI"
                :items="procedimientos"
                :atencion="atencion"
                :IdClasificacionDx="1"
                :HisProgramas="showLabs"            
            />
        </v-col>
        <v-col cols="12" sm="12" md="12" lg="5">
            <Recetas ref="Recetas"
                :readonly="!ateProcEditable"
                :atencion="atencion"
                :diagnosticos="_diagnosticos"
                :IdMedico="atencion.IdMedicoIngreso"
                :IdServicio="atencion.IdServicioIngreso"
                :items="recetasFarm"
                :IdFarmacia="8"
                :enablePrescriptor="enablePrescriptor"
                :IdOrden="orden.IdOrden"
            />
        </v-col>
        <v-col cols="12" sm="12" md="7">
            <v-textarea :clearable="ateProcEditable"
                v-model="form.DescripcionProcedimiento"
                filled
                auto-grow
                class="mx-2"
                background-color="grey lighten-5"
                label="Descripción"
                hide-details="auto"
                rows="6"
                :readonly="!ateProcEditable"
                ></v-textarea>
            <div class="text-right mt-2">
                <v-btn color="primary" dark small
                    :loading="saving"
                    @click="saveDatos()"
                    :disabled="!ateProcEditable"
                    >
                    Guardar
                </v-btn>
            </div>
        </v-col>

    </v-row>
</template>

<script>

import { mapState } from 'vuex'
import Procedimientos from '../../components/Procedimiento/Index.vue'
import Recetas from '../../components/Receta/Index.vue'
import orden from '../../store/orden'

export default {
    components: {
        Procedimientos,
        Recetas
    },

    data(){
        return {
            apiUrl: '/procedimiento/ordenes',
            form: new Form({
                DescripcionProcedimiento: null
            }),
            saving: false,
            
        }

    },

    mounted(){
        this.form.fill(this.datosOrden) 
    },

    computed: {
        ...mapState({
            orden: (state) => state.procedimiento.orden.orden,
            atencion: (state) => state.procedimiento.orden.atencion,           
            diagnosticos: (state) => state.procedimiento.orden.diagnosticos,
            diagnosticosEgreso: (state) => state.procedimiento.orden.diagnosticosEgreso,
            procedimientos: (state) => state.procedimiento.orden.procedimientos,
            atencionFechaExacta: (state) => state.system.config.AtencionCeFechaExacta=='1',
            servicios: (state) => state.repo.maestras.servicios,
            recetasFarm: (state) => state.procedimiento.orden.recetasFarm,
            datosOrden: (state) => state.procedimiento.orden.datosOrden,
            
        }),

        enablePrescriptor() {
            const servicio = this.servicios.find(x => x.IdServicio == this.atencion.IdServicioIngreso)
            return servicio?.GeneraFuaEnBuzon===true
        },

        showLabs(){
            return this.orden.EsConsultaExterna && this.atencion.HisProgramas
        },

        _diagnosticos(){
            return this.diagnosticos.concat(this.diagnosticosEgreso)
        }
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
