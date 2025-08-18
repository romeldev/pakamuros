<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <!--v-btn color="info" rounded small
                    @click="openFua()"
                    v-if="fua.IdFua"
                >
                    <v-icon size="16">mdi-grid</v-icon>&nbsp;FUA
                </v-btn-->

                <v-menu offset-y v-if="fua.IdFua">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn icon small v-bind="attrs" v-on="on"
                            :loading="synchronizingFua"
                            title="Sincronizar FUA"
                            :disabled="!ateProcEditable"
                        >
                            <v-icon size="20">mdi-update</v-icon>
                        </v-btn>
                    </template>
                    <v-list dense class="py-0">
                        <v-list-item @click="onSyncFua(fua.IdFua, 'farmacia')">
                            <v-icon small left class="pink--text">mdi-hospital-building</v-icon>
                            <v-list-item-title class="pink--text">Farmacia</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(fua.IdFua, 'diagnosticos')">
                            <v-icon small left class="primary--text">mdi-loupe</v-icon>
                            <v-list-item-title class="primary--text">Diagnósticos</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(fua.IdFua, 'procedimientos')">
                            <v-icon small left class="warning--text">mdi-tools</v-icon>
                            <v-list-item-title class="warning--text">Procedimientos</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="12" md="6" v-if="_esConsultaExterna">

                            <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha" :clearable="!readonly"
                                    v-model="form.FechaHoraEgreso"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaHoraEgreso')"
                                    :error-messages="form.errors.get('FechaHoraEgreso')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="_destinos"
                                    label="Destino" :clearable="!readonly"
                                    v-model="form.IdDestinoAtencion"
                                    hide-details="auto"
                                    :error="form.errors.has('IdDestinoAtencion')"
                                    :error-messages="form.errors.get('IdDestinoAtencion')"
                                    @change="changeDestino"
                                    :readonly="readonly"
                                ></v-select>
                            </v-col>
                   
                            <v-col cols="12" v-if="form.IdDestinoAtencion === 60 || form.IdDestinoAtencion === 91">  
                                <v-text-field dense outlined
                                    type="date" :clearable="!readonly"
                                    label="Próxima Cita"
                                    v-model="form.ProximaCita"
                                    hide-details="auto"
                                    :error="form.errors.has('ProximaCita')"
                                    :error-messages="form.errors.get('ProximaCita')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="_condicionesAlta"
                                    label="Condición del paciente"
                                    v-model="form.IdCondicionAlta"
                                    hide-details="auto" :clearable="!readonly"
                                    :error="form.errors.has('IdCondicionAlta')"
                                    :error-messages="form.errors.get('IdCondicionAlta')"
                                    :readonly="readonly"
                                ></v-select>
                            </v-col>
                            <v-col cols="12">
                                <v-textarea
                                    dense outlined :clearable="!readonly"
                                    rows="2" auto-grow
                                    label="Observaciones"
                                    v-model="form.Observaciones"
                                    hide-details="auto"
                                    :error="form.errors.has('Observaciones')"
                                    :error-messages="form.errors.get('Observaciones')"
                                    :readonly="readonly"
                                ></v-textarea>
                            </v-col>

                    </v-col>
                    <v-col cols="12" sm="12" :md=" _esConsultaExterna ? 6 : 12">
                        <v-col cols="12" class="pl-0">
                            <v-textarea
                                dense outlined :clearable="!readonly"
                                rows="2" auto-grow
                                label="Recomendaciones"
                                v-model="form.Recomendaciones"
                                hide-details="auto"
                                :error="form.errors.has('Recomendaciones')"
                                :error-messages="form.errors.get('Recomendaciones')"
                                :readonly="readonly"
                            ></v-textarea>
                        </v-col>
                        <v-container fluid class="pt-0">
                        <label><strong>COMPLICACIONES</strong></label>
                        <hr style="margin: 0px; margin-bottom: 12px;">
                        <v-row>
                            <v-col cols="12" md="3" sm="3">
                                <v-radio-group class="custom-radio"
                                    v-model="form.Complicacion"
                                    :readonly="readonly"
                                    row
                                    :error="form.errors.has('Complicacion')"
                                    :error-messages="form.errors.get('Complicacion')"
                                    >
                                    <v-radio
                                        label="Sí"
                                        :value="true"
                                    ></v-radio>
                                    <v-radio
                                        label="No"
                                        :value="false"
                                    ></v-radio>
                                </v-radio-group>
                            </v-col>
                            <v-col cols="12" md="9" sm="9" v-if="form.Complicacion">
                                <v-textarea
                                    dense :clearable="!readonly"
                                    rows="2" auto-grow
                                    label="Especificar"
                                    v-model="form.ComplicacionText"
                                    hide-details="auto"
                                    :error="form.errors.has('ComplicacionText')"
                                    :error-messages="form.errors.get('ComplicacionText')"
                                    :readonly="readonly"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-container>

                    <!--v-container fluid class="pt-0">
                        <label><strong>CONDICIÓN</strong></label>
                        <hr style="margin: 0px; margin-bottom: 15px;">
                        <v-row>
                            <v-col cols="12" md="8" sm="8" class="pt-0">
                                <v-radio-group
                                    class="custom-radio"
                                    v-model="form.Condicion"
                                    :readonly="readonly"
                                    row
                                    :error="form.errors.has('Condicion')"
                                    :error-messages="form.errors.get('Condicion')"
                                >
                                    <v-radio label="Estable" value="E"></v-radio>
                                    <v-radio label="Requiere Observación" value="RO"></v-radio>
                                    <v-radio label="Derivado" value="D"></v-radio>
                                    <v-radio label="Otro" value="OT"></v-radio>
                                </v-radio-group>
                            </v-col>

                            <v-col cols="12" md="4" sm="4" v-if="form.Condicion == 'OT'">
                                <v-text-field
                                    dense
                                    :clearable="!readonly"
                                    rows="2"
                                    auto-grow
                                    label="Especificar"
                                    v-model="form.OtraCondicion"
                                    hide-details="auto"
                                    :error="form.errors.has('OtraCondicion')"
                                    :error-messages="form.errors.get('OtraCondicion')"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-container-->
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>

                <!--BtnFormato /--->

                <v-spacer></v-spacer>
                <v-btn
                    @click="onDelete()"
                    :loading="deleting"
                    v-if="tieneEgreso && $user().IdMedico === orden.IdMedicoAtiende"
                    color="error"
                >
                    Anular
                </v-btn>
    
                <v-btn
                    @click="onSave()"
                    :loading="saving"
                    v-if="!tieneEgreso && $user().IdMedico === orden.IdMedicoAtiende"
                    color="primary"
                >
                    Guardar
                </v-btn>
            </v-card-actions>
    
            <v-card-actions v-if="form.IdDestinoAtencion == 11">
                <v-btn dark color="error"  @click="openHospForm()" :loading="saving">
                    HOSPITALIZAR
                </v-btn>
            </v-card-actions>
    
            <span v-if="form.errors.has('Diagnosticos')" class="text-caption red--text ml-3 font-weight-bold">{{
                    form.errors.get('Diagnosticos') }}</span>
    
            <SolicitudHospForm ref="frmRef"></SolicitudHospForm>
        </v-card>
    </div>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from '@moduleCommon/components/Select/SelectEstablecimiento.vue'


