<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="800"
        persistent
        :loading="loadingMeta"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined :loading="loadingMeta">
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
                                    v-model="form.detallesMicro.SintPrincipal" hide-details="auto"
                                    :error="form.errors.has('detallesMicro.SintPrincipal')" auto-grow
                                    :error-messages="form.errors.get('detallesMicro.SintPrincipal')"
                                    readonly
                                ></v-textarea>
                            </v-col>
                            <v-col cols="12" sm="6">
                                <v-textarea dense outlined rows="1" label="Relato de Enfermedad de Solicitud"
                                    v-model="form.detallesMicro.RelatoEnf" hide-details="auto"
                                    :error="form.errors.has('detallesMicro.RelatoEnf')" auto-grow
                                    :error-messages="form.errors.get('detallesMicro.RelatoEnf')"
                                    readonly
                                ></v-textarea>
                            </v-col>                              
                        </template>
                        <template v-if="[3].includes(this.form.IdTipoSolicitud)">
                            <v-col cols="12" sm="12">
                                <v-textarea dense outlined rows="1" label="Síntomas Actuales de Solicitud"
                                    v-model="form.detallesMicro.SintomaActual" hide-details="auto"
                                    :error="form.errors.has('detallesMicro.SintomaActual')" auto-grow
                                    :error-messages="form.errors.get('detallesMicro.SintomaActual')"
                                    readonly
                                ></v-textarea>
                            </v-col>                     
                        </template>
                        <template v-if="this.form.IdTipoSolicitud != 3">
                            <v-col cols="12">
                                <Diagnosticos
                                    :form="form.detallesMicro"
                                    formKey="Diagnosticos"
                                    :readonly="readonly"
                                />
                                <div class="red--text text-caption ml-3"
                                    v-if="form.errors.has('detallesMicro.Diagnosticos')"
                                    v-html="form.errors.get('detallesMicro.Diagnosticos')"
                                ></div>
                            </v-col>  
                            <!-- <v-col cols="2" sm="1">
                                <v-avatar size="36" tile class="elevation-4 rounded">
                                    <img src="/img/icon/dx.png">
                                </v-avatar>
                            </v-col> -->
                            
                                <!-- Descripción Microscópica -->
                                <v-col cols="12" sm="12">
                                    <v-textarea dense outlined rows="3" label="Descripción Microscópica"
                                        v-model="form.detallesMicro.Descripcion" hide-details="auto"
                                        :error="form.errors.has('detallesMicro.Descripcion')" auto-grow
                                        :error-messages="form.errors.get('detallesMicro.Descripcion')"
                                        :readonly="readonly" hint="Usa **texto** para negritas"
                                        :clearable="clearable" persistent-hint
                                    ></v-textarea>
                                </v-col>
                                <template v-if="action != 'create'">                                           
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Usuario Describe"
                                        v-model="form.detallesMicro.UsuarioDescribe" hide-details="auto"
                                        :error="form.errors.has('detallesMicro.UsuarioDescribe')" auto-grow
                                        :error-messages="form.errors.get('detallesMicro.UsuarioDescribe')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Fecha de Descripción"
                                        v-model="form.detallesMicro.FechaRegistro" hide-details="auto"
                                        :error="form.errors.has('detallesMicro.FechaRegistro')" auto-grow
                                        :error-messages="form.errors.get('detallesMicro.FechaRegistro')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                                </template>
                            </template>
                            <template v-if="this.form.IdTipoSolicitud == 3">
                                <v-col cols="12" sm="6">
                                    <v-select
                                        dense outlined
                                        label="Método de Evaluación"
                                        v-model="form.detallesCervico.IdAnatoMetodoEvaluacion"
                                        :items="meta.metodosEva"
                                        hide-details="auto"
                                        :error="form.errors.has('detallesCervico.IdAnatoMetodoEvaluacion')"
                                        :error-messages="form.errors.get('detallesCervico.IdAnatoMetodoEvaluacion')"
                                        :loading="loadingMeta"
                                        :readonly="readonly"
                                        :clearable="clearable"
                                    ></v-select>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-select
                                        dense outlined
                                        label="Origen de Muestra"
                                        v-model="form.detallesCervico.IdAnatoOrigenMuestra"
                                        :items="meta.origenmuestra"
                                        hide-details="auto"
                                        :error="form.errors.has('detallesCervico.IdAnatoOrigenMuestra')"
                                        :error-messages="form.errors.get('detallesCervico.IdAnatoOrigenMuestra')"
                                        :loading="loadingMeta"
                                        :readonly="readonly"
                                        :clearable="clearable"
                                    ></v-select>
                                </v-col>
                                
                                <!-- Calidad de la Muestra -->                        
                                <v-col cols="12" sm="12">
                                    <v-card>
                                        <v-card-subtitle class="d-flex py-2">
                                            <v-icon left :size="20">mdi-test-tube</v-icon>
                                            CALIDAD DE LA MUESTRA
                                        </v-card-subtitle>
                                        <v-divider class="ma-0"></v-divider>
                                        <v-card-text>
                                            <v-row>
                                                    <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                                        <v-radio-group class="mt-n2" dense hide-details
                                                            v-model="form.detallesCervico.CalidadMuestra" row :readonly="readonly"
                                                            @change="limpiarMotivo"
                                                            :error="form.errors.has('detallesCervico.CalidadMuestra')"
                                                            :error-messages="form.errors.get('detallesCervico.CalidadMuestra')"
                                                        >
                                                            <v-radio class="custom-checkbox" label="Satisfactoria" hide-details dense :value="1"></v-radio>
                                                            <v-radio class="custom-checkbox" label="Insatisfactoria" hide-details dense :value="0"></v-radio>
                                                        </v-radio-group>
                                                    </v-col>
                                                    <v-col cols="12" v-if="form.detallesCervico.CalidadMuestra==0" class="mt-n2">
                                                            <v-textarea dense outlined rows="2" label="Motivo"
                                                                v-model="form.detallesCervico.MotivoSatis" hide-details="auto"
                                                                :error="form.errors.has('detallesCervico.MotivoSatis')" auto-grow
                                                                :error-messages="form.errors.get('detallesCervico.MotivoSatis')"
                                                                :readonly="readonly"
                                                                :clearable="clearable"
                                                            ></v-textarea>
                                                    </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                                <v-col cols="12" sm="12" v-if="form.detallesCervico.CalidadMuestra==1">
                                    <v-card>
                                        <v-card-subtitle class="d-flex py-2">
                                            <v-avatar size="20" tile class="elevation-0 mr-1 rounded">
                                                <img src="/anato/endo.png">
                                            </v-avatar>
                                            COMPONENTE ENDOCERVICAL
                                        </v-card-subtitle>
                                        <v-divider class="ma-0"></v-divider>
                                        <v-card-text>
                                            <v-row>
                                                    <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center">
                                                        <v-radio-group class="mt-n2" dense hide-details
                                                            v-model="form.detallesCervico.ComponenteEndo" row :readonly="readonly"
                                                            :error="form.errors.has('detallesCervico.ComponenteEndo')"
                                                            :error-messages="form.errors.get('detallesCervico.ComponenteEndo')"
                                                        >
                                                            <v-radio class="custom-checkbox" label="Presente" hide-details dense :value="1"></v-radio>
                                                            <v-radio class="custom-checkbox" label="Ausente" hide-details dense :value="0"></v-radio>
                                                        </v-radio-group>
                                                    </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                                <!-- Interpretación -->
                                <v-col cols="12" v-if="form.detallesCervico.CalidadMuestra == 1">
                                    <v-card>
                                        <v-card-subtitle class="d-flex py-2">
                                            <v-icon left :size="20">mdi-account-file</v-icon>
                                            INTERPRETACIÓN - RESULTADO
                                        </v-card-subtitle>
                                        <v-divider class="ma-0"></v-divider>
                                        <v-card-text>
                                            <v-row>
                                                    <v-col cols="12" sm="10" md="8" class="mb-2">
                                                        <v-checkbox dense
                                                            label="Negativo para lesión Intraepiteleal o malignidad"
                                                            v-model="form.detallesCervico.Negativo"
                                                            hide-details="auto" class="custom-checkbox"
                                                            :error="form.errors.has('detallesCervico.Negativo')"
                                                            :error-messages="form.errors.get('detallesCervico.Negativo')"
                                                            :loading="loadingMeta"
                                                            :readonly="readonly"
                                                            @change="clearAnormalidades"
                                                        ></v-checkbox>
                                                    </v-col>
                                                    <!-- <v-col cols="12" sm="12" md="12">
                                                        <v-card>
                                                            <v-card-subtitle class="d-flex py-2">
                                                                <v-icon left :size="20">mdi-alert</v-icon>
                                                                <b>Anormalidades de células epiteliales</b>
                                                            </v-card-subtitle>
                                                            <v-divider class="ma-0"></v-divider>
                                                            <v-card-text>
                                                                <v-row>
                                                                        
                                                                        
                                                                </v-row>
                                                            </v-card-text>
                                                        </v-card>
                                                    </v-col> -->
                                                    <v-col cols="12" sm="12" v-if="form.detallesCervico.Negativo != 1">
                                                        <v-autocomplete
                                                            dense outlined
                                                            label="Anormalidades"
                                                            v-model="form.detallesCervico.IdAnatoAnormalidades"
                                                            :items="meta.anormalidadesMeta"
                                                            hide-details="auto"
                                                            item-text="text"
                                                            item-value="value"
                                                            :error="form.errors.has('detallesCervico.IdAnatoAnormalidades')"
                                                            :error-messages="form.errors.get('detallesCervico.IdAnatoAnormalidades')"
                                                            :loading="loadingMeta"
                                                            :readonly="readonly"
                                                            :clearable="clearable"
                                                        ></v-autocomplete>
                                                    </v-col>
                                                    <!-- Otros Hallazgos -->
                                                    <v-col cols="12">
                                                        <v-textarea dense outlined rows="1" label="Otros Hallazgos"
                                                            v-model="form.detallesCervico.OtrosHallazgos" hide-details="auto"
                                                            :error="form.errors.has('detallesCervico.OtrosHallazgos')" auto-grow
                                                            :error-messages="form.errors.get('detallesCervico.OtrosHallazgos')"
                                                            :readonly="readonly"
                                                            :clearable="clearable"
                                                        ></v-textarea>
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <!-- <v-card>
                                                             <v-card-subtitle class="d-flex py-2">
                                                                
                                                                <v-icon left :size="20">mdi-alert-circle</v-icon>
                                                                <b>Negativo para lesión Intraepiteleal</b> 
                                                            </v-card-subtitle>                                                             
                                                            <v-divider class="ma-0"></v-divider> 
                                                            <v-card-text> -->
                                                                <v-row>
                                                                        <v-col cols="12" sm="12">
                                                                            <v-autocomplete
                                                                                dense outlined multiple
                                                                                label="Organismos"
                                                                                v-model="form.detallesCervico.IdAnatoOrganismos"
                                                                                :items="meta.organismosMeta"
                                                                                hide-details="auto"
                                                                                item-text="text"
                                                                                item-value="value"
                                                                                :error="form.errors.has('detallesCervico.IdAnatoOrganismos')"
                                                                                :error-messages="form.errors.get('detallesCervico.IdAnatoOrganismos')"
                                                                                :loading="loadingMeta"
                                                                                :readonly="readonly"
                                                                                :clearable="clearable"
                                                                            ></v-autocomplete>
                                                                        </v-col>
                                                                </v-row>
                                                            <!-- </v-card-text>
                                                        </v-card> -->
                                                    </v-col>
                                                    <v-col cols="12" sm="6" md="6">
                                                        <!-- <v-card>
                                                             <v-card-subtitle class="d-flex py-2">
                                                                
                                                                <v-icon left :size="20">mdi-alert-circle</v-icon>
                                                                <b>Negativo para lesión Intraepiteleal</b> 
                                                            </v-card-subtitle>                                                             
                                                            <v-divider class="ma-0"></v-divider>  
                                                            <v-card-text>-->
                                                                <v-row>
                                                                        <v-col cols="12" sm="12">
                                                                            <v-autocomplete
                                                                                dense outlined multiple
                                                                                label="Cambios Celulares"
                                                                                v-model="form.detallesCervico.IdAnatoCambiosCelulares"
                                                                                :items="meta.cambiosMeta"
                                                                                hide-details="auto"
                                                                                item-text="text"
                                                                                item-value="value"
                                                                                :error="form.errors.has('detallesCervico.IdAnatoCambiosCelulares')"
                                                                                :error-messages="form.errors.get('detallesCervico.IdAnatoCambiosCelulares')"
                                                                                :loading="loadingMeta"
                                                                                :readonly="readonly"
                                                                                :clearable="clearable"
                                                                            ></v-autocomplete>
                                                                        </v-col>
                                                                </v-row>
                                                            <!-- </v-card-text>
                                                        </v-card> -->
                                                    </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
                                </v-col>
                                <template v-if="action != 'create'">
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Usuario Registra"
                                        v-model="form.detallesCervico.UsuarioCervico" hide-details="auto"
                                        :error="form.errors.has('detallesCervico.UsuarioCervico')" auto-grow
                                        :error-messages="form.errors.get('detallesCervico.UsuarioCervico')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                                <v-col cols="12" sm="6">
                                    <v-textarea dense outlined rows="1" label="Fecha de Registro"
                                        v-model="form.detallesCervico.FechaCervico" hide-details="auto"
                                        :error="form.errors.has('detallesCervico.FechaCervico')" auto-grow
                                        :error-messages="form.errors.get('detallesCervico.FechaCervico')"
                                        readonly
                                    ></v-textarea>
                                </v-col>
                                </template>
                            </template>
                            <v-col cols="12">
                                <v-card>
                                        <v-card-subtitle class="pt-2 pb-2 d-flex justify-center align-center white--text" dark style="background-color: #144c6f">
                                            ¿ES POSITIVO EN CÁNCER?
                                        </v-card-subtitle>
                                        <v-divider class="ma-0"></v-divider>
                                        <v-card-text>
                                            <v-row dense>
                                                <v-col cols="12" sm="12" md="12" class="mt-0 d-flex justify-center  align-center">
                                                    <v-radio-group
                                                        v-model="form.EsPositivo"
                                                        :error="form.errors.has('EsPositivo')"
                                                        :error-messages="form.errors.get('EsPositivo')"
                                                        :readonly="readonly"
                                                        row dense hide-details="auto"
                                                        class="custom-checkbox mt-0"
                                                    >
                                                        <v-radio label="Sí" :value="true" ></v-radio>
                                                        <v-radio label="No" :value="false" ></v-radio>
                                                    </v-radio-group>
                                                </v-col>
                                            </v-row>
                                        </v-card-text>
                                    </v-card>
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
import Diagnosticos from '../Solicitudes/Diagnosticos.vue';

