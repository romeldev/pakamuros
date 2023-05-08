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
                    <v-col cols="12">
                        <v-alert text color="info" style="margin-bottom: 0px;">
                            <b>{{ form.TipoTerapia }}:</b> {{ form.Terapia }} ({{ form.CodigoTerapia }})
                        </v-alert>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <b>F.Registro:</b> {{ form.Info.FechaRegistro? $moment(form.Info.FechaRegistro).format('DD/MM/YYYY HH:mm A'): '' }} <br>
                        <b>Paciente:</b> {{ form.Info.Paciente?.ApellidosNombres }} <br>
                        <b>Diagnósticos:</b> <br>
                        <ul>
                            <li v-for="(dx, key) in form.Info.Diagnosticos" :key="key">
                                {{ dx.CodigoDiagnostico }} - {{ dx.Descripcion }}
                            </li>
                        </ul>
                    </v-col>

                    <v-col cols="12" sm="6">
                        <b>Medico:</b> {{ form.Info.Medico?.ApellidosNombres }} <br>
                        <b>Indicaciones:</b> <br>
                        {{ form.Info.Indicaciones }}
                        <br>
                        <b>Progreso:</b> {{ form.Sesiones.length }}/{{ form.Cantidad}}
                    </v-col>
                </v-row>

                <v-row>
                    <!-- Estado -->
                    <v-col cols="6">
                        <v-select dense outlined
                            :items="tiposEstados"
                            label="Estado"
                            v-model="form.Estado"
                            hide-details="auto"
                            :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')"
                        ></v-select>
                    </v-col>

                    <!-- Evolucion -->
                    <v-col cols="6">
                        <v-select dense outlined
                            :items="tiposEvoluciones"
                            label="Evolucion"
                            v-model="form.Evolucion"
                            hide-details="auto"
                            :error="form.errors.has('Evolucion')"
                            :error-messages="form.errors.get('Evolucion')"
                        ></v-select>
                    </v-col>

                    <!-- Observacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2"
                            label="Observacion"
                            v-model="form.Observacion"
                            hide-details="auto"
                            :error="form.errors.has('Observacion')"
                            :error-messages="form.errors.get('Observacion')"
                        ></v-textarea>
                    </v-col>

                    <v-col cols="12" class="d-flex pt-0 mb-3">
                        <v-spacer></v-spacer>
                        <v-btn small text color="success" @click="onSubmit()" :loading="saving">Actualizar datos</v-btn>
                    </v-col>

                </v-row>
                    <Sesiones
                        :IdOrden="form.IdOrden"
                        :items="form.Sesiones"
                        @update:items="handleUpdateSesiones"
                    />
            </v-card-text>
            <v-card-actions>
                <v-btn color="info"
                    @click="onPrint()" icon
                    title="Imprimir hora de terapia"
                    v-if="form.IdOrden"
                >
                    <v-icon>mdi-printer</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Registrar</v-btn>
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
import Sesiones from './../TerapiaSesion/Index.vue'
export default {
    props: {
        readMode: { type: Boolean, default: false },
    },
    components: {
        Sesiones,
    },
    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'ORDEN DE TERAPIA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/externa/terapias-ordenes',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdOrden: null,
                IdPlan: null,
                IdTerapia: null,
                Cantidad: null,
                CodigoTerapia: null,
                Terapia: null,
                TipoTerapia: null,
                Info: {},
                Sesiones: [],

                Estado: null,
                Evolucion: null,
                Observacion: null,
            }),

            index: null,
            action: null,

            tiposEstados: [
                { value: 1, text: 'REGISTRADO' },
                // { value: 2, text: 'INICIADO' },
                { value: 3, text: 'FINALIZADO' },
                // { value: 4, text: 'CANCELADO' },
            ],

            tiposEvoluciones: [
                { value: 1, text: 'FAVORABLE' },
                { value: 2, text: 'ESTACIONARIO' },
                { value: 3, text: 'DESFAVORABLE' },
            ],
        }
    },

    mounted() {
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
        handleUpdateSesiones(data) {
            // console.log('handleUpdateSesiones', data)
            this.$emit('submited', { action: 'edit', item: this.form.data(), index: this.index })
        },

        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action


            this.loading = true
            const { data } = await axios.get(`${this.apiResource}/${item.IdOrden}`)
            this.loading = false
            this.form.fill(data.data)
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `${this.apiResource}/${this.form.IdOrden}`
                const { data } = await this.form.submit(method, url)
                this.$toast('success', 'Informacion actualizada!')
                this.$emit('submited', { action: 'edit', item: data.data, index: this.index })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        onPrint(){
            window.open(`/externa/terapias-ordenes/${this.form.IdOrden}/report`,'_blank');
        }
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
