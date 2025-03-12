<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="850"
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
                        <v-col cols="12">
                            <Diagnosticos
                                :form="form.detallesMicro"
                                formKey="Diagnosticos"
                                :readonly="readonly || this.form.IdTipoSolicitud == 3"
                            />
                            <div class="red--text text-caption ml-3"
                                v-if="form.errors.has('detallesMicro.Diagnosticos')"
                                v-html="form.errors.get('detallesMicro.Diagnosticos')"
                            ></div>
                        </v-col>
                        <template v-if="this.form.IdTipoSolicitud != 3">
                            <!-- Descripción Macroscópica -->
                            <v-col cols="12" sm="12">
                                <v-textarea dense outlined rows="1" label="Descripción Macroscópica"
                                    v-model="form.detallesInf.Descripcion" hide-details="auto"
                                    :error="form.errors.has('detallesInf.Descripcion')" auto-grow
                                    :error-messages="form.errors.get('detallesInf.Descripcion')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                            </v-col>
                        </template>
                        <!-- Descripción Microscópica -->
                            <v-col cols="12" sm="12">
                                <v-textarea dense outlined rows="1" label="Descripción Microscópica"
                                    v-model="form.detallesMicro.Descripcion" hide-details="auto"
                                    :error="form.errors.has('detallesMicro.Descripcion')" auto-grow
                                    :error-messages="form.errors.get('detallesMicro.Descripcion')"
                                    :readonly="readonly || this.form.IdTipoSolicitud == 3"
                                    :clearable="clearable && this.form.IdTipoSolicitud != 3"
                                ></v-textarea>
                            </v-col>
                        
                    </template>
                    <template v-if="form.IdTipoSolicitud == 3">
                        <v-col cols="12" sm="6">
                            <v-select
                                dense outlined
                                label="Método de Evaluación"
                                v-model="form.detallesCervico.MetodoEva"
                                :items="itemsMetodoEva"
                                hide-details="auto"
                                :error="form.errors.has('detallesCervico.MetodoEva')"
                                :error-messages="form.errors.get('detallesCervico.MetodoEva')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-select>
                        </v-col>
                        <v-col cols="12" sm="6">
                            <v-select
                                dense outlined
                                label="Origen de Muestra"
                                v-model="form.detallesCervico.OrigenMuestra"
                                :items="itemsOrigenMuestra"
                                hide-details="auto"
                                :error="form.errors.has('detallesCervico.OrigenMuestra')"
                                :error-messages="form.errors.get('detallesCervico.OrigenMuestra')"
                                :loading="loadingMeta"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-select>
                        </v-col>
                        
                        <!-- Calidad de la Muestra -->
                        
                        <v-col cols="12" sm="6">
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
                        <v-col cols="12" sm="6">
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
                                                    @change="limpiarMotivo"
                                                    :error="form.errors.has('detallesCervico.ComponenteEndo')"
                                                    :error-messages="form.errors.get('detallesCervico.ComponenteEndo')"
                                                >
                                                    <v-radio class="custom-checkbox" label="Con Presencia" hide-details dense :value="1"></v-radio>
                                                    <v-radio class="custom-checkbox" label="Sin Presencia" hide-details dense :value="0"></v-radio>
                                                </v-radio-group>
                                            </v-col>
                                            <!-- <v-col cols="12" v-if="form.detallesCervico.CalidadMuestra==0" class="mt-n2">
                                                    <v-textarea dense outlined rows="2" label="Motivo"
                                                        v-model="form.detallesCervico.MotivoSatis" hide-details="auto"
                                                        :error="form.errors.has('detallesCervico.MotivoSatis')" auto-grow
                                                        :error-messages="form.errors.get('detallesCervico.MotivoSatis')"
                                                        :readonly="readonly"
                                                        :clearable="clearable"
                                                    ></v-textarea>
                                            </v-col> -->
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                        <!-- Interpretación -->
                        <v-col cols="12">
                            <v-card>
                                <v-card-subtitle class="d-flex py-2">
                                    <v-icon left :size="20">mdi-account-file</v-icon>
                                    INTERPRETACIÓN - RESULTADO
                                </v-card-subtitle>
                                <v-divider class="ma-0"></v-divider>
                                <v-card-text>
                                    <v-row>
                                            <v-col cols="12" sm="12" md="6">
                                                <v-card>
                                                    <v-card-subtitle class="d-flex py-2">
                                                        <v-icon left :size="20">mdi-alert-circle</v-icon>
                                                        <b>Negativo para lesión Intraepiteleal</b>
                                                    </v-card-subtitle>
                                                    <v-divider class="ma-0"></v-divider>
                                                    <v-card-text>
                                                        <v-row>
                                                                <v-col cols="12">
                                                                    <v-autocomplete
                                                                        dense outlined multiple
                                                                        label="Organismos"
                                                                        v-model="form.detallesCervico.Organismos"
                                                                        :items="meta.organismosMeta"
                                                                        hide-details="auto"
                                                                        item-text="text"
                                                                        item-value="value"
                                                                        :error="form.errors.has('detallesCervico.Organismos')"
                                                                        :error-messages="form.errors.get('detallesCervico.Organismos')"
                                                                        :loading="loadingMeta"
                                                                        :readonly="readonly"
                                                                        :clearable="clearable"
                                                                    ></v-autocomplete>
                                                                </v-col>
                                                        </v-row>
                                                    </v-card-text>
                                                </v-card>
                                            </v-col>
                                            <v-col cols="12" sm="12" md="6">
                                                <v-card>
                                                    <v-card-subtitle class="d-flex py-2">
                                                        <v-icon left :size="20">mdi-alert</v-icon>
                                                        <b>Anormalidades de célular epiteleales</b>
                                                    </v-card-subtitle>
                                                    <v-divider class="ma-0"></v-divider>
                                                    <v-card-text>
                                                        <v-row>
                                                                <v-col cols="12">
                                                                    <v-autocomplete
                                                                        dense outlined multiple
                                                                        label="Cambios Celulares"
                                                                        v-model="form.detallesCervico.CambiosCel"
                                                                        :items="meta.cambiosMeta"
                                                                        hide-details="auto"
                                                                        item-text="text"
                                                                        item-value="value"
                                                                        :error="form.errors.has('detallesCervico.CambiosCel')"
                                                                        :error-messages="form.errors.get('detallesCervico.CambiosCel')"
                                                                        :loading="loadingMeta"
                                                                        :readonly="readonly"
                                                                        :clearable="clearable"
                                                                    ></v-autocomplete>
                                                                </v-col>
                                                        </v-row>
                                                    </v-card-text>
                                                </v-card>
                                            </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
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
            icon: 'mdi-file-sign',
            title: 'RESULTADOS',
            apiResource: '/anatopatologia/resultados',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdInforme: null,
                IdAtencion: null,
                detallesInf: {
                },
                detallesMicro: {
                    Diagnosticos: [],
                },
                detallesCervico: {
                },
                EstadoPro: 1,

            IdTipoSolicitud: null,
            nombreSolicitud: null,
            CodigoMuestra: null,

            }),

            action: null,
            items: [],
            meta: {
                organismosMeta: [],
                cambiosMeta: [],
            },

            paciente: {},
            atencion: {},

            loadingMeta: false,
            loadedMeta: false,
            itemsMetodoEva: [
                { text: 'Citología Convencional', value: 'CitoConve' },
                { text: 'Otro', value: 'Otro' }
            ],
            itemsOrigenMuestra: [
                { text: 'Cérvix', value: 'Cervix' },
                { text: 'Cúpula vaginal', value: 'Cupula' }
            ],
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
            if (item) {
                // Si detallesInf es null, inicialízalo como un objeto vacío
                if (item.detallesInf === null) {
                item.detallesInf = {};
                }
                // Asegúrate de que Diagnosticos sea un array
                if (!Array.isArray(item.detallesInf.Diagnosticos)) {
                item.detallesInf.Diagnosticos = [];
                }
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
                });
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