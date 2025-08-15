<template>
    <v-dialog v-model="dialog" width="960" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }} [{{ atencion.EjecuSiguiente }}]
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>                
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdProducto -->
                    <v-col cols="12" sm="12" md="9">
                        <SelectProcedimiento v-model="form.IdProducto" label="Procedimiento"
                            :error="form.errors.has('IdProducto')" :error-messages="form.errors.get('IdProducto')"
                            ref="SelectProcedimiento" :IdTipoFinanciamiento="IdTipoFinanciamiento"
                            :IdPuntoCarga="IdPuntoCarga" :readonly="readonly" :clearable="clearable"/>
                    </v-col>
                    <!-- tipo diagnostico -->
                    <v-col cols="12" v-if="HisProgramas" sm="12" md="3">
                        <v-select dense outlined 
                            :items="SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)" 
                            label="Tipo" v-model="form.IdSubclasificacionDx" hide-details="auto" 
                            :error="form.errors.has('IdSubclasificacionDx')"
                            :error-messages="form.errors.get('IdSubclasificacionDx')"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>
                    <!-- IdDiagnostico -->
                    <v-col cols="12" sm="12" md="6">
                        <v-select dense outlined item-value="IdDiagnostico"
                            :item-text="x => `${x.Codigo} - ${x.Diagnostico}`" :items="diagnosticos" label="Diagnóstico"
                            v-model="form.IdDiagnostico" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')" @change="onDiagnosticoChange"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col>
                    <!-- <v-col cols="12" sm="12">
                        <v-select dense outlined :items="diagnosticosList" label="Diagnóstico" item-text="text"
                            item-value="value"
                            v-model="form.IdDiagnostico" hide-details="auto" :error="form.errors.has('IdDiagnostico')"
                            :error-messages="form.errors.get('IdDiagnostico')" @change="onDiagnosticoChange"
                            :readonly="readonly" :clearable="clearable">
                        </v-select>
                    </v-col> -->

                    <!-- CantidadSolicitada -->
                    <v-col cols="6" :sm="HisProgramas ? 6 : 6" md="3">
                        <v-text-field dense outlined type="number" min="1" :label="`Cant. Solicitada ${!loadingDiagnostico && form.NuevaCantidadSoli ? form.NuevaCantidadSoli : ''}`"
                            v-model="form.CantidadSolicitada" hide-details="auto"
                            :error="form.errors.has('CantidadSolicitada')"
                            :error-messages="form.errors.get('CantidadSolicitada')"
                            :readonly="readonly" :clearable="clearable">
                                <template v-slot:append v-if="form.NuevaCantidadSoli && !loadingDiagnostico">
                                    <span style="color: red">[{{ form.NuevaCantidadSoli }}]</span>
                                </template>
                        </v-text-field>
                    </v-col>

                    <!-- CantidadEjecutada -->
                    <v-col cols="6" :sm="HisProgramas ? 6 : 6" md="3">
                        <v-text-field dense outlined type="number" min="1" :label="`Cant. Ejecutada ${!loadingDiagnostico && form.NuevaCantidadEje ? form.NuevaCantidadEje : ''}`"
                            v-model="form.CantidadEjecutada" hide-details="auto"
                            :error="form.errors.has('CantidadEjecutada')"
                            :error-messages="form.errors.get('CantidadEjecutada')"
                            :readonly="readonly" :clearable="clearable">
                                <template v-slot:append v-if="form.NuevaCantidadEje && !loadingDiagnostico">
                                    <span style="color: red">[{{ form.NuevaCantidadEje }}]</span>
                                </template>
                        </v-text-field>
                    </v-col>
                    <!-- LABS -->
                    <LabForm :meta="meta" :form="form" :readonly="readonly" :lab="atencion.EjecuSiguiente" :clearable="clearable" v-if="HisProgramas"/>

                    <!-- Resultado -->
                    <v-col cols="12">
                        <v-text-field dense outlined type="text" min="1" label="Resultado"
                            v-model="form.Resultado" hide-details="auto" maxlength="50"
                            :error="form.errors.has('Resultado')"
                            :error-messages="form.errors.get('Resultado')"
                            :readonly="readonly" :clearable="clearable"></v-text-field>
                    </v-col>

                    <!-- Observacion -->
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2" auto-grow :items="diagnosticos" label="Observación"
                            v-model="form.Observacion" hide-details="auto" :error="form.errors.has('Observacion')"
                            :error-messages="form.errors.get('Observacion')"
                            :readonly="readonly" :clearable="clearable"></v-textarea>
                    </v-col>
                    <!-- <v-col cols="12" sm="6">
                        <v-text-field
                            v-model="form.NuevaCantidadSoli"
                            label="Cantidad sugerida"
                            outlined
                            dense
                            readonly
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            v-model="form.NuevaCantidadEje"
                            label="Cantidad ejecutada (histórico)"
                            outlined
                            dense
                            readonly
                        ></v-text-field>
                    </v-col> -->
                </v-row>
            </v-card-text>

            <v-card-actions>
                <span><sup>*PUNTO CARGA: {{ IdPuntoCarga }}</sup></span>
                <!-- &nbsp;&nbsp;{{ this.form.NuevaCantidadSoli }}&nbsp;&nbsp;{{ this.form.NuevaCantidadEje }} -->
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" v-if="action == 'create'">Agregar</v-btn>

                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Actualizar</v-btn>

                <v-btn color="error" @click="onSubmit()" :loading="saving" v-if="action == 'delete'">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import SelectProcedimiento from './SelectProcedimiento.vue'
