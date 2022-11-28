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
                        <InfoAtencion
                            :Paciente="atencion.Paciente"
                            :IdCuenta="form.IdCuenta"
                            :Cama="form.Cama"
                            :Servicio="form.Servicio"
                        />
                    </v-col>
                    <v-col cols="12">
                        <PacienteAntecedentes ref="PacienteAntecedentes" />
                        <v-btn @click="$refs.PacienteAntecedentes.openForm(atencion.IdPaciente)" small color="info">
                            Antecedentes del Paciente
                        </v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-row>
                            <v-col cols="12" sm="4">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha de visita"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12" sm="8">
                                <v-autocomplete dense outlined
                                    :items="medicos"
                                    :label="`Profesional de la salud (E:${form.IdEmpleado})`"
                                    v-model="form.IdEmpleado"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEmpleado')"
                                    :error-messages="form.errors.get('IdEmpleado')"
                                    :loading="loadingMedicos"
                                ></v-autocomplete>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="8">
                        <v-row>
                            <v-col cols="12" class="pb-0">
                                <v-checkbox dense
                                    label="Ingresar valoracion del profesional de salud"
                                    v-model="form.IngresoValorizacion"
                                    hide-details="auto"
                                    @change="changeIngresoValoracion"
                                ></v-checkbox>
                            </v-col>
                            <v-col cols="12">
                                <Dominios :form="form" ref="Dominios" :dominios="meta.dominios" />
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-row>
                            <v-col cols="12" class="pb-0">
                                <label>OBSERVACIONES</label>
                            </v-col>
                            <v-col cols="12">
                                <v-textarea dense outlined rows="5"
                                    label="Ingrese observaciones aqui..."
                                    v-model="form.Observaciones"
                                    hide-details="auto"
                                    :error="form.errors.has('Observaciones')"
                                    :error-messages="form.errors.get('Observaciones')"
                                    background-color="amber lighten-4"
                                    color="orange orange-darken-4"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>

                    <v-col cols="12">
                        <Medicamentos ref="Medicamentos"/>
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
import InfoAtencion from  './InfoAtencion.vue'
import Medicamentos from './Medicamentos.vue'
import PacienteAntecedentes from './../Paciente/PacienteAntecedentes.vue'


export default {
    components: {
        Dominios,
        Antecedentes,
        InfoAtencion,
        PacienteAntecedentes,
        Medicamentos,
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
                IdVisita: null,
                IdCuenta: null,
                Fecha: null,
                IdServicio: null,
                Observaciones: null,
                IdCama: null,
                IdEmpleado: null,
                IngresoValorizacion: true,

                Variables: {
                },

                antecedentes: {
                    quirurgicos: null,
                    alergias: null,
                    patologicos: null,
                    familiares: null,
                    obstetricos: null,
                    otros: null,
                },

                Cama: null,
                Servicio: null,
            }),

            atencion: {},

            dominios: [],

            meta: {
                dominios: [],
            },

            medicos: [],
            loadingMedicos: false,

            metaLoaded: false,

            index: null,
            action: null,
        }
    },

    mounted() {
        // this.openForm({action: 'create'})
    },

    methods: {
        changeIngresoValoracion() {
            this.form.dominios = JSON.parse(JSON.stringify(this.meta.dominios))
        },

        async openForm({action='create', item=null, index=null, atencion}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.atencion = atencion


            this.$nextTick(() => {
                this.$refs.Dominios.tab = 0
            })

            if(!this.metaLoaded) await this.getMeta()

            if(action!='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
                this.form.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DD HH:mm')
                //valores por defecto
            }else {
                this.form.Fecha = this.$moment().format('YYYY-MM-DD HH:mm')
                this.form.IdCuenta = this.atencion.IdCuenta
                this.form.IdServicio = this.atencion.IdServicioActual
                this.form.IdEmpleado = this.atencion.IdEmpleadoActual
                this.form.IdCama = this.atencion.IdCamaActual
                this.form.Variables = this.defaultVariables();
                this.form.Cama = this.atencion.CamaActual;
                this.form.Servicio = this.atencion.ServicioActual;
            }

            this.getMedicosPorServicio()
            this.$refs.Medicamentos.getData(this.form.IdCuenta, this.form.IdVisita);
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
        },

        defaultVariables() {
            let Variables = {}
            for(const dominio of this.meta.dominios){
                for(const cVariable of dominio.catalogo_variables) {
                    if(cVariable.Tipo=='ValorCheck') {
                        Variables[`var-${cVariable.IdVariable}`] = false
                    }else if(cVariable.Tipo=='ValorMultiple') {
                        Variables[`var-${cVariable.IdVariable}`] = []
                    }else if(cVariable.Tipo=='ValorCombo') {
                        const defaultOption = cVariable.valores_combo.length? cVariable.valores_combo[0].IdValorCombo: null
                        Variables[`var-${cVariable.IdVariable}`] = defaultOption
                    }else {
                        Variables[`var-${cVariable.IdVariable}`] = null
                    }
                }
            }
            return Variables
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
                const url = method=='POST'? `/emergencia/atenciones/${this.form.IdCuenta}/visitas-enfermeria`: `/emergencia/atenciones/${this.form.IdCuenta}/visitas-enfermeria/${this.form.IdVisita}`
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
        },

        async getMedicosPorServicio() {
            try {
                this.loadingMedicos = true
                this.medicos = []
                const items = await this.$store.dispatch('repo/main/medicosPorServicio', {
                    IdServicio: this.form.IdServicio
                })
                this.medicos = items.map( x => {
                    return {
                        value: x.IdEmpleado,
                        text: x.Empleado
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMedicos = false
            }
        },
    }
}
</script>

<style>

</style>
