<template>
    <v-card :loading="loadingPaciente">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-title>
        <v-card-text>
            <!-- <v-alert
                outlined
                type="warning"
                text
                append-icom="mdi-magnify"
                class="font-weight-bold"
            >
                ¿Permite registrar esta atención en su historia clínica nacional para facilitar futuras atenciones médicas?
            </v-alert> -->

            <v-row>
                <v-col cols="12" sm="6">
                    <v-text-field
                        outlined
                        dense
                        type="datetime-local"
                        v-model="form.Fecha"
                        label="Fecha"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select
                        outlined
                        dense
                        v-model="form.TipoAutorizante"
                        label="Autorizado por"
                        :items="tiposAutorizantes"
                        hide-details
                        @change="changeTipoAutorizante"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select
                        outlined
                        dense
                        v-model="form.IdTipoDocumento"
                        label="Tipo de documento"
                        :items="_tiposDocumentos"
                        hide-details
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field
                        outlined
                        dense
                        v-model="form.NroDocumento"
                        label="N° documento"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field
                        outlined
                        dense
                        v-model="form.Apellidos"
                        label="Apellidos"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field
                        outlined
                        dense
                        v-model="form.Nombres"
                        label="Nombres"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-textarea
                        outlined
                        dense
                        rows="1"
                        v-model="form.Observaciones"
                        label="Observaciones"
                        hide-details
                    ></v-textarea>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select
                        outlined
                        dense
                        v-model="form.IdMetodoValidacion"
                        label="Medodo de validacion"
                        :items="metodosValidacion"
                        hide-details
                        @change="changeMetodoValidacion"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-select
                        v-if="form.IdMetodoValidacion === 'VERBAL'"
                        outlined
                        dense
                        v-model="form.IdRespuestaVerbal"
                        label="Respuesta"
                        :items="['SI', 'NO']"
                        hide-details
                        @change="changeMetodoValidacion"
                    ></v-select>
                    <v-card v-if="form.IdMetodoValidacion === 'HUELLA'">
                        <v-card-text>
                            huella...
                             
                        </v-card-text>
                    </v-card>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>
<script>
import { mapState } from 'vuex';
export default {
    
    data() {
        return {
            icon: 'mdi-file-document-arrow-right-outline',
            title: 'CONSENTIMIENTO',

            form: new Form({
                TipoAutorizante: null, // paciente, apoderado
                IdTipoDocumento: null,
                NroDocumento: null,
                Apellidos: null,
                Nombres: null,
                Fecha: null,
                Observaciones: null,
                Huella: null,
                IdAtencion: null,
                IdMetodoValidacion: null,
                RespuestaVerbal: null,
                RespuestaHuella: null,
                Paciente: {},
            }),

            tiposAutorizantes: [
                { text: 'Paciente', value: 'PACIENTE' },
                { text: 'Apoderado', value: 'APODERADO' }
            ],

            metodosValidacion: [
                { text: 'Respuesta verbal', value: 'VERBAL' },
                { text: 'Huella digital', value: 'HUELLA' },
            ],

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
        this.open(79155, 961588);
    },


    methods: {

        changeMetodoValidacion() {
            this.form.RespuestaVerbal = null;
            this.form.RespuestaHuella = null;
        },

        changeTipoAutorizante() {
            if(this.form.TipoAutorizante === 'PACIENTE') {
                this.form.IdTipoDocumento = this.form.Paciente.IdTipoDocumento;
                this.form.NroDocumento = this.form.Paciente.NroDocumento;
                this.form.Apellidos = this.form.Paciente.Apellidos;
                this.form.Nombres = this.form.Paciente.Nombres;
            } else {
                this.form.IdTipoDocumento = null;
                this.form.NroDocumento = null;
                this.form.Apellidos = null;
                this.form.Nombres = null;
            }
        },

        async open(IdPaciente, IdAtencion = null) {
            this.dialog = true;

            const paciente = await this.getPaciente(IdPaciente);

            if(!paciente) {
                this.$toast('error', 'No se pudo obtener el paciente');
            }

            this.form.Paciente = paciente;
            this.form.IdAtencion = IdAtencion;
            this.form.IdPaciente = IdPaciente;

            // por defecto es el paciente
            this.form.Fecha = this.$moment().format('YYYY-MM-DD\THH:mm');
            this.form.IdMetodoValidacion = 'VERBAL';
            this.form.TipoAutorizante = 'PACIENTE';
            this.changeTipoAutorizante();
        },

        async getPaciente(id) {
            let data = null;
            try {
                this.loadingPaciente = true;
                const res = await axios.get(`/fhir/consentimiento/paciente/${id}`);
                data = res.data.data
            } catch (error) {
                console.error(error.message)
            } finally {
                this.loadingPaciente = false;
            }
            return data;
        }
    }
}
</script>
<style lang="">
    
</style>