// ReferenciaForm
import SolicitudHospForm from "@moduleCommon/components/SolicitudHosp/SolicitudHospForm.vue";
import BtnFormato from '../../components/Egreso/BtnFormato.vue'


export default {
    components: {
        SelectEstablecimiento,
        SolicitudHospForm,
        BtnFormato
    },

    props: {
        readonly: { type: Boolean },
        Atencion: { type: Object },
        Egreso: { type: Object },
    },

    data() {
        return {
            icon: 'mdi-door-open',
            title: 'EGRESO',
            saving: false,
            deleting: false,
            synchronizingFua: false,

            form: new Form({
                TieneEgreso: false,
                FechaHoraEgreso: null,
                IdDestinoAtencion: null,
                IdTipoReferencia: null,
                IdEstablecimiento: null,
                NroReferencia: null,
                Observaciones: null,
                ProximaCita: null,
                IdReferencia: null,
                IdCondicionAlta: null,
                Recomendaciones: null,
                Complicacion: false,
                ComplicacionText: null,
                Condicion: null,
                OtraCondicion: null,
            }),

            autoloadEstabOnlyOnce: true,
        }
    },

    watch: {
        Egreso: {
            immediate: true,
            deep: true,
            handler(value) {
                if (value) {
                    const data = JSON.parse(JSON.stringify(value))
                    if (data.FechaHoraEgreso) {
                        data.FechaHoraEgreso = this.$moment(data.FechaHoraEgreso).format('YYYY-MM-DDTHH:mm')
                    } else {
                        data.FechaHoraEgreso = this.$moment().format('YYYY-MM-DDTHH:mm')
                    }
                    if (data.ProximaCita) {
                        data.ProximaCita = this.$moment(data.ProximaCita).format('YYYY-MM-DD')
                    }

                    this.form.fill(data)


                    // if (this.form.IdEstablecimiento && this.autoloadEstabOnlyOnce) {
                    //     this.$nextTick(() => {
                    //         this.$refs.SelectEstablecimiento.findAndSelect(this.form.IdEstablecimiento, this.form.IdTipoReferencia)
                    //     })
                    //     this.autoloadEstabOnlyOnce = false
                    // }
                } else {
                    this.form.reset()
                }
            }
        },

        'form.Complicacion'(newVal) {
            if (!newVal) {
            this.form.ComplicacionText = null;
            }
        },

        'form.Condicion'(newVal) {
            if (newVal != 'OT') {
            this.form.OtraCondicion = null;
            }
        }

    },


    computed: {
        ...mapState({
            destinosAtencion: (state) => state.repo.maestras.destinosAtencion,
            servicios: (state) => state.repo.maestras.servicios,
            condicionesAlta: (state) => state.repo.maestras.condicionesAlta,
            atencion: (state) => state.procedimiento.orden.atencion,
            docInformeProcedimiento: (state) => state.procedimiento.orden.docInformeProcedimiento,
            orden: (state) => state.procedimiento.orden.orden,
            fua: (state) => state.procedimiento.orden.fua,
        }),

        _destinos() {
            return this.destinosAtencion.filter((item) => item.IdTipoServicio == 1)
        },

        _destinosAtencion() {
            return this.destinosAtencion.find(x => x.IdDestinoAtencion == this.form.IdDestinoAtencion) || {}
        },

        _condicionesAlta() {
            if(this._destinosAtencion.Codigo === 'C') {
                return this.condicionesAlta.filter(x => x.CodigoContrareferencia)
            }else if (this._destinosAtencion.Codigo === 'R') {
                return this.condicionesAlta.filter(x => x.CodigoReferencia)
            }else {
                return this.condicionesAlta
            }
        },

        tieneEgreso() {
            return this.orden.Egreso.TieneEgreso
        },

        _esConsultaExterna() {
            return this.orden.IdTipoServicio == 1
        },
    },

    methods: {
        changeDestino() {
            this.form.IdCondicionAlta = null
        },

        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put(`/procedimiento/ordenes/${this.orden.IdOrden}/egreso`)
                this.$store.commit('procedimiento/orden/SET_EGRESO', data.data)
                this.$toast('success', 'Datos del egreso guardados!')
                this.$emit('submited', {action: 'create' })
            } catch (error) {
                if (error.response?.status != 422) {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al guardar datos del egreso')
                }else {
                    const errors = error.response.data.errors.Hospitalizacion
                    const lis = errors.reduce((acc, item) => acc + `<li>${item}</li>`, '')
                    this.$toast('info', `Para destino Hospitalización debe:<br><ul>${lis}</ul>`)
                }
                
                
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                const { data } = await this.form.delete(`/procedimiento/ordenes/${this.orden.IdOrden}/egreso`)
                // JSON.parse(JSON.stringify(this.form.originalData))
                this.$store.commit('procedimiento/orden/SET_EGRESO', data.data)
                this.$toast('info', 'Egreso Revertido!')
                this.$store.commit('procedimiento/orden/SET_DOC_INFORME_PROCEDIMIENTO', {})
                this.$emit('submited', {action: 'delete' })
            } catch (error) {
                if (error.response?.status === 422) {
                    const errors = error.response.data.errors

                    var html = '';
                    Object.keys(errors).forEach(key => {
                        var ul = `<ul><b>${key}:</b>`;

                        errors[key].forEach(value => {
                            ul += `<li>${value}</li>`;
                        });

                        html += ul + '</ul>';
                    })

                    this.$toast('error', html)
                }else {
                    this.$toast('error', 'Ocurrió un error al revertir el egreso')
                }
            } finally {
                this.deleting = false
            }
        },

        async openHospForm(){
            await this.$refs.frmRef.openForm({action: 'create'})
            this.$refs.frmRef.form.IdCuenta = this.orden.Atencion.IdCuenta;
            await this.$nextTick();
            this.$refs.frmRef.searchCuenta();
        },

        async onSyncFua(IdFua, Context) {
            try {
                this.synchronizingFua = true;
                const params = { Context };
                
                // Usar await con la petición completa para capturar errores
                const response = await this.form.get(`/sis/fuas/${IdFua}/sync`, { params });
                const data = response.data;

                // Manejo de éxito para cada contexto
                if (Context === 'farmacia') {
                    this.$toast('success', 'Medicamentos sincronizados correctamente');
                } else if (Context === 'procedimientos') {
                    this.$toast('success', 'Procedimientos sincronizados correctamente');
                } else if (Context === 'diagnosticos') {
                    this.$toast('success', 'Diagnósticos sincronizados correctamente');
                }

            } catch (error) {
                console.log(error);
                
                // Manejo de errores de Axios
                if (error.response) {
                    // El servidor respondió con un código de error (4xx/5xx)
                    const errorMessage = error.response.data.error || 
                                        error.response.data.message || 
                                        'Error desconocido al sincronizar';
                    
                    this.$toast('error', errorMessage, {timeout: 5000, clickClose: true});
                } else if (error.request) {
                    // La petición fue hecha pero no hubo respuesta
                    this.$toast('error', 'No se recibió respuesta del servidor', {timeout: 5000, clickClose: true});
                } else {
                    // Error al configurar la petición
                    this.$toast('error', error.message || 'Error en la configuración de la solicitud', {timeout: 5000, clickClose: true});
                }
            } finally {
                this.loading = false;
                this.synchronizingFua = false;
            }
        },

        openFua() {
            window.open(`/sis/fuas/${this.Atencion.IdFua}/pdf`, '_blank')
        },

    }
}
</script>

<style scoped>
    .custom-radio >>> .v-label {
        margin-bottom: 0 !important;
    }

    .btn-disabled-red {
        background-color: #f44336 !important;
        opacity: 0.6;
        pointer-events: none;
        cursor: not-allowed;
    }
</style>