import LabForm from './LabForm.vue'

export default {
    props: {
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        IdAtencion: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
        atencion:{type:Object,default:()=>{}},
    },

    components: {
        SelectProcedimiento,LabForm
    },

    data() {
        return {
            icon: 'mdi-hammer-screwdriver',
            title: 'PROCEDIMIENTO',
            apiResource: '/rehabilitacion/procedimiento-rehabilitacion',
            dialog: false,
            saving: false,
            loading: false,
            // diagnosticosList: [],

            form: new Form({
                IdAtencionProcedimiento: null,
                IdAtencion: null,
                IdProducto: null,
                IdDiagnostico: null,
                CantidadSolicitada: null,
                CantidadEjecutada: null,
                Observacion: null,
                IdEvolucion: null,
                Resultado:null,

                IdSubclasificacionDx: null,
                IdHisLab: null,
                IdHisLab2: null,
                IdHisLab3: null,

                LabNumeric: null,
                Lab2Numeric: null,
                Lab3Numeric: null,

                NuevaCantidadSoli: null,
                NuevaCantidadEje: null,
            }),

            action: null,
            meta: {
                hisLab: [],
            },
            loadingDiagnostico: false,
        procedimientosAnteriores: [],
        }
    },

    created(){
        this.getMeta()
        // this.getDx()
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
        open({ action = 'create', item = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if (action != 'create') {
                this.form.fill(item)


                this.$nextTick(() => {
                    this.$refs.SelectProcedimiento.findAndSelect(item.IdProducto)
                    setTimeout(() => this.cargarProcedimientosHistoricos(), 100);
                })
            } else {
                this.form.IdAtencion = item.IdAtencion
                this.form.CantidadSolicitada = 1
                this.form.CantidadEjecutada = 1
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            // this.$refs.SelectProcedimiento.initFocus()
        },

        selectDx(diagnosticos, event){
            const diagnostico = diagnosticos.find( dx => dx.IdDiagnostico==event)
            this.form.IdSubclasificacionDx = diagnostico.IdSubClasificacionDx;
        },

        async onSubmit() {
            try {
                if (this.action != 'delete') {
                    if (this.form.NuevaCantidadSoli != this.form.CantidadSolicitada && this.form.NuevaCantidadSoli != '') {
                        this.$toast('warning','Las cantidades solicitadas deben coincidir')
                        return
                    }
                    if (this.form.NuevaCantidadEje != this.form.CantidadEjecutada && this.form.NuevaCantidadEje != '') {
                        this.$toast('warning','Las cantidades ejecutadas deben coincidir')
                        return
                    }
                }
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdAtencionProcedimiento}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Procedimiento Registrado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Procedimiento Actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Procedimiento Eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                const params = {service: "getMetaLabList"};
                const { data } = await this.form.get("/externa/common", { params });
                this.meta = data;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                //this.loadingMeta = false;
            }
        },
        // async getDx() {
        //     try {
        //         const params = {service: "getMetaDiagnosticosList", IdAtencion: this.IdAtencion,};
        //         const { data } = await this.form.get("/rehabilitacion/common", { params });
        //             if (data.success && data.data?.diagnosticosList) {
        //                 // Asignar directamente el array a items del select
        //                 this.diagnosticosList = data.data.diagnosticosList;
        //             } else {
        //                 this.$toast('error', 'No se encontraron diagnósticos');
        //                 this.diagnosticosList = [];
        //             }
        //     } catch (error) {
        //         this.$toast("error", error.message);
        //     } finally {
        //         //this.loadingMeta = false;
        //     }
        // },
        onDiagnosticoChange(selectedDiagnosticoId) {
            this.form.IdDiagnostico = selectedDiagnosticoId;
            this.cargarProcedimientosHistoricos();
        },
        async cargarProcedimientosHistoricos() {
            if (!this.form.IdDiagnostico || !this.IdAtencion) return;
            
            try {
                this.loadingDiagnostico = true;
                const params = {
                    service: 'getProcedimientosPorDiagnostico',
                    IdDiagnostico: this.form.IdDiagnostico,
                    IdAtencion: this.IdAtencion // Usamos IdAtencion como referencia temporal
                };
                
                const { data } = await this.form.get("/topico/common", { params });
                
                if (data.success) {
                    this.procedimientosAnteriores = data.data;
                    
                    if (data.data.length > 0) {
                        const masReciente = data.data[0];
                        this.form.NuevaCantidadSoli = masReciente.CantidadSolicitada;
                        this.form.NuevaCantidadEje = masReciente.CantidadEjecutada + 1;
                        
                        console.log('Referencia:', {
                            atencionId: data.meta.id_atencion_referencia,
                            fecha: data.meta.fecha_referencia
                        });
                    } else {
                        this.form.NuevaCantidadSoli = '';
                                this.form.NuevaCantidadEje = '';
                        this.$toast('info', 'No existen procedimientos anteriores pendientes');
                    }
                }
            } catch (error) {
                console.error('Error:', error.response?.data || error);
                this.$toast('error', 'Error al cargar historial');
            } finally {
                this.loadingDiagnostico = false;
            }
        }
    }
}
</script>

<style></style>
