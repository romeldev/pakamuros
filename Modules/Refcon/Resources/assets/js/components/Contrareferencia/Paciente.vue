<template>

    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DATOS DEL PACIENTE</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Paciente.IdTipoDocumento -->
                <v-col cols="6" sm="6">
                    <v-select dense outlined
                        :items="_tiposDocumento"
                        label="Documento" clearable
                        v-model="form.Paciente.IdTipoDocumento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdTipoDocumento')"
                        :error-messages="form.errors.get('Paciente.IdTipoDocumento')"
                    ></v-select>
                </v-col>
                <!-- Paciente.NroDocumento -->
                <v-col cols="6" sm="6">
                    <v-text-field dense outlined
                        label="Numero" clearable
                        v-model="form.Paciente.NroDocumento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.NroDocumento')"
                        :error-messages="form.errors.get('Paciente.NroDocumento')"
                        append-icon="mdi-magnify"
                        @click:append="buscarPaciente()"
                        @keyup.enter="buscarPaciente()"
                        :loading="loadingPaciente"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Nombres -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Nombres" clearable
                        v-model="form.Paciente.Nombres"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Nombres')"
                        :error-messages="form.errors.get('Paciente.Nombres')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Celular -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="tel" clearable
                        label="Celular"
                        v-model="form.Paciente.Celular"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Celular')"
                        :error-messages="form.errors.get('Paciente.Celular')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.ApellidoPaterno -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Apellido Paterno" clearable
                        v-model="form.Paciente.ApellidoPaterno"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.ApellidoPaterno')"
                        :error-messages="form.errors.get('Paciente.ApellidoPaterno')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.ApellidoMaterno -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Apellido Materno" clearable
                        v-model="form.Paciente.ApellidoMaterno"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.ApellidoMaterno')"
                        :error-messages="form.errors.get('Paciente.ApellidoMaterno')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.NroHistoria -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Historia" clearable
                        v-model="form.Paciente.NroHistoria"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.NroHistoria')"
                        :error-messages="form.errors.get('Paciente.NroHistoria')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.IdTipoSexo -->
                <v-col cols="6" sm="6">
                    <v-select dense outlined
                        :items="meta.tiposSexo"
                        label="Sexo" clearable
                        v-model="form.Paciente.IdTipoSexo"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdTipoSexo')"
                        :error-messages="form.errors.get('Paciente.IdTipoSexo')"
                    ></v-select>
                </v-col>
                <!-- Paciente.FechaNacimiento -->
                <v-col cols="6" sm="6">
                    <v-text-field dense outlined
                        type="date" clearable
                        label="FechaNacimiento"
                        v-model="form.Paciente.FechaNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.FechaNacimiento')"
                        :error-messages="form.errors.get('Paciente.FechaNacimiento')"
                    ></v-text-field>
                </v-col>
                <!-- Cita.IdFinanciador -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.financiadores"
                        :label="`Seguro ${form.Cita.IdSiaSis||''}`"
                        v-model="form.Cita.IdFinanciador"
                        hide-details="auto" clearable
                        :error="form.errors.has('Cita.IdFinanciador')"
                        :error-messages="form.errors.get('Cita.IdFinanciador')"
                    >
                        <template #append-outer>
                            <ConsultaFiliacionSis ref="ConsultaFiliacion" ShowOpenBtn @click:accept="handleConsultarFiliacion" />
                        </template>
                    </v-select>

                </v-col>
                <!-- Cita.IdTipoSeguro -->
                <v-col cols="12">
                    <v-select dense outlined
                        :items="_tiposSeguro"
                        label="Tipo seguro"
                        v-model="form.Cita.IdTipoSeguro"
                        hide-details="auto" clearable
                        :error="form.errors.has('Cita.IdTipoSeguro')"
                        :error-messages="form.errors.get('Cita.IdTipoSeguro')"
                    ></v-select>
                </v-col>
                <!-- Cita.NroSeguro -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Seguro"
                        v-model="form.Cita.NroSeguro"
                        hide-details="auto" clearable
                        :error="form.errors.has('Cita.NroSeguro')"
                        :error-messages="form.errors.get('Cita.NroSeguro')"
                    ></v-text-field>
                </v-col>
                <!-- Cita.FechaVenceSeguro -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date" clearable
                        label="Fecha Vencimiento"
                        v-model="form.Paciente.FechaVenceSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.FechaVenceSeguro')"
                        :error-messages="form.errors.get('Paciente.FechaVenceSeguro')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.Direccion -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Dirección" clearable
                        v-model="form.Paciente.Direccion"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Direccion')"
                        :error-messages="form.errors.get('Paciente.Direccion')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.IdDistritoActual -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Ubigeo Actual" clearable
                        v-model="form.Paciente.DescDistritoActual"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdDistritoActual')"
                        :error-messages="form.errors.get('Paciente.IdDistritoActual')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Actual')"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- Paciente.IdDistritoReniec -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Ubigeo Reniec" clearable
                        v-model="form.Paciente.DescDistritoReniec"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdDistritoReniec')"
                        :error-messages="form.errors.get('Paciente.IdDistritoReniec')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarDistrito('Reniec')"
                        readonly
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
    },

    data() {
        return {
            loadingPaciente: null,
            contextBuscarDistrito: null,
        }
    },

    computed: {
        _tiposDocumento() {
            return this.meta.tiposDocumento.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        },

        _especialidades() {
            return this.meta.especialidades.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        },

        _tiposSeguro() {
            return this.meta.tiposSeguro.filter(x => x.IdFinanciador === this.form.Cita.IdFinanciador)
        }
    },

    methods: {
        openBuscarDistrito(context){
            this.contextBuscarDistrito = context
            this.$refs.BuscarDistrito.open()
        },

        handleBuscarDistrito(item) {
            this.form.Paciente[`IdDistrito${this.contextBuscarDistrito}`] = item.IdDistrito
            this.form.Paciente[`DescDistrito${this.contextBuscarDistrito}`] = [
                item.Nombre,
                item.Provincia,
                item.Departamento,
            ].join(' - ')
        },

        async buscarPaciente() {
            try {
                this.loadingPaciente = true
                const params = {
                    IdTipoDocumento: this.form.Paciente.IdTipoDocumento,
                    NroDocumento: this.form.Paciente.NroDocumento,
                }
                const {data} = await axios.post('/refcon/buscar-paciente', params)

                const beforeIdPaciente = this.form.Paciente.IdPaciente


                this.form.Paciente.IdPaciente = data.data.IdPaciente
                this.form.Paciente.IdTipoDocumento = data.data.IdTipoDocumento
                this.form.Paciente.NroDocumento = data.data.NroDocumento
                this.form.Paciente.NroHistoria = data.data.NroHistoria
                this.form.Paciente.ApellidoMaterno = data.data.ApellidoMaterno
                this.form.Paciente.ApellidoPaterno = data.data.ApellidoPaterno
                this.form.Paciente.Nombres = data.data.Nombres
                this.form.Paciente.IdTipoSexo = data.data.IdTipoSexo
                this.form.Paciente.FechaNacimiento = data.data.FechaNacimiento
                this.form.Paciente.NroHis = data.data.NroHis
                this.form.Paciente.Direccion = data.data.Direccion
                this.form.Paciente.IdDistritoActual = data.data.IdDistritoActual
                this.form.Paciente.IdDistritoReniec = data.data.IdDistritoReniec
                this.form.Paciente.Celular = data.data.Celular

                this.form.Paciente.DescDistritoActual = data.data.DescDistritoActual
                this.form.Paciente.DescDistritoReniec = data.data.DescDistritoReniec

                if(beforeIdPaciente!=data.data.IdPaciente){
                    this.form.Cita.IdSiaSis = null
                    this.form.Cita.IdFinanciador = null
                    this.form.Cita.IdTipoSeguro = null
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
                this.form.Cita.IdFinanciador = 2
                this.form.Cita.IdTipoSeguro = parseInt(filiacion.IdTipoSeguro)
                this.form.Cita.NroSeguro = filiacion.NroAfiliacion
                this.form.Cita.FechaVenceSeguro = filiacion.Fbaja
            }
        },

        handleConsultaSis({status, filiacion}) {
            if(status) {
                this.form.Cita.IdSiaSis = filiacion.IdSiaSis
                this.form.Cita.IdFinanciador = 2 // SIS
                this.form.Cita.IdTipoSeguro = filiacion.IdTipoSeguro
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
