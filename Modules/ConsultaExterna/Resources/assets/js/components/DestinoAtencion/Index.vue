<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon left>{{ icon }}</v-icon>
                <b class="mt-1">{{ title }}</b>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <!-- Editable {{  !readonly  }} -->
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined type="datetime-local" label="Fecha" v-model="form.FechaHoraEgreso"
                            hide-details="auto" :error="form.errors.has('FechaHoraEgreso')"
                            :error-messages="form.errors.get('FechaHoraEgreso')" :readonly="readonly"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-select dense outlined :items="destinosAtencionPorTipoServicio" label="Destino"
                            v-model="form.IdDestinoAtencion" hide-details="auto"
                            :error="form.errors.has('IdDestinoAtencion')"
                            :error-messages="form.errors.get('IdDestinoAtencion')" @change="changeDestino"
                            :readonly="readonly"></v-select>
                    </v-col>
                    <v-col cols="12" sm="6" v-if="form.IdDestinoAtencion === 60">
                        <v-text-field dense outlined type="date" label="Proxima Cita" v-model="form.ProximaCita"
                            hide-details="auto" :error="form.errors.has('ProximaCita')"
                            :error-messages="form.errors.get('ProximaCita')" :readonly="readonly"></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-select dense outlined :clearable="!form.IdReferencia" :items="tiposReferencia"
                            label="Tipo de referencia" v-model="form.IdTipoReferencia" hide-details="auto"
                            :error="form.errors.has('IdTipoReferencia')"
                            :error-messages="form.errors.get('IdTipoReferencia')" @change="changeTipoReferencia"
                            :disabled="!enableReferencia" :readonly="readonly"></v-select>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined label="N° Referencia" v-model="form.NroReferencia" hide-details="auto"
                            :error="form.errors.has('NroReferencia')" :error-messages="form.errors.get('NroReferencia')"
                            :disabled="!enableReferencia" :readonly="readonly"></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <select-establecimiento dense outlined ref="SelectEstablecimiento"
                            :label="`Estab. Referencia ${form.IdEstablecimiento || ''}`" v-model="form.IdEstablecimiento"
                            hide-details="auto" :error="form.errors.has('IdEstablecimiento')"
                            :error-messages="form.errors.get('IdEstablecimiento')" :IdTipoReferencia="form.IdTipoReferencia"
                            :disabled="!enableReferencia" :readonly="readonly"></select-establecimiento>
                    </v-col>
                    <v-col cols="12">
                        <v-textarea dense outlined rows="2" label="Observaciones" v-model="form.Observaciones"
                            hide-details="auto" :error="form.errors.has('Observaciones')"
                            :error-messages="form.errors.get('Observaciones')" :readonly="readonly"></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
    
                <BtnFormatoCe />
    
                
                <!-- <div>
                    <v-btn small title="Firmar historia">
                        <v-icon left color="red">mdi-draw</v-icon>
                        FIRMAR HISTORIA
                    </v-btn>
                    <v-btn small>
                        <v-icon left color="orange">mdi-file-lock-open</v-icon>
                        VER HISTORIA
                    </v-btn>
                </div> -->
    
                <!-- Genera Referencia -->
                <!-- <div v-if="form.TieneEgreso && esSis && enableReferencia">
                    <v-btn small color="#339DBF" dark
                        @click="openReferenciaForm()"
                        v-if="!form.IdReferencia"
                        title="Generar Referencia"
                    >
                        <v-icon left>mdi-auto-fix</v-icon>
                        1. Referencia
                    </v-btn>
                    <v-btn small color="#339DBF" dark @click="openReferenciaForm('show', { IdReferencia: form.IdReferencia })"
                        v-else title="Ver Referencia">
                        <v-icon left>mdi-eye</v-icon>
                        1. Referencia
                    </v-btn>
                </div> -->
    
                <!-- Genera Fua -->
                <!-- <div v-if="form.TieneEgreso && esSis && enableReferencia" class="ml-3">
                    <v-btn small color="#005B8C" dark
                        @click="openFuaForm({ action: 'create', item: { IdAtencion: Atencion.IdAtencion } })"
                        v-if="!Atencion.IdFua" title="Generar FUA">
                        <v-icon left>mdi-auto-fix</v-icon>
                        2. FUA
                    </v-btn>
                    <v-btn small color="#005B8C" dark @click="openFuaForm({ action: 'edit', item: { IdFua: Atencion.IdFua } })"
                        v-else title="Ver FUA">
                        <v-icon left>mdi-eye</v-icon>
                        2. FUA
                    </v-btn>
                </div> -->
    
                <v-spacer></v-spacer>
                <v-btn
                    @click="onDelete()"
                    :loading="deleting"
                    v-if="form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="error">
                    Anular
                </v-btn>
    
                <v-btn
                    @click="onSave()"
                    :loading="saving"
                    v-if="!form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="primary">
                    Guardar
                </v-btn>
    
                <!-- <v-btn text small @click="onSave()" :loading="saving" :disabled="readonly"
                    :color="form.TieneEgreso ? 'success' : 'primary'">
                    {{ form.TieneEgreso ? 'Actualizar' : 'Guardar' }}
                </v-btn> -->
            </v-card-actions>
    
            <v-card-actions v-if="form.IdDestinoAtencion == 11">
                <!-- <v-spacer /> -->
                <v-btn text outlined color="primary" @click="openHospForm()" :loading="saving" >
                    HOSPITALIZAR
                </v-btn>
            </v-card-actions>
    
            <span v-if="form.errors.has('Diagnosticos')" class="text-caption red--text ml-3 font-weight-bold">{{
                    form.errors.get('Diagnosticos') }}</span>
    
            <FuaForm ref="FuaForm" @submited="handleFuaForm" />
    
    
            <ReferenciaForm ref="ReferenciaForm" @submited="handleReferenciaForm" />
            <SolicitudHospForm ref="frmRef"></SolicitudHospForm>
        </v-card>

        
    </div>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from '@moduleCommon/components/Select/SelectEstablecimiento.vue'

