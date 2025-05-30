<template>
    <v-dialog v-model="dialog" scrollable width="500" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn icon @click="close" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <!-- Paciente -->
                    <v-col cols="12">
                        <ConsentimientoPaciente
                            :paciente="paciente"
                            :loading="loadingPaciente"
                        />
                    </v-col>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field
                            outlined
                            dense
                            type="datetime-local"
                            v-model="form.Fecha"
                            label="Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
                    <!-- TipoAutorizante -->
                    <v-col cols="12" sm="6">
                        <v-select
                            outlined
                            dense
                            v-model="form.TipoAutorizante"
                            label="Autorizado por"
                            :items="tiposAutorizantes"
                            hide-details="auto"
                            @change="changeTipoAutorizante"
                            :error="form.errors.has('TipoAutorizante')"
                            :error-messages="form.errors.get('TipoAutorizante')"
                        ></v-select>
                    </v-col>
                    <!-- IdTipoDocumento -->
                    <v-col cols="12" sm="6">
                        <v-select
                            outlined
                            dense
                            v-model="form.IdTipoDocumento"
                            label="Tipo de documento"
                            :items="_tiposDocumentos"
                            hide-details="auto"
                            :error="form.errors.has('IdTipoDocumento')"
                            :error-messages="form.errors.get('IdTipoDocumento')"
                        ></v-select>
                    </v-col>
                    <!-- NroDocumento -->
                    <v-col cols="12" sm="6">
                        <v-text-field
                            outlined
                            dense
                            v-model="form.NroDocumento"
                            label="N° documento"
                            hide-details="auto"
                            :error="form.errors.has('NroDocumento')"
                            :error-messages="form.errors.get('NroDocumento')"
                        ></v-text-field>
                    </v-col>
                    <!-- Apellidos -->
                    <v-col cols="12" sm="6">
                        <v-text-field
                            outlined
                            dense
                            v-model="form.Apellidos"
                            label="Apellidos"
                            hide-details="auto"
                            :error="form.errors.has('Apellidos')"
                            :error-messages="form.errors.get('Apellidos')"
                        ></v-text-field>
                    </v-col>
                    <!-- Nombres -->
                    <v-col cols="12" sm="6">
                        <v-text-field
                            outlined
                            dense
                            v-model="form.Nombres"
                            label="Nombres"
                            hide-details="auto"
                            :error="form.errors.has('Nombres')"
                            :error-messages="form.errors.get('Nombres')"
                        ></v-text-field>
                    </v-col>
                    <!-- Pregunta -->
                    <v-col cols="12">
                        <v-alert
                            dense
                            outlined
                            color="warning"
                            text
                            class="font-weight-bold mb-0"
                        >
                            {{ message }}
                        </v-alert>
                    </v-col>
                    <!-- Respuesta -->
                    <v-col cols="12">
                        <v-spacer></v-spacer>
                        <v-radio-group
                            v-model="form.Respuesta"
                            row
                            class="mt-0"
                            hide-details="auto"
                            :error="form.errors.has('Respuesta')"
                            :error-messages="form.errors.get('Respuesta')"
                        >
                            <v-spacer></v-spacer>
                            <v-radio
                                label="SI"
                                value="SI"
                            ></v-radio>
                            <v-radio
                                label="NO"
                                value="NO"
                            ></v-radio>
                        </v-radio-group>
                    </v-col>
                    <!-- Huella -->
                    <v-col cols="12" v-if="form.Respuesta === 'SI'">
                        <input-fingerprint
                            outlined
                            dense
                            v-model="form.Huella"
                            placeholder="Huella digital"
                            hide-details="auto"
                            :error="form.errors.has('Huella')"
                            :error-messages="form.errors.get('Huella')"
                        ></input-fingerprint>
                    </v-col>
                    <!-- Observaciones -->
                    <v-col cols="12">
                        <v-textarea
                            outlined
                            dense
                            rows="1"
                            v-model="form.Observaciones"
                            label="Observaciones"
                            hide-details="auto"
                            :error="form.errors.has('Observaciones')"
                            :error-messages="form.errors.get('Observaciones')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn class="renhice" dark @click="onSave" :loading="saving">
                    <v-icon left>mdi-content-save</v-icon>
                    Guardar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>
