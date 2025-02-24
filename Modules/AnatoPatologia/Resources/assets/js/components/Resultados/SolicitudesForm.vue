<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="800"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="12" class="ml-n4" v-if="action=='create'">
                        <BuscarCuenta
                            ref="BuscarCuenta"
                            v-if="action=='create'"
                        />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-card outlined :paciente="paciente" :atencion="atencion">
                            <v-card-subtitle class="py-2">
                                <v-icon left v-if="paciente.IdTipoSexo==1">mdi-face-man</v-icon>
                                <v-icon left v-if="paciente.IdTipoSexo==2">mdi-face-woman</v-icon>
                                Paciente
                            </v-card-subtitle>
                            <v-card-text>
                                {{ paciente.ApellidosNombres || 'Nombre:' }} <br>
                                Edad: {{ atencion.EdadText }} <br>
                                Sexo: {{ paciente.Sexo }} <br>
                                <span v-if="paciente.NroDocumento">
                                    {{ paciente.DocIdentidad }}: {{ paciente.NroDocumento }} <br>
                                </span>
                                Servicio: {{ atencion.ServicioIngreso }} <br>
                                <!-- Si es Interno se muestra el SERVICIO sino, da opción a EXTERNO o PARTICULAR -->
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <!-- IdTipoSolicitud -->
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined
                            :items="meta.tipoSolicitudes"
                            label="Tipo de Solicitud"
                            v-model="form.IdTipoSolicitud"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoSolicitud')"
                            :error-messages="form.errors.get('IdTipoSolicitud')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>

                    <!-- CodigoMuestra -->
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field dense outlined
                            label="Código de Muestra"
                            v-model="form.CodigoMuestra"
                            hide-details="auto"
                            :error="form.errors.has('CodigoMuestra')"
                            :error-messages="form.errors.get('CodigoMuestra')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" v-if="action == 'create'" @click="onSubmit()" :loading="saving">
                    Crear
                </v-btn>
                <v-btn color="success" v-if="action == 'edit'" @click="onSubmit()" :loading="saving">
                    Actualizar
                </v-btn>
                <v-btn color="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import BuscarCuenta from '@moduleCE/components/Triaje/BuscarCuenta.vue'

export default {
    components: {
        BuscarCuenta,
    },
    data() {
        return {
            icon: 'mdi-file-document-arrow-right',
            title: 'SOLICITUDES - ÓRDENES',
            apiResource: '/anatopatologia/solicitudes',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdSolicitud: null,
                IdAtencion: null,
                CodigoMuestra: null,
                IdTipoSolicitud: null,

            }),

            action: null,

            meta: {
                tipoSolicitudes: [],
            },

            paciente: {},
            atencion: {},

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTipoSolicitudForm',
                }
                const {data} = await this.form.get('/anatopatologia/common', {params})
                this.meta = data
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSolicitud}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Solicitud registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Solicitud actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Solicitud eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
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
