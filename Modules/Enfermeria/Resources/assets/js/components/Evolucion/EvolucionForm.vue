<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdEmpleado -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="Responsable"
                            v-model="form.IdEmpleado"
                            hide-details="auto"
                            :error="form.errors.has('IdEmpleado')"
                            :error-messages="form.errors.get('IdEmpleado')"
                            readonly
                        ></v-text-field>
                    </v-col>

                    <!-- Subjetivo -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="3"
                            label="Subjetivo"
                            v-model="form.Subjetivo"
                            hide-details="auto"
                            :error="form.errors.has('Subjetivo')"
                            :error-messages="form.errors.get('Subjetivo')"
                        ></v-textarea>
                    </v-col>

                    <!-- Objetivo -->
                    <v-col cols="12" sm="6">
                        <v-textarea dense outlined rows="3"
                            label="Objetivo"
                            v-model="form.Objetivo"
                            hide-details="auto"
                            :error="form.errors.has('Objetivo')"
                            :error-messages="form.errors.get('Objetivo')"
                        ></v-textarea>
                    </v-col>
                    
                    <!-- Diagnosticos, Resultados, Intervenciones -->
                    <v-col cols="12">
                        <v-card>
                            <v-tabs v-model="tab"
                                fixed-tabs
                                background-color="info"
                                dark
                            >
                                <v-tab>
                                    Diagnosticos
                                </v-tab>
                                <v-tab>
                                    Resultados
                                </v-tab>
                                <v-tab>
                                    Intervenciones
                                </v-tab>
                            </v-tabs>
                        </v-card>

                        <v-tabs-items v-model="tab">
                            <v-tab-item>
                                <EvolucionDiagnosticos
                                    :meta="meta"
                                    :items.sync="form.Diagnosticos"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <EvolucionResultados
                                    :meta="meta"
                                    :items.sync="form.Resultados"
                                />
                            </v-tab-item>
                            <v-tab-item>
                                <EvolucionIntervenciones
                                    :meta="meta"
                                    :items.sync="form.Intervenciones"
                                />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>

                    <!-- Evaluacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="3"
                            label="Evaluacion"
                            v-model="form.Evaluacion"
                            hide-details="auto"
                            :error="form.errors.has('Evaluacion')"
                            :error-messages="form.errors.get('Evaluacion')"
                        ></v-textarea>
                    </v-col>
  
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Guardar</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import EvolucionDiagnosticos from './EvolucionDiagnosticos.vue'
import EvolucionResultados from './EvolucionResultados.vue'
import EvolucionIntervenciones from './EvolucionIntervenciones.vue'

export default {
    components: {
        EvolucionDiagnosticos,
        EvolucionResultados,
        EvolucionIntervenciones,
    },

    data() {
        return {
            icon: 'mdi-chart-line-variant',
            title: 'EVOLUCION',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/evoluciones',

            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdEmpleado: null,
                SecuenciaEstancia: null,
                Fecha: null,
                Subjetivo: null,
                Objetivo: null,
                Evaluacion: null,

                Diagnosticos: [],
                Resultados: [],
                Intervenciones: [],
            }),

            index: null,
            action: null,

            meta: {
                NandaDominios: [],
                NandaClases: [],
                NandaDiagnosticos: [],

                NocDominios: [],
                NocClases: [],
                NocResultados: [],

                NicCampos: [],
                NicClases: [],
                NicIntervenciones: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            tab: null,
        }
    },

    mounted() {

        this.getMeta();

        // this.open({
        //     action: 'create',
        //     item: {
        //         IdAtencion: 460407,
        //         IdEmpleado: 4792,
        //         SecuenciaEstancia: 2,
        //     },
        //     index: 0,
        // })
    },

    methods: {
        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdEmpleado = item.IdEmpleado
                this.form.SecuenciaEstancia = item.SecuenciaEstancia

                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaEvolucionForm',
                }
                const {data} = await axios.get(`/enfermeria/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSignoVital}`
                const { data } = await this.form.submit(method, url)
                return
                if( this.action== 'create'){
                    this.$toast('success', 'Evolucion Registrados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Evolucion Actualizados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Evolucion Eliminados!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
