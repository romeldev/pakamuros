<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="800"
        persistent
        :loading="loadingMeta"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}&nbsp;
                <v-chip small dark color="warning">{{ form.CodigoMuestra }}</v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="12" md="12" class="mb-n2">
                            <div class="alert alert-info text-center">
                                <h5 class="mb-0">{{form.nombreSolicitud}}</h5>
                            </div>
                    </v-col>
                    <template v-if="[1, 2, 3, 4, 5, 6].includes(this.form.IdTipoSolicitud)">
                        <template v-if="[1, 2, 3, 4, 5, 6].includes(this.form.IdTipoSolicitud)">
                            <v-col cols="12">
                                <v-card outlined>
                                    <v-card-subtitle class="d-flex py-2 mb-n2">
                                        DIAGNÓSTICOS DE LA SOLICITUD
                                    </v-card-subtitle>
                                    <v-card-text class="pa-0">
                                        <v-data-table
                                            dense
                                            :headers="headersSoli"
                                            :items="itemsSoli"
                                            disable-filtering
                                            disable-sort
                                            disable-pagination
                                            hide-default-footer
                                        ></v-data-table>
                                    </v-card-text>
                                </v-card>
                            </v-col>
                        </template>
                        <template v-if="[4, 5].includes(this.form.IdTipoSolicitud)">
                            <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="1" label="Síntoma Principal de Solicitud"
                                    v-model="form.detallesInf.SintPrincipal" hide-details="auto"
                                    :error="form.errors.has('detallesInf.SintPrincipal')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.SintPrincipal')"
                                    readonly
                                ></v-textarea>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="1" label="Relato de Enfermedad de Solicitud"
                                    v-model="form.detallesInf.RelatoEnf" hide-details="auto"
                                    :error="form.errors.has('detallesInf.RelatoEnf')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.RelatoEnf')"
                                    readonly
                                ></v-textarea>
                            </v-col>
                                                      
                        </template>
                        <!-- PARA GUARDAR DATOS SOLO ESTE CAMPO -->
                            <!-- Descripción Macroscópica -->
                            <v-col cols="12" sm="12">
                                <v-textarea dense outlined rows="3" label="Descripción Macroscópica"
                                    v-model="form.detallesInf.Descripcion" hide-details="auto"
                                    :error="form.errors.has('detallesInf.Descripcion')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.Descripcion')"
                                    :readonly="readonly" hint="Usa **texto** para negritas"
                                    :clearable="clearable" persistent-hint
                                ></v-textarea>
                            </v-col>
                            <template v-if="action != 'create'">
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Usuario Describe"
                                        v-model="form.detallesInf.UsuarioDescribe" hide-details="auto"
                                        :error="form.errors.has('detallesInf.UsuarioDescribe')" auto-grow
                                        :error-messages="form.errors.get('detallesInf.UsuarioDescribe')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Fecha de Descripción"
                                        v-model="form.detallesInf.FechaDescripcion" hide-details="auto"
                                        :error="form.errors.has('detallesInf.FechaDescripcion')" auto-grow
                                        :error-messages="form.errors.get('detallesInf.FechaDescripcion')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                            </template>
                    </template>
                    <template v-if="[3].includes(this.form.IdTipoSolicitud)">
                            <v-col cols="12" sm="12">
                                <v-textarea dense outlined rows="1" label="Síntomas Actuales de Solicitud"
                                    v-model="form.detallesInf.SintomaActual" hide-details="auto"
                                    :error="form.errors.has('detallesInf.SintomaActual')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.SintomaActual')"
                                    readonly
                                ></v-textarea>
                            </v-col>
                                                      
                        </template>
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

export default {
    data() {
        return {
            icon: 'mdi-content-cut',
            title: 'MACROSCOPÍA',
            apiResource: '/anatopatologia/informes',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                detallesInf: {
                    DiagnosticosSoli: [],
                },
                EstadoPro: 1,

            IdTipoSolicitud: null,
            nombreSolicitud: null,
            CodigoMuestra: null,

            }),

            action: null,

            meta: {
                tipoSolicitudes: [],
            },
            headersSoli: [
                { text: 'Código', value: 'Codigo', align: 'center', width: '100px' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'Tipo', align: 'center', width: '120px' },
            ],
            paciente: {},
            atencion: {},

            loadingMeta: false,
            // loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
        itemsSoli() {
            return this.form.detallesInf?.DiagnosticosSoli || [];
        },
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            // if(!this.loadedMeta) await this.getMeta()

            if(this.action !== 'create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdInforme}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Informe registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Informe actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Informe eliminado!')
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
