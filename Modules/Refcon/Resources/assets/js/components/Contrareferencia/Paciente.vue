<template>

    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DATOS DEL PACIENTE</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Paciente.CodigoDocumento -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.documentos"
                        label="Tipo Documento"
                        v-model="form.Paciente.CodigoDocumento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.CodigoDocumento')"
                        :error-messages="form.errors.get('Paciente.CodigoDocumento')"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <!-- Paciente.NroDocumento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Documento"
                        v-model="form.Paciente.NroDocumento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.NroDocumento')"
                        :error-messages="form.errors.get('Paciente.NroDocumento')"
                        append-icon="mdi-magnify"
                        @click:append="buscarPaciente()"
                        @keyup.enter="buscarPaciente()"
                        :loading="loadingPaciente"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Nombres -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Nombres"
                        v-model="form.Paciente.Nombres"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Nombres')"
                        :error-messages="form.errors.get('Paciente.Nombres')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Celular -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="tel"
                        label="Celular"
                        v-model="form.Paciente.Celular"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Celular')"
                        :error-messages="form.errors.get('Paciente.Celular')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.ApellidoPaterno -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Apellido Paterno"
                        v-model="form.Paciente.ApellidoPaterno"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.ApellidoPaterno')"
                        :error-messages="form.errors.get('Paciente.ApellidoPaterno')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.ApellidoMaterno -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Apellido Materno"
                        v-model="form.Paciente.ApellidoMaterno"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.ApellidoMaterno')"
                        :error-messages="form.errors.get('Paciente.ApellidoMaterno')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.NroHistoria -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Historia"
                        v-model="form.Paciente.NroHistoria"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.NroHistoria')"
                        :error-messages="form.errors.get('Paciente.NroHistoria')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.CodigoSexo -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.sexos"
                        label="Sexo"
                        v-model="form.Paciente.CodigoSexo"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.CodigoSexo')"
                        :error-messages="form.errors.get('Paciente.CodigoSexo')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <!-- Paciente.FechaNacimiento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
                        label="Fecha de Nacimiento"
                        v-model="form.Paciente.FechaNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.FechaNacimiento')"
                        :error-messages="form.errors.get('Paciente.FechaNacimiento')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Cita.CodigoFinanciador -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.financiadores"
                        :label="`Financiador ${form.Cita.IdSiaSis? `(${form.Cita.IdSiaSis})` : ''}`"
                        v-model="form.Cita.CodigoFinanciador"
                        hide-details="auto"
                        :error="form.errors.has('Cita.CodigoFinanciador')"
                        :error-messages="form.errors.get('Cita.CodigoFinanciador')"
                        :clearable="clearable"
                        :readonly="readonly"
                    >
                        <template #append-outer>
                            <ConsultaFiliacionSis ref="ConsultaFiliacion" ShowOpenBtn @click:accept="handleConsultarFiliacion" :readonly="readonly"/>
                        </template>
                    </v-select>

                </v-col>
                <!-- Cita.CodigoSeguro -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="_seguros"
                        label="Tipo seguro"
                        v-model="form.Cita.CodigoSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Cita.CodigoSeguro')"
                        :error-messages="form.errors.get('Cita.CodigoSeguro')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-select>
                </v-col>
                <!-- Cita.NroSeguro -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Seguro"
                        v-model="form.Cita.NroSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Cita.NroSeguro')"
                        :error-messages="form.errors.get('Cita.NroSeguro')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Cita.FechaVenceSeguro -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        type="date"
                        label="Fecha de Vencimiento"
                        v-model="form.Paciente.FechaVenceSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.FechaVenceSeguro')"
                        :error-messages="form.errors.get('Paciente.FechaVenceSeguro')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Direccion -->
                <v-col cols="12" sm="8">
                    <v-text-field dense outlined
                        label="Dirección"
                        v-model="form.Paciente.Direccion"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Direccion')"
                        :error-messages="form.errors.get('Paciente.Direccion')"
                        :clearable="clearable"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.UbigeoActual -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        :label="`Ubigeo Actual ${form.Paciente.UbigeoActual? `(${form.Paciente.UbigeoActual})` : ''}`"
                        v-model="form.Paciente.UbigeoActualDescripcion"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.UbigeoActual')"
                        :error-messages="form.errors.get('Paciente.UbigeoActual')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Actual')"
                        :clearable="clearable"
                        :disabled="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.UbigeoReniec -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        :label="`Ubigeo Reniec ${form.Paciente.UbigeoReniec? `(${form.Paciente.UbigeoReniec})` : ''}`"
                        v-model="form.Paciente.UbigeoReniecDescripcion"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.UbigeoReniec')"
                        :error-messages="form.errors.get('Paciente.UbigeoReniec')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Reniec')"
                        :clearable="clearable"
                        :disabled="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarDistrito ref="BuscarDistrito" @click:select="handleBuscarDistrito" />
    </v-card>
