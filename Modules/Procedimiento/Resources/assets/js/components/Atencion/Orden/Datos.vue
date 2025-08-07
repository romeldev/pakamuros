<template>
    <v-row class="mt-1">
        <v-col cols="12">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                <b>PACIENTE</b>
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row>

                        <v-col cols="12" md="4" sm="6">
                            <v-text-field dense outlined
                                label="Apellido Paterno"
                                v-model="form.ApellidoPaterno"
                                hide-details="auto"
                                :error="form.errors.has('ApellidoPaterno')"
                                :error-messages="form.errors.get('ApellidoPaterno')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="4" sm="6">
                            <v-text-field dense outlined
                                label="Apellido Materno"
                                v-model="form.ApellidoMaterno"
                                hide-details="auto"
                                :error="form.errors.has('ApellidoMaterno')"
                                :error-messages="form.errors.get('ApellidoMaterno')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="4" sm="6">
                            <v-text-field dense outlined
                                label="Nombres"
                                v-model="form.Nombres"
                                hide-details="auto"
                                :error="form.errors.has('Nombres')"
                                :error-messages="form.errors.get('Nombres')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="4" sm="6">
                            <v-text-field dense outlined
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12" md="4" sm="6">
                            <v-text-field dense outlined
                                label="Financiamiento"
                                v-model="form.FuenteFinanciamiento"
                                hide-details="auto"
                                :error="form.errors.has('IdFuenteFinanciamiento')"
                                :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                readonly
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- MEDICO SOLICITA -->
        <v-col cols="12" sm="12" md="6">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-1">
                    <b>SOLICITA</b>
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row dense>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Consultorio Solicita"
                                v-model="form.ServicioSolicita"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioSolicita')"
                                :error-messages="form.errors.get('IdServicioSolicita')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Médico Solicita"
                                v-model="form.MedicoSolicita"
                                hide-details="auto"
                                :error="form.errors.has('IdMedicoSolicita')"
                                :error-messages="form.errors.get('IdMedicoSolicita')"
                                readonly
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>

        <!-- MEDICO ATIENDE -->
        <v-col cols="12" sm="12" md="6">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-1">
                    <b>ATIENDE</b>
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row dense>
                        <v-col cols="12">
                            <v-autocomplete dense outlined
                                label="Consultorio Atiende"
                                v-model="form.IdServicioAtiende"
                                :items="_servicios"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioAtiende')"
                                :error-messages="form.errors.get('IdServicioAtiende')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-autocomplete>
                        </v-col>
                        <v-col cols="12">
                            <v-autocomplete
                                outlined
                                dense clearable
                                :items="medicos"
                                v-model="form.IdMedicoAtiende"
                                label="Profesional que atiende"
                                hide-details="auto"
                                :error="form.errors.has('IdMedicoAtiende')"
                                :error-messages="form.errors.get('IdMedicoAtiende')"
                            ></v-autocomplete>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-col>
    </v-row>
    
</template>

<script>
import { mapState } from 'vuex'

export default {
    components: {
        
    },
    props: {
        meta: { type: Object },
        form: { type: Object },
        searchingReferencia: { type: Boolean },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            loadingPaciente: null,
            contextBuscarEstab: null,
            contextBuscarServicio: null,
            contextBuscarDistrito: null,
        }
    },

    computed: {

        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            medicos: state => state.repo.maestras.medicos
        }),

        _servicios(){
            return this.servicios.filter(item => [1,2,3].includes(item.IdTipoServicio))
        },

        _condiciones() {
            return this.meta.condiciones.filter(x => x.Tipo === 'C')
        },
    },

    methods: {
        removeReferencia(){
            this.form.IdReferenciaOrigen = null
            this.form.NroReferenciaOrigen = null
        },

        openBuscarReferencia() {
            const payload = {
                IdTipoDocumento: this.form.Paciente.IdTipoDocumento,
                NumeroDocumento: this.form.Paciente.NroDocumento,
                blockNumeroDocumento: false,
            }
            this.$refs.ConsultaReferencia.open(payload)
        },

        handleConsultaReferencia(data)
        {
            // datos generales
            this.form.IdReferenciaOrigen = data.IdReferencia
            this.form.NroReferenciaOrigen = data.NumeroReferencia

            // establecer la ipress de destino
            this.form.CodigoIpressDestino = data.IpressOrigen.CodigoSusalud
            this.form.IpressDestinoDescripcion = data.IpressOrigen.Nombre

            // establecer la ipress de origen
            this.form.CodigoUpssDestino = data.UpssOrigen.Codigo
            this.form.UpssDestinoDescripcion = data.UpssOrigen.Descripcion
        },

        openBuscarEstab(context){
            this.contextBuscarEstab = context
            this.$refs.BuscarEstablecimiento.openForm()
        },

        handleBuscarEstab({item}) {

            // console.log(handleBuscarEstab)

            this.form[`CodigoIpress${this.contextBuscarEstab}`] = item.CodigoSusalud
            this.form[`Ipress${this.contextBuscarEstab}Descripcion`] = item.Nombre
            this.form[`CodigoUpss${this.contextBuscarEstab}`] = null
            this.form[`Upss${this.contextBuscarEstab}Descripcion`] = null
        },

        openBuscarServicios(context) {
            this.contextBuscarServicio = context
            this.$refs.BuscarServicios.open(this.form[`CodigoIpress${context}`])
        },

        handleBuscarServicios(item) {
            console.log({
                'contextBuscarServicio': this.contextBuscarServicio,
                'item': item,
            })

            this.form[`CodigoUpss${this.contextBuscarServicio}`] = item.codUps
            this.form[`Upss${this.contextBuscarServicio}Descripcion`] = item.descripcion
        },
    }
}
</script>

<style>

</style>
