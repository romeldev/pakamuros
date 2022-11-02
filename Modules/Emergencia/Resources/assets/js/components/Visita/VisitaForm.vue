<template>
    <v-dialog v-model="dialog"
        scrollable persistent
        width="1200"
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        datos cuenta paciente
                    </v-col>
                    <v-col cols="12">
                        <Antecedentes :form="form" />
                    </v-col>
                    <v-col cols="12">
                        <v-row>
                            <v-col cols="12" sm="4">
                                <v-text-field dense outlined
                                    label="Fecha de visita"
                                    v-model="form.FechaHoraVisita"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaHoraVisita')"
                                    :error-messages="form.errors.get('FechaHoraVisita')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="8">
                                <v-select dense outlined
                                    :items="empleados"
                                    label="Profesional de la salud"
                                    v-model="form.IdEmpleadoEnfermera"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEmpleadoEnfermera')"
                                    :error-messages="form.errors.get('IdEmpleadoEnfermera')"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="8">
                        <v-row>
                            <v-col cols="12" class="pb-0">
                                <v-checkbox dense
                                    label="Ingresar valoracion del profesional de salud"
                                    v-model="form.IngresoValoracion"
                                    hide-details="auto"
                                    @change="changeIngresoValoracion"
                                ></v-checkbox>
                            </v-col>
                            <v-col cols="12">
                                <Dominios :form="form" />
                            </v-col>
                            <v-col cols="12">
                                Administracion medicamentos
                            </v-col>
                            <v-col cols="12">
                                Observaciones
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <Graficos :IdAtencion="IdAtencion" />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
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
import Dominios from  './Dominios.vue'
import Antecedentes from  './Antecedentes.vue'
import Graficos from  './Graficos.vue'

export default {
    props: {
        IdAtencion: { type: Number, default: 5 },
    },

    components: {
        Dominios,
        Antecedentes,
        Graficos,
    },

    data() {
        return {
            icon: 'mdi-doctor',
            title: 'VISITA',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdEmpleadoEnfermera: null,
                FechaHoraVisita: null,
                IngresoValoracion: true,
                dominios: [],
                antecedentes: {
                    quirurgicos: null,
                    alergias: null,
                    patologicos: null,
                    familiares: null,
                    obstetricos: null,
                    otros: null,
                }
            }),

            dominios: [],

            meta: {
                dominios: [],
            },

            empleados: [],

            metaLoaded: false,

            index: null,
            action: null,
        }
    },

    mounted() {
        this.openForm({action: 'create'})
    },

    methods: {
        changeIngresoValoracion() {
            this.form.dominios = JSON.parse(JSON.stringify(this.meta.dominios))
        },

        async openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.metaLoaded) await this.getMeta()

            if(action!='create'){
                this.form.fill(item)
            }else {
                this.form.FechaHoraVisita = this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.dominios = JSON.parse(JSON.stringify(this.meta.dominios))
            }

        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaVisitaForm' }
                const {data} = await this.form.get('/emergencia/common', {params})

                this.meta.dominios =  data.dominios.map( dominio => {
                    dominio.catalogo_variables = dominio.catalogo_variables.map( variable => {
                        let Valor = null
                        if(variable.Tipo=='ValorCombo' && variable.valores_combo.length){
                            Valor = variable.valores_combo[0].IdValorCombo
                        }

                        return {
                            ...variable,
                            Valor,
                        }
                    })
                    return dominio
                })

                this.metaLoaded = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/atencion-diagnosticos`: `/emergencia/atencion-diagnosticos/${this.form.IdAtencionDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>