</template>

<script>
import Responsable from './Responsable.vue'
import BuscarServicios from './BuscarServicios.vue'

export default {
    components: {
        Responsable,
        BuscarServicios,
    },
    props: {
        meta: { type: Object },
        form: { type: Object },
        readonly: { type: Boolean },
        clearable: { type: Boolean },
    },

    data() {
        return {
            loadingPaciente: null,
            contextBuscarDistrito: null,
        }
    },

    computed: {
        _seguros() {
            return this.meta.seguros.filter(x => x.CodigoFinanciador === this.form.Cita.CodigoFinanciador)
        }
    },

    methods: {
        openBuscarDistrito(context){
            this.contextBuscarDistrito = context
            this.$refs.BuscarDistrito.open()
        },

        handleBuscarDistrito(item) {
            this.form.Paciente[`Ubigeo${this.contextBuscarDistrito}`] = item.CodigoReniec
            this.form.Paciente[`Ubigeo${this.contextBuscarDistrito}Descripcion`] = [
                item.Nombre,
                item.Provincia,
                item.Departamento,
            ].join(' - ')
        },

        async buscarPaciente() {
            try {
                this.loadingPaciente = true
                const params = {
                    CodigoDocumento: this.form.Paciente.CodigoDocumento,
                    NroDocumento: this.form.Paciente.NroDocumento,
                }
                const {data} = await axios.post('/refcon/buscar-paciente', params)

                const beforeIdPaciente = this.form.Paciente.IdPaciente

                this.form.Paciente.IdPaciente = data.data.IdPaciente
                this.form.Paciente.CodigoDocumento = data.data.CodigoDocumento
                this.form.Paciente.NroDocumento = data.data.NroDocumento
                this.form.Paciente.NroHistoria = data.data.NroHistoria
                this.form.Paciente.ApellidoMaterno = data.data.ApellidoMaterno
                this.form.Paciente.ApellidoPaterno = data.data.ApellidoPaterno
                this.form.Paciente.Nombres = data.data.Nombres
                this.form.Paciente.CodigoSexo = data.data.CodigoSexo
                this.form.Paciente.FechaNacimiento = data.data.FechaNacimiento
                this.form.Paciente.Direccion = data.data.Direccion
                this.form.Paciente.UbigeoActual = data.data.UbigeoActual
                this.form.Paciente.UbigeoReniec = data.data.UbigeoReniec
                this.form.Paciente.Celular = data.data.Celular
                this.form.Paciente.UbigeoActualDescripcion = data.data.UbigeoActualDescripcion
                this.form.Paciente.UbigeoReniecDescripcion = data.data.UbigeoReniecDescripcion

                if(beforeIdPaciente!=data.data.IdPaciente){
                    this.form.Cita.IdSiaSis = null
                    this.form.Cita.CodigoFinanciador = null
                    this.form.Cita.CodigoTipoSeguro = null
                    this.form.Cita.NroSeguro = null
                    this.form.Cita.FechaVenceSeguro = null
                    this.consultarFiliacion(this.form.Paciente.IdPaciente)
                }

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al buscar el paciente')
            } finally {
                this.loadingPaciente = false
            }
        },

        async consultarFiliacion(IdPaciente){
            this.$refs.ConsultaFiliacion.form.TipoBusqueda = 'PorIdPaciente'
            this.$refs.ConsultaFiliacion.form.IdPaciente = IdPaciente
            const data = await this.$refs.ConsultaFiliacion.getData()
            this.$refs.ConsultaFiliacion.clickAccept();
            this.$refs.ConsultaFiliacion.closeForm()
        },

        handleConsultarFiliacion({filiacion}) {
            if(filiacion!==null) {
                this.form.Cita.IdSiaSis = filiacion.IdSiaSis
                this.form.Cita.CodigoFinanciador = "2"
                this.form.Cita.CodigoSeguro = parseInt(filiacion.IdTipoSeguro)+""
                this.form.Cita.NroSeguro = filiacion.NroAfiliacion
                this.form.Cita.FechaVenceSeguro = filiacion.Fbaja
            }
        },

        handleConsultaSis({status, filiacion}) {
            if(status) {
                this.form.Cita.IdSiaSis = filiacion.IdSiaSis
                this.form.Cita.IdFinanciador = 2 // SIS
                this.form.Cita.CodigoSeguro = filiacion.CodigoSeguro
                this.form.Cita.NroSeguro = filiacion.AfiliacionTipoFormato+'-'+filiacion.AfiliacionNroFormato
            }else {
                this.$toast('warning', 'no se seleccion la filiacion')
            }
            this.$refs.ConsultaSis.close()
        },
    }
}
</script>

<style>

</style>
