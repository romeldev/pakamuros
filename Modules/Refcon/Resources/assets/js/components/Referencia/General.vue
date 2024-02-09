<template>

    <v-row>
        <!-- <v-col cols="12" sm="6">
            <pre>{{ form.data() }}</pre>
        </v-col> -->
        <!-- Datos Paciente -->
        <v-col cols="12" sm="6">
            <!-- DATOS DEL PACIENTE -->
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
                                :items="_tiposDocumento"
                                label="Documento"
                                v-model="form.Paciente.IdTipoDocumento"
                                hide-details="auto"
                                :error="form.errors.has('Paciente.IdTipoDocumento')"
                                :error-messages="form.errors.get('Paciente.IdTipoDocumento')"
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
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Nombres"
                                v-model="form.Paciente.Nombres"
                                hide-details="auto"
                                :error="form.errors.has('Paciente.Nombres')"
                                :error-messages="form.errors.get('Paciente.Nombres')"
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
                        <!-- Paciente.IdSexo -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposSexo"
                                label="Sexo"
                                v-model="form.Paciente.IdSexo"
                                hide-details="auto"
                                :error="form.errors.has('Paciente.IdSexo')"
                                :error-messages="form.errors.get('Paciente.IdSexo')"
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
                        <!-- Paciente.Aseguradora -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.aseguradoras"
                                :label="`Seguro ${form.Paciente.IdSiaSis||''}`"
                                v-model="form.Paciente.IdAseguradora"
                                hide-details="auto"
                                :error="form.errors.has('Paciente.IdAseguradora')"
                                :error-messages="form.errors.get('Paciente.IdAseguradora')"
                            >
                                <template #append-outer>
                                    <ConsultaFiliacionSis ref="ConsultaFiliacion" ShowOpenBtn @click:accept="handleConsultarFiliacion" />
                                </template>
                            </v-select>

                        </v-col>
                        <!-- Paciente.IdTipoSeguro -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="_tiposSeguro"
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
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- Paciente.IdDistritoActual -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Ubigeo Actual"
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
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Ubigeo Reniec"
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
            </v-card>

            <BuscarDistrito ref="BuscarDistrito" @click:select="handleBuscarDistrito" />
        </v-col>
        
        <!-- Datos de la referencia -->
        <v-col cols="12" sm="6">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <b>DATOS DE LA REFERENCIA</b>
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row>
                        <!-- FgRegistro -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.fg_registros"
                                label="Registro"
                                v-model="form.FgRegistro"
                                hide-details="auto"
                                :error="form.errors.has('FgRegistro')"
                                :error-messages="form.errors.get('FgRegistro')"
                            ></v-select>
                        </v-col>
                        <!-- FechaHora -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha y hora"
                                v-model="form.FechaHora"
                                hide-details="auto"
                                :error="form.errors.has('FechaHora')"
                                :error-messages="form.errors.get('FechaHora')"
                            ></v-text-field>
                        </v-col>
                        <!-- IdServicioOrigen -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Servicio de origen"
                                v-model="form.DescServicioOrigen"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioOrigen')"
                                :error-messages="form.errors.get('IdServicioOrigen')"
                                :append-icon="form.IdEstabOrigen? 'mdi-magnify': null"
                                @click:append="openBuscarServicios('Origen')"
                                readonly
                            ></v-text-field>
                        </v-col>

                        <!-- IdEstabDestino -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Establecimiento destino"
                                v-model="form.DescEstabDestino"
                                hide-details="auto"
                                :error="form.errors.has('IdEstabDestino')"
                                :error-messages="form.errors.get('IdEstabDestino')"
                                readonly
                                append-icon="mdi-magnify"
                                @click:append="openBuscarEstab('Destino')"
                            ></v-text-field>
                        </v-col>

                        <!-- IdServicioDestino -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Servicio de destino"
                                v-model="form.DescServicioDestino"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioDestino')"
                                :error-messages="form.errors.get('IdServicioDestino')"
                                :append-icon="form.IdEstabDestino? 'mdi-magnify': null"
                                @click:append="openBuscarServicios('Destino')"
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- IdEspecialidad -->
                        <v-col cols="12">
                            <v-autocomplete dense outlined
                                :items="_especialidades"
                                label="Especialidad"
                                v-model="form.IdEspecialidad"
                                hide-details="auto"
                                :error="form.errors.has('IdEspecialidad')"
                                :error-messages="form.errors.get('IdEspecialidad')"
                            ></v-autocomplete>
                        </v-col>
                        <!-- IdMotivoReferencia -->
                        <v-col cols="12">
                            <v-autocomplete dense outlined
                                :items="meta.motivosReferencia"
                                label="Motivo de Referencia"
                                v-model="form.IdMotivoReferencia"
                                hide-details="auto"
                                :error="form.errors.has('IdMotivoReferencia')"
                                :error-messages="form.errors.get('IdMotivoReferencia')"
                            ></v-autocomplete>
                        </v-col>
                        <!-- IdCondicionPaciente -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.condicionesPaciente"
                                label="Condición del Paciente"
                                v-model="form.IdCondicionPaciente"
                                hide-details="auto"
                                :error="form.errors.has('IdCondicionPaciente')"
                                :error-messages="form.errors.get('IdCondicionPaciente')"
                            ></v-select>
                        </v-col>
                        <!-- IdTipoTransporte -->
                        <v-col cols="12">
                            <v-select dense outlined multiple
                                :items="meta.tiposTransporte"
                                label="Tipo de Transporte"
                                v-model="form.IdTipoTransporte"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoTransporte')"
                                :error-messages="form.errors.get('IdTipoTransporte')"
                            ></v-select>
                        </v-col>

                        

                        <!-- ResponsableReferencia -->
                        <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableReferencia"
                                title="RESPONSABLE DE LA REFERENCIA"
                            />
                        </v-col>
                        <!-- ResponsableEstab -->
                        <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableEstab"
                                title="PERSONAL DEL ESTABLECIMIENTO"
                            />
                        </v-col>
                        <!-- ResponsableAcompania -->
                        <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableAcompania"
                                title="PERSONAL QUE ACOMPAÑA"
                            />
                        </v-col>

                    </v-row>
                </v-card-text>
                <BuscarServicios ref="BuscarServicios" @click:select="handleBuscarServicios" />
                <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstab" />
            </v-card>
        </v-col>
    </v-row>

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
            contextBuscarEstab: null,
            contextBuscarServicio: null,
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
            return this.meta.tiposSeguro.filter(x => x.IdAseguradora === this.form.Paciente.IdAseguradora)
        }
    },

    methods: {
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
                this.form.Paciente.IdSexo = data.data.IdSexo
                this.form.Paciente.FechaNacimiento = data.data.FechaNacimiento
                this.form.Paciente.NroHis = data.data.NroHis
                this.form.Paciente.Direccion = data.data.Direccion
                this.form.Paciente.IdDistritoActual = data.data.IdDistritoActual
                this.form.Paciente.IdDistritoReniec = data.data.IdDistritoReniec
                this.form.Paciente.Celular = data.data.Celular

                this.form.Paciente.DescDistritoActual = data.data.DescDistritoActual
                this.form.Paciente.DescDistritoReniec = data.data.DescDistritoReniec

                if(beforeIdPaciente!=data.IdPaciente){
                    this.form.Paciente.IdSiaSis = null
                    this.form.Paciente.IdAseguradora = null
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
                this.form.Paciente.IdAseguradora = 3
                this.form.Paciente.IdTipoSeguro = filiacion.IdTipoSeguro
                this.form.Paciente.NroSeguro = filiacion.NroAfiliacion
                this.form.Paciente.FechaVencimiento = filiacion.Fbaja
            }
        },

        handleConsultaSis({status, filiacion}) {
            if(status) {
                this.form.Paciente.IdSiaSis = filiacion.IdSiaSis
                this.form.Paciente.IdAseguradora = 3 // SIS
                this.form.Paciente.IdTipoSeguro = filiacion.IdTipoSeguro
                this.form.Paciente.NroSeguro = filiacion.AfiliacionTipoFormato+'-'+filiacion.AfiliacionNroFormato
            }else {
                this.$toast('warning', 'no se seleccion la filiacion')
            }
            this.$refs.ConsultaSis.close()
        },

        openBuscarDistrito(context){
            this.contextBuscarDistrito = context
            this.$refs.BuscarDistrito.open()
        },

        handleBuscarDistrito(item) {
            this.form.Paciente[`IdDistrito${this.contextBuscarDistrito}`] = item.descripcion
            this.form.Paciente[`DescDistrito${this.contextBuscarDistrito}`] = [
                item.Nombre,
                item.Provincia,
                item.Departamento,
            ].join(' - ')
        },
        
        openBuscarEstab(context){
            this.contextBuscarEstab = context
            this.$refs.BuscarEstablecimiento.openForm()
        },

        handleBuscarEstab({item}) {
            this.form[`IdEstab${this.contextBuscarEstab}`] = item.Codigo
            this.form[`DescEstab${this.contextBuscarEstab}`] = item.Nombre
            this.form[`IdServicio${this.contextBuscarEstab}`] = item.codUps
            this.form[`DescServicio${this.contextBuscarEstab}`] = item.descripcion
        },

        openBuscarServicios(context) {
            this.contextBuscarServicio = context
            this.$refs.BuscarServicios.open(this.form[`IdEstab${context}`])
        },

        handleBuscarServicios(item) {
            this.form[`IdServicio${this.contextBuscarServicio}`] = item.codUps
            this.form[`DescServicio${this.contextBuscarServicio}`] = item.descripcion
        },
    }
}
</script>

<style>

</style>