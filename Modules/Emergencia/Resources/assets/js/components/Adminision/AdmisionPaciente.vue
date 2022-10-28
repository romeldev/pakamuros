<template>

    <div>
        <v-dialog v-model="dialogPacienteList" persistent width="700">
            <PacienteList eager :selector="true" ref="PacienteList"
                @click:select="handleSelectPaciente"
                @click:close="closeSelectPaciente"
            />
        </v-dialog>

        <PacienteForm eager ref="PacienteForm" @submited="handlePacienteForm"/>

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
                <v-btn icon @click="openFormPaciente('create')" v-if="action=='create'">
                    <v-icon>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon @click="openBuscarPaciente()" v-if="action=='create'">
                    <v-icon>mdi-magnify</v-icon>
                </v-btn>

                <v-btn color="error" small @click="cerrarCuenta(2)" title="Cerrar Cuenta">
                    CC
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

        <v-dialog v-model="validarHo.dialog" persistent width="360">
            <v-card>
                <v-card-title>
                    Admision
                    <v-spacer />
                    <!-- <v-btn icon>
                        <v-icon>mdi-close</v-icon>
                    </v-btn> -->
                </v-card-title>
                <v-card-text>
                    {{ validarHo.message }}
                </v-card-text>
                <v-card-actions>

                    <v-btn text @click="confirmDialogValidarHo('cancel')">
                        Cerrar
                    </v-btn>
                    <v-spacer></v-spacer>
                    <v-btn text color="primary" @click="confirmDialogValidarHo('accept')"
                        :loading="cerrandoCuenta"
                        v-if="validarHo.code!='atencion_pendiente'"
                    >
                        Aceptar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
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
        paciente: { type: Object },
        action: { type: String }
    },

    data() {
        return {
            dialogPacienteList: false,
            dialogPacienteForm: false,
            IdPaciente: null,

            loading: false,
            cerrandoCuenta: false,
            validandoHospitalizado: false,

            validarHo: {
                dialog: false,
                message: null,
                code: null,
                IdAtencion: null,
            }
        }
    },

    methods: {
        async handleSelectPaciente({item}) {
            const result = await this.validarHospitalizado(item.IdPaciente)


            if(result && result.data){
                const data = result.data
                this.validarHo.dialog = true
                this.validarHo.message = data.message
                this.validarHo.code = data.code
                this.validarHo.IdAtencion = data.IdAtencion

                if(data.code=='atencion_pendiente'){
                    return
                }
            }
            this.dialogPacienteList = false
            this.getPaciente(item.IdPaciente)
        },

        async confirmDialogValidarHo( confirm ){
            if( confirm=='accept'){
                if(this.validarHo.code=='atencion_pendiente_ce'){
                    // alert('cerrando cuenta...');
                    await this.cerrarCuenta(this.validarHo.IdAtencion)
                }
            }

            this.validarHo.dialog = false
            this.validarHo.message = null
            this.validarHo.code = null
        },

        closeSelectPaciente() {
            this.dialogPacienteList = false
        },

        openBuscarPaciente() {
            this.dialogPacienteList = true
            this.$nextTick( () => {
                this.$refs.PacienteList.clearFiltro()
            })
        },

        openFormPaciente(action='create', IdPaciente) {
            this.$refs.PacienteForm.openForm({action, item: {IdPaciente} })
        },

        handlePacienteForm({action, item}) {
            this.$refs.PacienteForm.closeForm()
            this.getPaciente(item.IdPaciente)
        },

        async getPaciente(IdPaciente){
            try {
                this.loading = true
                const paciente = await this.$store.dispatch('repo/main/paciente', {
                    IdPaciente
                })
                this.IdPaciente = paciente.IdPaciente
                this.$emit('change:paciente', {item: paciente})
                this.$emit('update:paciente', paciente)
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
        },

        async validarHospitalizado(IdPaciente) {
            try {
                this.validandoHospitalizado = true
                const params = { IdPaciente }
                const {data} = await axios.get(`/emergencia/admisiones/verificar/hospitalizado`, {params})
                return data
            } catch (error) {
                return null
                this.$toast('error', error.message)
            } finally {
                this.validandoHospitalizado = false
            }
        },

        async cerrarCuenta(IdAtencion) {
            try {
                this.cerrandoCuenta = true
                const {data} = await axios.post(`/emergencia/admisiones/${IdAtencion}/cerrar-cuenta`, {
                    IdAtencion: IdAtencion
                })

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.cerrandoCuenta = false
            }
        },
    }
}
</script>

<style>

</style>
