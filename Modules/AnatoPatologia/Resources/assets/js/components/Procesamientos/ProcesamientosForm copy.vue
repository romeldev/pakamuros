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
                    <template v-if="form.IdTipoSolicitud == 3">
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Método de Evaluación"
                                v-model="form.detallesInf.MetodoEva"
                                hide-details="auto"
                                :error="form.errors.has('detallesInf.MetodoEva')"
                                :error-messages="form.errors.get('detallesInf.MetodoEva')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                label="Origen de Muestra"
                                v-model="form.detallesInf.OrigenMuestra"
                                hide-details="auto"
                                :error="form.errors.has('detallesInf.OrigenMuestra')"
                                :error-messages="form.errors.get('detallesInf.OrigenMuestra')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <!-- Calidad de la Muestra -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3" label="Calidad de la Muestra"
                                v-model="form.detallesInf.CalidadMuestra" hide-details="auto"
                                :error="form.errors.has('detallesInf.CalidadMuestra')" auto-grow
                                :error-messages="form.errors.get('detallesInf.CalidadMuestra')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-textarea>
                        </v-col>
                        <!-- Interpretación -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="3" label="Interpretación"
                                v-model="form.detallesInf.Interpretacion" hide-details="auto"
                                :error="form.errors.has('detallesInf.Interpretacion')" auto-grow
                                :error-messages="form.errors.get('detallesInf.Interpretacion')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-textarea>
                        </v-col>
                        <!-- Otros Hallazgos -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1" label="Otros Hallazgos"
                                v-model="form.detallesInf.OtrosHallazgos" hide-details="auto"
                                :error="form.errors.has('detallesInf.OtrosHallazgos')" auto-grow
                                :error-messages="form.errors.get('detallesInf.OtrosHallazgos')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-textarea>
                        </v-col>
                    </template>
                    <template v-if="[1, 2, 4, 5, 6].includes(this.form.IdTipoSolicitud)">
                        <template v-if="[1, 2, 6].includes(this.form.IdTipoSolicitud)">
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
                            <v-col cols="12">
                                <Diagnosticos
                                    :form="form.detallesInf"
                                    formKey="Diagnosticos"
                                    :readonly="readonly"
                                />
                                <div class="red--text text-caption ml-3"
                                    v-if="form.errors.has('detallesInf.Diagnosticos')"
                                    v-html="form.errors.get('detallesInf.Diagnosticos')"
                                ></div>
                            </v-col>  
                        <!-- <v-col cols="2" sm="1">
                            <v-avatar size="36" tile class="elevation-4 rounded">
                                <img src="/img/icon/dx.png">
                            </v-avatar>
                        </v-col> -->
                        <template v-if="this.form.IdTipoSolicitud != 6">
                            <!-- Descripción Macroscópica -->
                            <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="3" label="Descripción Macroscópica"
                                    v-model="form.detallesInf.DescripcionMacro" hide-details="auto"
                                    :error="form.errors.has('detallesInf.DescripcionMacro')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.DescripcionMacro')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                            </v-col>
                            <!-- Descripción Microscópica -->
                            <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="3" label="Descripción Microscópica"
                                    v-model="form.detallesInf.DescripcionMicro" hide-details="auto"
                                    :error="form.errors.has('detallesInf.DescripcionMicro')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.DescripcionMicro')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                            </v-col>
                        </template>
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
import Diagnosticos from '../Solicitudes/Diagnosticos.vue';

export default {
    components: {
        Diagnosticos,
    },
    data() {
        return {
            icon: 'mdi-tools',
            title: 'PROCESAMIENTOS',
            apiResource: '/anatopatologia/informes',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                detallesInf: {
                    Diagnosticos: [],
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
            if (item) {
                // Si detallesInf es null, inicialízalo como un objeto vacío
                if (item.detallesInf === null) {
                item.detallesInf = {};
                }
                // Asegúrate de que Diagnosticos sea un array
                if (!Array.isArray(item.detallesInf.Diagnosticos)) {
                item.detallesInf.Diagnosticos = [];
                }
            }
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
        // async getMeta() {
        //     try {
        //         this.loadingMeta = true
        //         const params = {
        //             service: 'getMetaTipoSolicitudForm',
        //         }
        //         const {data} = await this.form.get('/anatopatologia/common', {params})
        //         this.meta = data
        //         this.loadedMeta = true

        //         console.log(this.meta)
        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', 'Error al obtener los meta datos')
        //     } finally {
        //         this.loadingMeta = false
        //     }
        // },
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                if ([1, 2, 4, 5, 6].includes(this.form.IdTipoSolicitud)) {
                    const tiposValidos = ['Presuntivo', 'Definitivo', 'Repetido'];
                    const diagnosticosInvalidos = this.form.detallesInf.Diagnosticos.some(d => !tiposValidos.includes(d.Tipo));
                    if (diagnosticosInvalidos) {
                        this.$toast('warning', 'El Tipo de diagnóstico debe ser agregado');
                        return;
                    }
                }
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
