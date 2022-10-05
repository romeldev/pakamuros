<template>
    <v-row class="mx-3">
        <v-col cols="12"  class="d-flex" v-if="action=='create'">
            <BuscarPaciente
                ref="buscarPaciente"
                @selected="handleBuscarPaciente"
            />
            <v-btn color="primary"
                outlined
                @click="openBuscarPaciente()"
            >
                <v-icon>mdi-magnify</v-icon> Paciente
            </v-btn>

            <v-checkbox class="ml-2"
                v-model="form.PacienteNuevo"
                label="Paciente Nuevo"
                hide-details="auto"
                :error="this.form.errors.has('PacienteNuevo')"
                :error-messages="this.form.errors.get('PacienteNuevo')"
                @change="handlePacienteNuevo"
            ></v-checkbox>
        </v-col>

        <v-col cols="12">
            <PacienteHistoria
                :form="form"
                :documento-tipos="documentoTipos"
                :historia-tipos="historiaTipos"
            />
        </v-col>
        <v-col cols="12">
            <PacienteDatos
                :form="form"
                :sexo-tipos="sexoTipos"
                :edad-tipos="edadTipos"
                :etnias="etnias"
                :idiomas="idiomas"
                :estadosCiviles="estadosCiviles"
                :instruccionGrados="instruccionGrados"
                :procedenciaTipos="procedenciaTipos"
                :ocupaciones="ocupaciones"
            />
        </v-col>
        <v-col cols="12">
            <PacienteTutor
                :form="form"
                :documento-tipos="documentoTipos"
            />
        </v-col>
        <v-col cols="12">
            <PacienteUbigeo
                :form="form"
                :paises="paises"
                :departamentos="departamentos"
                ref="pacienteUbigeo"
            />
        </v-col>
    </v-row>
</template>

<script>
import PacienteHistoria from '../paciente/PacienteHistoria.vue'
import PacienteDatos from '../paciente/PacienteDatos.vue'
import PacienteTutor from '../paciente/PacienteTutor.vue'
import PacienteUbigeo from '../paciente/PacienteUbigeo.vue'
import BuscarPaciente from './BuscarPaciente.vue'


