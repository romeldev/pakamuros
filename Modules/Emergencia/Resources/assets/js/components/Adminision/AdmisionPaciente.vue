<template>

    <div>
        <v-dialog v-model="dialogPacienteList" persistent width="700">
            <PacienteList eager :selector="true" ref="pacienteList"
                @click:select="handleSelectPaciente"
                @click:close="closeSelectPaciente"
            />
        </v-dialog>

        <PacienteForm eager ref="pacienteForm" @submited="handlePacienteForm"/>

        <v-card outlined :loading="loading">

            <v-card-title>
                <v-chip icon color="info" @click="openFormPaciente('edit', IdPaciente)" v-if="paciente.IdPaciente">
                    <v-icon left>mdi-account-edit</v-icon>
                    PACIENTE
                </v-chip>
                <v-chip v-else>
                    <v-icon left>mdi-account</v-icon>
                    PACIENTE
                </v-chip>

                <span class="h5 mb-0 ml-3">
                    {{ paciente.ApellidosNombres }}
                </span>
                <v-spacer></v-spacer>
                <v-btn icon @click="openFormPaciente('create')">
                    <v-icon>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon @click="openBuscarPaciente()">
                    <v-icon>mdi-magnify</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text v-if="paciente.IdPaciente">
                <v-row no-gutters>
                    <v-col cols="12" sm="6">
                        Documento: {{paciente.NroDocumento}} <br>
                        Historia: {{paciente.NroHistoriaClinica}} <br>
                        Edad: {{paciente.EdadText}} <br>
                        Sexo: {{paciente.Sexo}} <br>
                    </v-col>
                    <v-col cols="12" sm="6">
                        Etnia: {{paciente.Etnia}} <br>
                        Idioma: {{paciente.Idioma}} <br>
                        EstadoCivil: {{paciente.EstadoCivil}} <br>
                    </v-col>
                    <v-col cols="12">
                        Ocupacion: {{paciente.Ocupacion}} <br>
                    </v-col>
                </v-row>
            </v-card-text>

        </v-card>
    </div>
</template>

<script>

import PacienteList from '../Paciente/PacienteList.vue'
import PacienteForm from '../Paciente/PacienteForm.vue'

export default {
    components: {
        PacienteList,
        PacienteForm,
    },

    props: {
        paciente: { type: Object }
    },

    data() {
        return {
            dialogPacienteList: false,
            dialogPacienteForm: false,
            IdPaciente: null,

            loading: false,
        }
    },

    methods: {

        handleSelectPaciente({item}) {
            this.dialogPacienteList = false
            this.getPaciente(item.IdPaciente)
        },

        closeSelectPaciente() {
            this.dialogPacienteList = false
        },

        openBuscarPaciente() {
            this.dialogPacienteList = true
        },

        openFormPaciente(action='create', IdPaciente) {
            this.$refs.pacienteForm.openForm({action, item: {IdPaciente} })
        },

        handlePacienteForm({action, item}) {
            this.$refs.pacienteForm.closeForm()
            this.getPaciente(item.IdPaciente)
        },

        async getPaciente(IdPaciente){
            console.log('getPaciente', IdPaciente)

            try {
                this.loading = true
                const { data } = await axios.get(`/emergencia/pacientes/${IdPaciente}/show-in-atencion`)

                console.log('data paciente', data.data)
                // this.paciente = data.data
                this.IdPaciente = data.data.IdPaciente
                this.$emit('change:paciente', data.data)
                this.$emit('update:paciente', data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async loadData(IdPaciente) {
            try {
                const { data } = await axios.get(`/emergencia/pacientes/${IdPaciente}/show-in-atencion`)
            } catch (error) {
                this.$toast('error', error.message)
            }
        }
    }
}
</script>

<style>

</style>
