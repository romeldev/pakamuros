<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-spacer></v-spacer>
                <v-btn color="info" rounded small
                    @click="openFua()"
                    v-if="Atencion.IdFua"
                >
                    <v-icon size="16">mdi-grid</v-icon>&nbsp;FUA
                </v-btn>

                <v-menu offset-y v-if="Atencion.IdFua">
                    <template v-slot:activator="{ on, attrs }">
                        <v-btn icon small v-bind="attrs" v-on="on"
                            :loading="synchronizingFua"
                            title="Sincronizar FUA"
                            :disabled="!ateCeEditable"
                        >
                            <v-icon size="20">mdi-update</v-icon>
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
                            hide-details="auto"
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
                <!-- <BtnFormatoCe /> -->
                <div class="text-center mt-3" v-if="form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso">
                <v-alert type="warning" dense text>
                    <b>SE REQUIERE FIRMAR LA HISTORIA</b>
                </v-alert>
                </div>
                <v-spacer></v-spacer>
                <v-btn
                    @click="onDelete()"
                    :loading="deleting"
                    v-if="form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="error"
                >
                    Anular
                </v-btn>
    
                <v-btn
                    @click="onSave()"
                    :loading="saving"
                    v-if="!form.TieneEgreso && $user().IdMedico === Atencion.IdMedicoIngreso"
                    color="primary"
                >
                    Guardar
                </v-btn>
            </v-card-actions>
    
            <v-card-actions v-if="form.IdDestinoAtencion == 11">
                <v-btn dark color="error" @click="openHospForm()" :loading="saving" >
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
            }),

            tiposReferencia: [
                { text: 'MINSA', value: 1 },
                { text: 'OTROS', value: 2 },
            ],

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
        }
    },


    computed: {
        ...mapState({
            destinosAtencion: (state) => state.repo.maestras.destinosAtencion,
            servicios: (state) => state.repo.maestras.servicios,
            condicionesAlta: (state) => state.repo.maestras.condicionesAlta,
        }),
        destinosPermitidos() {
            return [10, 11, 13, 54, 60, 84, 91]; // Ejemplo: IDs específicos que quieres incluir
        },
        _destinos() {
            // return this.destinosAtencion.filter((item) => item.IdTipoServicio == 1)
            return this.destinosAtencion.filter((item) => 
                item.IdTipoServicio == 1 && 
                this.destinosPermitidos.includes(item.IdDestinoAtencion)
            );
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
        openFua() {
            window.open(`/sis/fuas/${this.Atencion.IdFua}/pdf`, '_blank')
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
        async onSave() {
            try {
                this.saving = true
                const { data } = await this.form.put(`/externa/atenciones/${this.Atencion.IdAtencion}/egreso`)
                this.$store.commit('externa/atencion/SET_EGRESO', data.data)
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
                const { data } = await this.form.delete(`/externa/atenciones/${this.Atencion.IdAtencion}/egreso`)
                // JSON.parse(JSON.stringify(this.form.originalData))
                this.$store.commit('externa/atencion/SET_EGRESO', data.data)
                this.$toast('info', 'Egreso Revertido!')

                this.$store.commit('externa/atencion/SET_HISTORIA_CE', {})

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
        }
    }
}
</script>

<style></style>