import FuaForm from '@moduleSIS/components/Fua/FuaForm.vue'

// ReferenciaForm
import ReferenciaForm from '@moduleRefcon/components/Referencia/ReferenciaForm'
import SolicitudHospForm from "@moduleCommon/components/SolicitudHosp/SolicitudHospForm.vue";

import BtnFormatoCe from './BtnFormatoCe.vue';

export default {
    components: {
        SelectEstablecimiento,
        FuaForm,
        ReferenciaForm,
        SolicitudHospForm,
        BtnFormatoCe,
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
            }),

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],

            autoloadEstabOnlyOnce: true,
        }
    },

    mounted() {
        console.log('form')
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


                    if (this.form.IdEstablecimiento && this.autoloadEstabOnlyOnce) {
                        this.$nextTick(() => {
                            this.$refs.SelectEstablecimiento.findAndSelect(this.form.IdEstablecimiento, this.form.IdTipoReferencia)
                        })
                        this.autoloadEstabOnlyOnce = false
                    }
                } else {
                    this.form.reset()
                }
            }
        }
    },


    computed: {
        ...mapState({
            destinosAtencion: (state) => state.repo.maestras.destinosAtencion,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        destinosAtencionPorTipoServicio() {
            return this.destinosAtencion.filter((item) => item.IdTipoServicio == 1)
        },

        enableReferencia() {
            const destino = this.destinosAtencionPorTipoServicio.find(x => x.IdDestinoAtencion == this.form.IdDestinoAtencion) || {}
            return destino.Codigo == 'R' || destino.Codigo == 'C'
        },

        esSis() {
            return this.Atencion.IdFuenteFinanciamiento == 3
        }
    },

    methods: {
        openReferenciaForm(action = 'create', item = null) {
            this.$refs.ReferenciaForm.open({ action, item })

            if (action === 'create') {
                this.$refs.ReferenciaForm.formSearch.NumeroCuenta = this.Atencion.IdCuenta
                this.$refs.ReferenciaForm.buscarCuenta()
            }
        },

        handleReferenciaForm({ action, item }) {
            // console.log('handleReferenciaForm', data)
            if (action === 'create') {
                this.form.IdReferencia = item.IdReferencia
                this.form.IdTipoReferencia = 1 // minsa
                this.form.IdEstablecimiento = item.IdEstabDestino
                this.form.NroReferencia = item.Numero

                this.$refs.SelectEstablecimiento.findAndSelect(this.form.IdEstablecimiento, this.form.IdTipoReferencia)
            }
        },

        openFuaForm({ action, item }) {
            this.$refs.FuaForm.open({ action, item })
        },

        handleFuaForm({ action, item }) {
            this.$store.commit('externa/atencion/SET_ID_FUA', item.IdFua)
        },

        changeTipoReferencia() {
            this.form.IdEstablecimiento = null
            this.form.NroReferencia = null
        },

        changeDestino() {
            if (this.enableReferencia == false) {
                this.form.IdTipoReferencia = null
                this.form.IdEstablecimiento = null
                this.form.NroReferencia = null
            }
        },

        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put(`/externa/atenciones/${this.Atencion.IdAtencion}/egreso`)
                this.$store.commit('externa/atencion/SET_EGRESO', data.data)
                this.$toast('success', 'Datos del egreso guardados!')


                //servicio genera fua en el buzon
                this.sugerirGenerarFua()

            } catch (error) {
                if (error.response?.status != 422) {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al guardar datos del egreso')
                }
            } finally {
                this.saving = false
            }
        },

        sugerirGenerarFua() {
            const servicioActual = this.servicios.find(x => x.IdServicio == this.Atencion.IdServicioIngreso)
            const esSis = this.Atencion.IdFuenteFinanciamiento == 3
            const generaFuaEnBuzon = servicioActual?.GeneraFuaEnBuzon==true

            if(esSis && !generaFuaEnBuzon) {
                if(this.Atencion.IdFua==null) {
                    this.$refs.FuaForm.open({action: 'create', item: {IdAtenciones: [this.Atencion.IdAtencion]}})
                }else {
                    this.$refs.FuaForm.open({action: 'edit', item: {IdFua: this.Atencion.IdFua}})
                }
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                const { data } = await this.form.delete(`/externa/atenciones/${this.Atencion.IdAtencion}/egreso`)
                // JSON.parse(JSON.stringify(this.form.originalData))
                this.$store.commit('externa/atencion/SET_EGRESO', data.data)
                this.$toast('info', 'Egreso Revertido!')

                // quitar el Id de reporte de consulta Externa
                this.$store.commit('externa/atencion/SET_ATENCION_PROP', {
                    prop: 'IdReporteHistoriaCe',
                    value: null
                })

            } catch (error) {
                if (error.response?.status != 422) {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al revertir el egreso')
                }
            } finally {
                this.deleting = false
            }
        },
        async openHospForm(){
            await this.$refs.frmRef.openForm({action: 'create'})
            this.$refs.frmRef.form.IdCuenta = this.Atencion.IdCuenta;
            await this.$nextTick();
            this.$refs.frmRef.searchCuenta();
        }
    }
}
</script>

<style></style>
