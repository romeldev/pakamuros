<template>
  
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DATOS DEL PACIENTE</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Paciente.IdTipoDocumento -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.documentos"
                        label="Documento"
                        v-model="form.Paciente.CodigoDocumento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.CodigoDocumento')"
                        :error-messages="form.errors.get('Paciente.CodigoDocumento')"
                    ></v-select>
                </v-col>
                <!-- Paciente.NroDocumento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Numero"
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
                        label="Nombres"
                        v-model="form.Paciente.Nombres"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Nombres')"
                        :error-messages="form.errors.get('Paciente.Nombres')"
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
                    ></v-text-field>
                </v-col>
                <!-- Paciente.IdTipoSexo -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.sexos"
                        label="Sexo"
                        v-model="form.Paciente.IdTipoSexo"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdTipoSexo')"
                        :error-messages="form.errors.get('Paciente.IdTipoSexo')"
                    ></v-select>
                </v-col>
                <!-- Paciente.FechaNacimiento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
                        label="FechaNacimiento"
                        v-model="form.Paciente.FechaNacimiento"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.FechaNacimiento')"
                        :error-messages="form.errors.get('Paciente.FechaNacimiento')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.IdFinanciador -->
                <v-col cols="12" sm="6">
                    <v-select dense outlined
                        :items="meta.financiadores"
                        :label="`Seguro ${form.Paciente.IdSiaSis||''}`"
                        v-model="form.Paciente.IdFinanciador"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdFinanciador')"
                        :error-messages="form.errors.get('Paciente.IdFinanciador')"
                    >
                        <template #append-outer>
                            <ConsultaFiliacionSis ref="ConsultaFiliacion" ShowOpenBtn @click:accept="handleConsultarFiliacion" />
                        </template>
                    </v-select>

                </v-col>
                <!-- Paciente.IdTipoSeguro -->
                <v-col cols="12">
                    <v-select dense outlined
                        :items="meta.seguros"
                        label="Tipo seguro"
                        v-model="form.Paciente.IdTipoSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.IdTipoSeguro')"
                        :error-messages="form.errors.get('Paciente.IdTipoSeguro')"
                    ></v-select>
                </v-col>
                <!-- Paciente.NroSeguro -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="N° Seguro"
                        v-model="form.Paciente.NroSeguro"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.NroSeguro')"
                        :error-messages="form.errors.get('Paciente.NroSeguro')"
                    ></v-text-field>
                </v-col>
                <!-- Paciente.FechaNacimiento -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="date"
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
                        label="Dirección"
                        v-model="form.Paciente.Direccion"
                        hide-details="auto"
                        :error="form.errors.has('Paciente.Direccion')"
                        :error-messages="form.errors.get('Paciente.Direccion')"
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
        /*_tiposDocumento() {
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
        },*/

        /*_tiposSeguro() {
            return this.meta.tiposSeguro.filter(x => x.IdFinanciador === this.form.Paciente.IdFinanciador)
        }*/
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
                    this.form.Paciente.IdSiaSis = null
                    this.form.Paciente.IdFinanciador = null
                    this.form.Paciente.IdTipoSeguro = null
                    this.form.Paciente.NroSeguro = null
                    this.form.Paciente.FechaVencimiento = null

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
                this.form.Paciente.IdSiaSis = filiacion.IdSiaSis
                this.form.Paciente.IdFinanciador = 2
                this.form.Paciente.IdTipoSeguro = parseInt(filiacion.IdTipoSeguro)
                this.form.Paciente.NroSeguro = filiacion.NroAfiliacion
                this.form.Paciente.FechaVencimiento = filiacion.Fbaja
            }
        },

        handleConsultaSis({status, filiacion}) {
            if(status) {
                this.form.Paciente.IdSiaSis = filiacion.IdSiaSis
                this.form.Paciente.IdFinanciador = 2 // SIS
                this.form.Paciente.IdTipoSeguro = filiacion.IdTipoSeguro
                this.form.Paciente.NroSeguro = filiacion.AfiliacionTipoFormato+'-'+filiacion.AfiliacionNroFormato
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