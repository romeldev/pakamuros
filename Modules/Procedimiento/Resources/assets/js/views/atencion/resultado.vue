<template>
    <v-row>
        <v-col cols="12" sm="12" md="12" lg="7">
            <DiagnosticosEgreso
                :readonly="!ateProcEditable"
                :IdAtencion="atencion.IdAtencion"
                :IdClasificacionDx="11"
                :items="diagnosticosEgreso"
                :IdFuenteFinanciamiento="atencion.IdFuenteFinanciamiento"
                :HisProgramas="atencion.HisProgramas"
            />
        </v-col>

        <v-col cols="12" sm="12" md="12" lg="5">
            <v-tabs v-model="tab">
                <v-tab>Descripción</v-tab>
                <v-tab>Hallazgos</v-tab>
            </v-tabs>

            <v-tabs-items v-model="tab">
                <v-tab-item>
                    <v-card flat>
                        <v-card-text class="p-0 pt-1">
                            <v-textarea :clearable="ateProcEditable"
                                v-model="form.DescripcionResultado"
                                filled
                                auto-grow
                                class="mx-2"
                                background-color="grey lighten-5"
                                rows="5"
                                hide-details="auto"
                                :readonly="!ateProcEditable"
                            ></v-textarea>
                        </v-card-text>
                    </v-card>
                </v-tab-item>

                <v-tab-item>
                    <v-card flat>
                        <v-card-text class="p-0 pt-1">
                            <v-textarea :clearable="ateProcEditable"
                                v-model="form.Hallazgo"
                                filled
                                auto-grow
                                class="mx-2"
                                background-color="grey lighten-5"
                                rows="5"
                                hide-details="auto"
                                :readonly="!ateProcEditable"
                            ></v-textarea>
                        </v-card-text>
                    </v-card>
                </v-tab-item>
            </v-tabs-items>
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
import DiagnosticosEgreso from '../../components/DiagnosticoEgreso/Index.vue'


export default {
    components: {
        DiagnosticosEgreso,
    },

    data(){
        return {
            apiUrl: '/procedimiento/ordenes',
            form: new Form({
                DescripcionResultado: null,
                Hallazgo: null,
            }),
            saving: false,
            tab: 0             
        }

    },

    mounted(){
        this.form.fill(this.datosOrden)        
    },

    computed: {
        ...mapState({
            orden: (state) => state.procedimiento.orden.orden,
            atencion: (state) => state.procedimiento.orden.atencion,
            diagnosticosEgreso: (state) => state.procedimiento.orden.diagnosticosEgreso,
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

<style scoped>

</style>