export default {
    components: {
        Diagnosticos,
    },
    data() {
        return {
            icon: 'mdi-microscope',
            title: 'MICROSCOPÍA',
            apiResource: '/anatopatologia/microscopia',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                EsPositivo: null,
                detallesMicro: {
                    Diagnosticos: [],
                    DiagnosticosSoli: [],
                },
                detallesCervico: {
                },
                EstadoPro: 1,

                UsuarioFinaliza: null,
                FechaFinaliza: null,
            IdTipoSolicitud: null,
            nombreSolicitud: null,
            CodigoMuestra: null,

            }),

            action: null,

            meta: {
                tipoSolicitudes: [],
                metodosEva: [],
                origenmuestra: [],
                organismosMeta: [],
                cambiosMeta: [],
                anormalidadesMeta: [],
            },
            headersSoli: [
                { text: 'Código', value: 'Codigo', align: 'center', width: '100px' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'Tipo', align: 'center', width: '120px' },
            ],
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
        itemsSoli() {
            return this.form.detallesMicro?.DiagnosticosSoli || [];
        },
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (item) {
                // Si detallesMicro es null, inicialízalo como un objeto vacío
                if (item.detallesMicro === null) {
                item.detallesMicro = {};
                }
                // Asegúrate de que Diagnosticos sea un array
                if (!Array.isArray(item.detallesMicro.Diagnosticos)) {
                item.detallesMicro.Diagnosticos = [];
                }
                if (item.detallesCervico === null) {
                item.detallesCervico = {};
                }
            }
            if (!this.loadedMeta) {
                try {
                    await this.getMeta();
                    console.log('meta cargados');
                } catch (error) {
                    this.$toast('error', 'No se pudieron cargar los metadatos.');
                    this.dialog = false; // Cierra el modal si no hay metadatos
                    return;
                }
            }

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
        limpiarMotivo(value) {
            if (value == 1) {
                this.form.detallesCervico.MotivoSatis = null;

                this.$nextTick(() => {
                    this.form.detallesCervico = { ...this.form.detallesCervico };
                    this.form.detallesCervico.Negativo = false;
                });
            }
            
            if (value == 0) {
                this.form.detallesCervico.ComponenteEndo = null;

                this.form.detallesCervico.Negativo = null;
                this.form.detallesCervico.IdAnatoOrganismos = null;
                this.form.detallesCervico.IdAnatoCambiosCelulares = null;
                this.form.detallesCervico.IdAnatoAnormalidades = null;
                this.form.detallesCervico.OtrosHallazgos = null;

                this.$nextTick(() => {
                    this.form.detallesCervico = { ...this.form.detallesCervico };
                });
            }
        },
        clearAnormalidades() {
            // Si 'Negativo' es true, limpiar 'IdAnatoAnormalidades'
            if (this.form.detallesCervico.Negativo == true) {
                this.form.detallesCervico.IdAnatoAnormalidades = null;
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaOrganismosForm',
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
                if ([1, 2, 3, 4, 5, 6].includes(this.form.IdTipoSolicitud)) {
                    const tiposValidos = ['Presuntivo', 'Definitivo', 'Repetido'];
                    const diagnosticosInvalidos = this.form.detallesMicro.Diagnosticos.some(d => !tiposValidos.includes(d.Tipo));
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
<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
