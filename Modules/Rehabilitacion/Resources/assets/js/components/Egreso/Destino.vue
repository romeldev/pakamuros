<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <v-menu offset-y v-if="Atencion.IdFua">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn icon small v-bind="attrs" v-on="on"
                            :loading="synchronizingFua"
                            title="Sincronizar FUA"
                            :disabled="readonly"
                        >
                            <v-icon color="success">mdi-update</v-icon>
                        </v-btn>
                    </template>
                    <v-list dense class="py-0">
                        <v-list-item @click="onSyncFua(Atencion.IdFua, 'farmacia')">
                            <v-icon small left class="pink--text">mdi-hospital-building</v-icon>
                            <v-list-item-title class="pink--text">Farmacia</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(Atencion.IdFua, 'diagnosticos')">
                            <v-icon small left class="primary--text">mdi-loupe</v-icon>
                            <v-list-item-title class="primary--text">Diagnósticos</v-list-item-title>
                        </v-list-item>
                        <v-list-item @click="onSyncFua(Atencion.IdFua, 'procedimientos')">
                            <v-icon small left class="warning--text">mdi-tools</v-icon>
                            <v-list-item-title class="warning--text">Procedimientos</v-list-item-title>
                        </v-list-item>
                    </v-list>
                </v-menu>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="6">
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
                    <v-col cols="12" sm="6">
                        <v-autocomplete dense outlined
                            :items="_destinos"
                            label="Destino" :clearable="!readonly"
                            v-model="form.IdDestinoAtencion"
                            hide-details="auto"
                            :error="form.errors.has('IdDestinoAtencion')"
                            :error-messages="form.errors.get('IdDestinoAtencion')"
                            @change="changeDestino"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                   
                    <v-col cols="12" sm="6" v-if="form.IdDestinoAtencion === 60 || form.IdDestinoAtencion === 91">  
                        <v-text-field dense outlined
                            type="date" :clearable="!readonly"
                            label="Próxima Cita"
                            v-model="form.ProximaCita"
                            hide-details="auto" :min="minDate"
                            :error="form.errors.has('ProximaCita')"
                            :error-messages="form.errors.get('ProximaCita')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :clea rable="!form.IdReferencia"
                            :items="tiposReferencia"
                            label="Tipo de referencia"
                            v-model="form.IdTipoReferencia"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoReferencia')"
                            :error-messages="form.errors.get('IdTipoReferencia')"
                            readonly
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field dense outlined
                            label="N° Referencia"
                            v-model="form.NroReferencia"
                            hide-details="auto"
                            :error="form.errors.has('NroReferencia')"
                            :error-messages="form.errors.get('NroReferencia')"
                            readonly
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <select-establecimiento dense outlined
                            ref="SelectEstablecimiento"
                            :label="`Estab. Referencia ${form.IdEstablecimiento || ''}`" v-model="form.IdEstablecimiento"
                            hide-details="auto"
                            :error="form.errors.has('IdEstablecimiento')"
                            :error-messages="form.errors.get('IdEstablecimiento')"
                            :IdTipoReferencia="form.IdTipoReferencia"
                            readonly
                        ></select-establecimiento>
                    </v-col> -->
                    <v-col cols="12" :sm="(form.IdDestinoAtencion === 60 || form.IdDestinoAtencion === 91) ? 6 : 12">
                        <v-autocomplete dense outlined
                            :items="_condicionesAlta"
                            label="Condición del paciente"
                            v-model="form.IdCondicionAlta"
                            hide-details="auto" :clearable="!readonly"
                            :error="form.errors.has('IdCondicionAlta')"
                            :error-messages="form.errors.get('IdCondicionAlta')"
                            :readonly="readonly"
                        ></v-autocomplete>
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
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-alert
                        v-if="form.errors.has('Diagnosticos')"
                        type="error" dense text class="ml-3 mb-0"
                    >
                        {{ form.errors.get('Diagnosticos') }}
                    </v-alert>
                <!-- <BtnFormatoCe /> -->
                <!-- <v-btn color="rehabilitacion" v-if="form.TieneEgreso" @click="generateHojaAtencion()">
                    <v-icon left>mdi-printer</v-icon>
                    REPORTE
                </v-btn> -->
                <v-spacer></v-spacer>
                <v-btn
                    @click="onDelete()"
                    :loading="deleting"
                    v-if="form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="error"
                >
                    Anular
                </v-btn>
                <!-- v-if="form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso" -->
    
                <v-btn
                    @click="onSave()"
                    :loading="saving"
                    v-if="!form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="primary"
                ><!-- v-if="!form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso" -->
                    Guardar
                </v-btn>
            </v-card-actions>
    
            <v-card-actions v-if="form.IdDestinoAtencion == 11">
                <v-btn dark color="error" @click="openHospForm()" :loading="saving" >
                    HOSPITALIZAR
                </v-btn>
            </v-card-actions>
    
            <!-- <span v-if="form.errors.has('Diagnosticos')" class="text-caption red--text ml-3 font-weight-bold">{{
                    form.errors.get('Diagnosticos') }}</span> -->
    
            <SolicitudHospForm ref="frmRef"></SolicitudHospForm>
        </v-card>
    </div>