export default {
    components: {
        PacienteHistoria,
        PacienteDatos,
        PacienteTutor,
        PacienteUbigeo,
        BuscarPaciente,
    },

    props: {
        action: { type: String },
        form: { type: Object },

        documentoTipos: { type: Array, default: () => [] },
        historiaTipos: { type: Array, default: () => [] },

        sexoTipos: { type: Array, default: () => [] },
        edadTipos: { type: Array, default: () => [] },

        etnias: { type: Array, default: () => [] },
        idiomas: { type: Array, default: () => [] },
        estadosCiviles: { type: Array, default: () => [] },
        instruccionGrados: { type: Array, default: () => [] },
        procedenciaTipos: { type: Array, default: () => [] },
        ocupaciones: { type: Array, default: () => [] },
        paises: { type: Array, default: () => [] },
        departamentos: { type: Array, default: () => [] },
    },

    computed: {
        modeNew() {
            return !this.form.registro.IdAtencion
        }
    },

    methods: {
        handlePacienteNuevo(isNew) {
            if(isNew){
                Object.assign(this.form.paciente.historia, this.form.originalData.paciente.historia)
                Object.assign(this.form.paciente.datos, this.form.originalData.paciente.datos)
                Object.assign(this.form.paciente.tutor, this.form.originalData.paciente.tutor)
                Object.assign(this.form.paciente.ubigeo, this.form.originalData.paciente.ubigeo)
            }
        },

        openBuscarPaciente() {
            this.$refs.buscarPaciente.openForm()
        },

        handleBuscarPaciente({paciente, tipo_busqueda}) {
            // console.log('handleBuscarPaciente', data)
            this.$refs.buscarPaciente.closeForm();

            if(tipo_busqueda!='sis') {
                if(!this.form.PacienteNuevo){
                    this.setPaciente(paciente)
                    this.$refs.pacienteUbigeo.loadAutoSelect()
                }else {
                    this.$toast('warning', 'El paciente ya tiene historia en el establecimiento')
                }
            }else  {
                let pacienteSis = paciente
                let psNroDocumento = pacienteSis.NroDocumento || pacienteSis.AfiliacionNroFormato

                if(!psNroDocumento){
                    this.$toast('warning', 'No se pudo obtener el numero documento para consultar paciente en el establecimiento')
                    return
                }

                const params = {
                    tipo_busqueda: 'dni',
                    numero_dni: psNroDocumento,
                }

                this.form.get('/buscar/paciente', {params})
                .then(res => {
                    paciente = res.data.data[0] || null;
                    if(this.form.PacienteNuevo){
                        if(!paciente){
                            // console.log('es paciente nuevo', this.form.PacienteNuevo)
                            this.setPacienteSis(pacienteSis)
                            this.ubigeoSelectAutoload()
                        }else{
                            this.$toast('warning', 'El paciente ya tiene historia en el establecimiento')
                        }
                    }else {
                        if(paciente){
                            this.setPaciente(paciente)
                            this.ubigeoSelectAutoload()
                        }else {
                            this.$toast('warning', 'El paciente no tiene historia en el establecimiento')
                        }
                    }
                })
                .catch(error => {
                    this.$toast('error', error.message)
                })



                //busar si tiene historia en el establecimiento
            }
        },

        ubigeoSelectAutoload() {
            this.$refs.pacienteUbigeo.loadAutoSelect()
        },

        setPacienteSis(paciente){
            // console.log('llenar paciente sis', paciente)
            let NroDocumento = paciente.NroDocumento || paciente.AfiliacionNroFormato

            Object.assign(this.form.paciente.historia, {
                // nn: false,
                IdDocIdentidad: paciente.IdDocIdentidad,
                NroDocumento: NroDocumento,
                // IdTipoNumeracion: paciente.IdTipoNumeracion,
                // NroHistoriaClinica: paciente.NroHistoriaClinica,
                FechaCreacion: this.$moment().format('YYYY-MM-DD'),
            })

            // Datos del paciente
            Object.assign(this.form.paciente.datos, {
                // IdPaciente: paciente.IdPaciente,
                ApellidoPaterno: paciente.ApellidoPaterno,
                ApellidoMaterno: paciente.ApellidoMaterno,
                PrimerNombre: paciente.PrimerNombre,
                SegundoNombre: paciente.SegundoNombre,
                // TercerNombre: paciente.TercerNombre,
                FechaNacimiento: this.$moment(paciente.FechaNacimiento, 'DD/MM/YYYY').format('YYYY-MM-DD'),
                // HoraNacimiento: this.$moment(paciente.FechaNacimiento).format('HH:mm'),
                IdTipoSexo: paciente.IdTipoSexo,
                // NroOrdenHijo: paciente.NroOrdenHijo,
                // IdEtnia: paciente.IdEtnia,
                // IdIdioma: paciente.IdIdioma,
                // Observaciones: paciente.Observacion,
                // IdEstadoCivil: paciente.IdEstadoCivil,
                // IdGradoInstruccion: paciente.IdGradoInstruccion,
                // Telefono: paciente.Telefono,
                // IdProcedencia: paciente.IdProcedencia,
                // IdTipoOcupacion: paciente.IdTipoOcupacion,
                // Email: paciente.Email,
                // NombrePadre: paciente.NombrePadre,
            })

            const IdDistritoDomicilio = parseInt(paciente.IdDistritoDomicilio)+""

            Object.assign(this.form.paciente.ubigeo, {
                // domicilio
                IdDepartamentoDomicilio: this.calLocationId(IdDistritoDomicilio, 'IdDepartamento'),
                IdProvinciaDomicilio: this.calLocationId(IdDistritoDomicilio, 'IdProvincia'),
                IdDistritoDomicilio: this.calLocationId(IdDistritoDomicilio, 'IdDistrito'),
                // IdCentroPobladoDomicilio: paciente.IdCentroPobladoDomicilio,
                // IdPaisDomicilio: paciente.IdPaisDomicilio,
                // DireccionDomicilio: paciente.DireccionDomicilio,
                // // IdProcedencia
                // IdDepartamentoProcedencia: IdDepartamentoProcedencia,
                // IdProvinciaProcedencia: IdProvinciaProcedencia,
                // IdDistritoProcedencia: IdDistritoProcedencia,
                // IdCentroPobladoProcedencia: paciente.IdCentroPobladoProcedencia,
                // IdPaisProcedencia: paciente.IdPaisProcedencia,
                // // nacimiento
                // IdDepartamentoNacimiento: IdDepartamentoNacimiento,
                // IdProvinciaNacimiento: IdProvinciaNacimiento,
                // IdDistritoNacimiento: IdDistritoNacimiento,
                // IdCentroPobladoNacimiento: paciente.IdCentroPobladoNacimiento,
                // IdPaisNacimiento: paciente.IdPaisNacimiento,
            })

            // {
            //     "IdSiasis": "17249406",  -> usar
            //     "Codigo": "7",           -> usar
            //     "AfiliacionDisa": "120",
            //     "AfiliacionTipoFormato": "2",
            //     "AfiliacionNroFormato": "72918104",
            //     "AfiliacionNroIntegrante": null,
            //     --"IdDocIdentidad": "1",
            //     "CodigoEstablAdscripcion": "0000005034",
            //     "AfiliacionFecha": "13/12/2021",
            //     --"ApellidoPaterno": "DIAZ",
            //     --"ApellidoMaterno": "RAMOS",
            //     --"PrimerNombre": "ROMEL",
            //     --"SegundoNombre": "HAMMERLIN",
            //     --"IdTipoSexo": "1",
            //     --"FechaNacimiento": "15/08/1995",
            //     "IdDistritoDomicilio": "060608",
            //     "Estado": "0",
            //     "Fbaja": "",
            //     --"NroDocumento": "72918104"
            // }
        },

        setPaciente(paciente){
            // Datos de la Historia Clinica
            this.form.paciente.historia = {
                nn: false,
                IdDocIdentidad: paciente.IdDocIdentidad,
                NroDocumento: paciente.NroDocumento,
                IdTipoNumeracion: paciente.IdTipoNumeracion,
                NroHistoriaClinica: paciente.NroHistoriaClinica,
                FechaCreacion: this.$moment().format('YYYY-MM-DD'),
            }

            // Datos del paciente
            this.form.paciente.datos = {
                IdPaciente: paciente.IdPaciente,
                ApellidoPaterno: paciente.ApellidoPaterno,
                ApellidoMaterno: paciente.ApellidoMaterno,
                PrimerNombre: paciente.PrimerNombre,
                SegundoNombre: paciente.SegundoNombre,
                TercerNombre: paciente.TercerNombre,
                FechaNacimiento: this.$moment(paciente.FechaNacimiento).format('YYYY-MM-DD'),
                HoraNacimiento: this.$moment(paciente.FechaNacimiento).format('HH:mm'),
                IdTipoSexo: paciente.IdTipoSexo,
                NroOrdenHijo: paciente.NroOrdenHijo,
                IdEtnia: paciente.IdEtnia,
                IdIdioma: paciente.IdIdioma,
                Observaciones: paciente.Observacion,
                IdEstadoCivil: paciente.IdEstadoCivil,
                IdGradoInstruccion: paciente.IdGradoInstruccion,
                Telefono: paciente.Telefono,
                IdProcedencia: paciente.IdProcedencia,
                IdTipoOcupacion: paciente.IdTipoOcupacion,
                Email: paciente.Email,
                NombrePadre: paciente.NombrePadre,
            }

            // Datos de la madre o tutor
            this.form.paciente.tutor = {
                TutorTipoDocumento: paciente.madreTipoDocumento,
                TutorDocumento: paciente.madreDocumento,
                TutorApellidoPaterno: paciente.madreApellidoPaterno,
                TutorApellidoMaterno: paciente.madreApellidoMaterno,
                TutorPrimerNombre: paciente.madrePrimerNombre,
                TutorSegundoNombre: paciente.madreSegundoNombre,
            }

            // const IdDistritoDomicilio = paciente.IdDistritoDomicilio
            // const IdProvinciaDomicilio = IdDistritoDomicilio? IdDistritoDomicilio.substring(0, IdDistritoDomicilio.length-2): null
            // const IdDepartamentoDomicilio = IdProvinciaDomicilio? IdProvinciaDomicilio.substring(0, IdProvinciaDomicilio.length-2): null

            // const IdDistritoProcedencia = paciente.IdDistritoProcedencia
            // const IdProvinciaProcedencia = IdDistritoProcedencia? IdDistritoProcedencia.substring(0, IdDistritoProcedencia.length-2): null
            // const IdDepartamentoProcedencia = IdProvinciaProcedencia? IdProvinciaProcedencia.substring(0, IdProvinciaProcedencia.length-2): null

            // const IdDistritoNacimiento = paciente.IdDistritoNacimiento
            // const IdProvinciaNacimiento = IdDistritoNacimiento? IdDistritoNacimiento.substring(0, IdDistritoNacimiento.length-2): null
            // const IdDepartamentoNacimiento = IdProvinciaNacimiento? IdProvinciaNacimiento.substring(0, IdProvinciaNacimiento.length-2): null

            this.form.paciente.ubigeo = {
                // domicilio
                IdDepartamentoDomicilio: this.calLocationId(paciente.IdDistritoDomicilio, 'IdDepartamento'),
                IdProvinciaDomicilio: this.calLocationId(paciente.IdDistritoDomicilio, 'IdProvincia'),
                IdDistritoDomicilio: this.calLocationId(paciente.IdDistritoDomicilio, 'IdDistrito'),
                IdCentroPobladoDomicilio: paciente.IdCentroPobladoDomicilio,
                IdPaisDomicilio: paciente.IdPaisDomicilio,
                DireccionDomicilio: paciente.DireccionDomicilio,
                // IdProcedencia
                IdDepartamentoProcedencia: this.calLocationId(paciente.IdDistritoProcedencia, 'IdDepartamento'),
                IdProvinciaProcedencia: this.calLocationId(paciente.IdDistritoProcedencia, 'IdProvincia'),
                IdDistritoProcedencia: this.calLocationId(paciente.IdDistritoProcedencia, 'IdDistrito'),
                IdCentroPobladoProcedencia: paciente.IdCentroPobladoProcedencia,
                IdPaisProcedencia: paciente.IdPaisProcedencia,
                // nacimiento
                IdDepartamentoNacimiento: this.calLocationId(paciente.IdDistritoNacimiento, 'IdDepartamento'),
                IdProvinciaNacimiento: this.calLocationId(paciente.IdDistritoNacimiento, 'IdProvincia'),
                IdDistritoNacimiento: this.calLocationId(paciente.IdDistritoNacimiento, 'IdDistrito'),
                IdCentroPobladoNacimiento: paciente.IdCentroPobladoNacimiento,
                IdPaisNacimiento: paciente.IdPaisNacimiento,
            }

            // console.log(this.form.paciente.ubigeo)

            // {
            //     ---"IdPaciente": 77697,
            //     ---"ApellidoPaterno": "DIAZ",
            //     ---"ApellidoMaterno": "RAMOS",
            //     ---"PrimerNombre": "ROMEL",
            //     ---"SegundoNombre": null,
            //     ---"TercerNombre": null,
            //     ---"FechaNacimiento": "1995-08-15 00:00:00.000",
            //     ---"NroDocumento": "72918104",
            //     ---"Telefono": null,
            //     ---"DireccionDomicilio": "Asdfasdf",
            //     "Autogenerado": "99508151DZROREXX500:00",
            //     ---"IdTipoSexo": "1",
            //     ---"IdProcedencia": null,
            //     ---"IdGradoInstruccion": null,
            //     ---"IdEstadoCivil": null,
            //     ---"IdDocIdentidad": "1",
            //     ---"IdTipoOcupacion": null,
            //     ---"IdCentroPobladoNacimiento": null,
            //     ---"IdCentroPobladoDomicilio": null,
            //     ---"NombrePadre": null,
            //     "NombreMadre": null,
            //     ---"NroHistoriaClinica": "72720",
            //     ---"IdTipoNumeracion": "1",
            //     ---"IdCentroPobladoProcedencia": null,
            //     ---"Observacion": null,
            //     ---"IdPaisDomicilio": "166",
            //     ---"IdPaisProcedencia": "166",
            //     ---"IdPaisNacimiento": "166",
            //     ---"IdDistritoProcedencia": null,
            //     ---"IdDistritoDomicilio": "60608",
            //     ---"IdDistritoNacimiento": null,
            //     "FichaFamiliar": null,
            //     ---"IdEtnia": "80",
            //     "GrupoSanguineo": null,
            //     "FactorRh": null,
            //     "UsoWebReniec": "0",
            //     ---"IdIdioma": "101",
            //     ---"Email": null,
            //     ---"madreDocumento": null,
            //     ---"madreApellidoPaterno": null,
            //     ---"madreApellidoMaterno": null,
            //     ---"madrePrimerNombre": null,
            //     ---"madreSegundoNombre": null,
            //     ---"NroOrdenHijo": "0",
            //     ---"madreTipoDocumento": "1",
            //     "Sector": "",
            //     "Sectorista": "0"
            // }
        },

        // obtiene el codigo de provincia y departamento basado en
        calLocationId(ubigeo, location) {
            const IdDestrito = ubigeo
            const IdProvincia = IdDestrito? IdDestrito.substring(0, IdDestrito.length-2): null
            const IdDepartamento = IdProvincia? IdProvincia.substring(0, IdProvincia.length-2): null
            if(location=='IdDistrito') return parseInt(IdDestrito)
            if(location=='IdProvincia') return parseInt(IdProvincia)
            if(location=='IdDepartamento') return parseInt(IdDepartamento)
        }
    }
}
</script>

<style>

</style>