import { mapState } from 'vuex';
import ConsentimientoPaciente from './ConsentimientoPaciente.vue';
export default {
    components: {
        ConsentimientoPaciente,
    },
    props: {
        title: {
            type: String,
            default: 'CONSENTIMIENTO INFORMADO',
        },

        message: {
            type: String,
            default: '¿Permite registrar esta atención en su historia clínica nacional para facilitar futuras atenciones médicas?',
        },

        mandatory: {
            type: Boolean,
            default: true,
        },
    },
    data() {
        return {
            icon: 'mdi-file-document-arrow-right-outline',
            dialog: false,
            loading: false,
            saving: false,
            action: '',

            form: new Form({
                IdConsentimiento: null,
                TipoAutorizante: null, // paciente, apoderado
                IdTipoDocumento: null,
                NroDocumento: null,
                Apellidos: null,
                Nombres: null,
                Fecha: null,
                Observaciones: null,
                Huella: null,
                IdPaciente: null,
                IdAtencion: null,
                Respuesta: null,
                Huella: null,
            }),

            tiposAutorizantes: [
                { text: 'Paciente', value: 'PACIENTE' },
                { text: 'Apoderado', value: 'APODERADO' }
            ],

            paciente: {},
            loadingPaciente: false,
        }
    },

    computed: {
        ...mapState({
            tiposDocumentos: state => state.repo.maestras.tiposDocumentos,
        }),

        _tiposDocumentos() {
            return this.tiposDocumentos.filter(x => [1, 2, 3].includes(x.value));
        }
    },

    mounted() {
        this.open({
            action: 'edit',
            item: {
                IdConsentimiento: 2,
            }
        });
        // this.open({
        //     action: 'create',
        //     item: {
        //         IdPaciente: 79155,
        //         IdAtencion: 961588
        //     }
        // });
    },

    methods: {

        changeMetodoValidacion() {
            this.form.RespuestaVerbal = null;
            this.form.RespuestaHuella = null;
        },

        changeTipoAutorizante() {
            if(this.form.TipoAutorizante === 'PACIENTE') {
                this.form.IdTipoDocumento = this.paciente.IdTipoDocumento;
                this.form.NroDocumento = this.paciente.NroDocumento;
                this.form.Apellidos = this.paciente.Apellidos;
                this.form.Nombres = this.paciente.Nombres;
            } else {
                this.form.IdTipoDocumento = null;
                this.form.NroDocumento = null;
                this.form.Apellidos = null;
                this.form.Nombres = null;
            }
        },

        close() {
            this.dialog = false;
            this.form.clear();
            this.form.reset();
            this.paciente = {};
        },

        async open({action, item}) {
            this.dialog = true;
            this.action = action;

            if(this.action !== 'create') {
                const consentimiento = await this.fetchConsentimiento(item.IdConsentimiento);
                if(!consentimiento) return;


                this.form.IdConsentimiento = consentimiento.IdConsentimiento;
                this.form.TipoAutorizante = consentimiento.TipoAutorizante;
                this.form.IdTipoDocumento = consentimiento.IdTipoDocumento;
                this.form.NroDocumento = consentimiento.NroDocumento;
                this.form.Apellidos = consentimiento.Apellidos;
                this.form.Nombres = consentimiento.Nombres;
                this.form.Fecha = this.$moment(consentimiento.Fecha).format('YYYY-MM-DD\THH:mm');
                this.form.Huella = consentimiento.Huella;
                this.form.IdPaciente = consentimiento.IdPaciente;
                this.form.IdAtencion = consentimiento.IdAtencion;
                this.form.Respuesta = consentimiento.Respuesta;
                this.form.Huella = consentimiento.Huella;
                this.form.Observaciones = consentimiento.Extra['Observaciones'] || null;
            }else {
                this.form.IdAtencion = item.IdAtencion;
                this.form.IdPaciente = item.IdPaciente;
    
                this.form.Fecha = this.$moment().format('YYYY-MM-DD\THH:mm');
                this.form.Respuesta = 'SI';
                this.form.TipoAutorizante = 'PACIENTE';
            }

            const paciente = await this.fetchPaciente(this.form.IdPaciente);
            if(!paciente) return;
            this.paciente = paciente;
            this.changeTipoAutorizante();

        },

        async fetchConsentimiento(id) {
            let data = null;
            try {
                this.loading = true;
                const res = await axios.get(`/fhir/consentimientos/${id}`);
                data = res.data.data
            } catch (error) {
                this.$toast('error', 'No se pudo recuperar la información del consentimiento');
            } finally {
                this.loading = false;
            }
            return data;
        },

        async fetchPaciente(id) {
            let data = null;
            this.loadingPaciente = true;
            try {
                const res = await axios.get(`/fhir/consentimientos/paciente/${id}`);
                data = res.data.data
            } catch (error) {
                this.$toast('error', 'No se pudo obtener la informacion del paciente');
            } finally {
                this.loadingPaciente = false;
            }
            return data;
        },

        async onSave(id) {
            try {
                this.saving = true;
                const res = await this.form.post('/fhir/consentimientos');
                data = res.data.data
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.saving = false;
            }
        }
    }
}
</script>
<style lang="">
    
</style>