</template>

<script>
import { mapState } from 'vuex'
import SelectEstablecimiento from '@moduleCommon/components/Select/SelectEstablecimiento.vue'


// ReferenciaForm
import SolicitudHospForm from "@moduleCommon/components/SolicitudHosp/SolicitudHospForm.vue";
import BtnFormatoCe from './BtnFormatoCe.vue';


export default {
    components: {
        SelectEstablecimiento,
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
                IdCondicionAlta: null,               
            }),

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],

            autoloadEstabOnlyOnce: true,
            synchronizingFua: false,
            minDate: new Date().toISOString().substr(0, 10),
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
        }
    },


    computed: {
        ...mapState({
            destinosAtencion: (state) => state.repo.maestras.destinosAtencion,
            servicios: (state) => state.repo.maestras.servicios,
            condicionesAlta: (state) => state.repo.maestras.condicionesAlta,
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
    },

    methods: {
        changeDestino() {
            this.form.IdCondicionAlta = null
        },
        generateHojaAtencion() {
            // window.open(`/rehabilitacion/atenciones/${this.atencion.IdAtencion}/hoja-atencion`, '_blank')
            window.open(`/rehabilitacion/reportes/${this.Atencion.IdAtencion}/formato`, '_blank')
        },

        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put(`/rehabilitacion/atenciones/${this.Atencion.IdAtencion}/egreso`)
                this.$store.commit('rehabilitacion/atencion/SET_EGRESO', data.data)
                this.$toast('success', 'Datos del egreso guardados!')
                this.$emit('submited', {action: 'create' })
            } catch (error) {
                if (error.response?.status != 422) {
                    console.error(error.message)
                    this.$toast('error', 'Ocurrió un error al guardar datos del egreso')
                }
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                const { data } = await this.form.delete(`/rehabilitacion/atenciones/${this.Atencion.IdAtencion}/egreso`)
                // JSON.parse(JSON.stringify(this.form.originalData))
                this.$store.commit('rehabilitacion/atencion/SET_EGRESO', data.data)
                this.$toast('info', 'Egreso Revertido!')

                this.$store.commit('rehabilitacion/atencion/SET_INFORME_REH', {})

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
            this.$refs.frmRef.form.IdCuenta = this.Atencion.IdCuenta;
            await this.$nextTick();
            this.$refs.frmRef.searchCuenta();
        },
        async onSyncFua(IdFua, Context) {
            try {
                this.synchronizingFua = true
                const params = { Context }
                const { data } = await this.form.get(`/sis/fuas/${IdFua}/sync`, { params })


                if (Context == 'farmacia') {
                    if (data.success) {
                        this.$toast('success', 'Medicamentos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar medicamentos')
                    }
                }

                if (Context == 'procedimientos') {
                    if (data.success) {
                        this.$toast('success', 'Procedimientos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar procedimientos')
                    }
                }

                if (Context == 'diagnosticos') {
                    if (data.success) {
                        this.$toast('success', 'Diagnósticos sincronizados correctamente')
                    } else {
                        this.$toast('error', 'Error al sincronizar diagnósticos')
                    }
                }

            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
                this.synchronizingFua = false
            }
        },
    }
}
</script>

<style></style>
