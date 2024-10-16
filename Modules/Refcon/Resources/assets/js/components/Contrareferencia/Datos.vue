<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DATOS DE LA REFERENCIA</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Datos -->
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- IdTipoRegistro -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.tiposRegistro"
                                label="Registro" clearable
                                v-model="form.IdTipoRegistro"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoRegistro')"
                                :error-messages="form.errors.get('IdTipoRegistro')"
                                disabled
                            ></v-select>
                        </v-col>
                        <!-- FechaRegistro -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha Registro" clearable
                                v-model="form.FechaRegistro"
                                hide-details="auto"
                                :error="form.errors.has('FechaRegistro')"
                                :error-messages="form.errors.get('FechaRegistro')"
                            ></v-text-field>
                        </v-col>
                        <!-- IdServicioOrigen -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Servicio de origen"
                                v-model="form.DescServicioOrigen"
                                hide-details="auto" clearable
                                :error="form.errors.has('IdServicioOrigen')"
                                :error-messages="form.errors.get('IdServicioOrigen')"
                                :append-icon="form.IdEstabOrigen? 'mdi-magnify': null"
                                @click:append="openBuscarServicios('Origen')"
                                readonly
                            ></v-text-field>
                        </v-col>

                        <!-- IdEstabDestino -->
                        <v-col cols="12">
                            <v-card-subtitle style="width: 100%" class=" font-weight-bold mt-n2 py-3">ID: {{ form.IdEstabDestino }}</v-card-subtitle>
                            <v-text-field dense outlined
                                label="Establecimiento destino"
                                v-model="form.DescEstabDestino"
                                hide-details="auto" clearable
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
                                hide-details="auto" clearable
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
                                label="Especialidad" clearable
                                v-model="form.IdEspecialidad"
                                hide-details="auto"
                                :error="form.errors.has('IdEspecialidad')"
                                :error-messages="form.errors.get('IdEspecialidad')"
                            ></v-autocomplete>
                        </v-col>

                        <!-- IdCondicionPacienteCon -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.condicionesPacienteCon"
                                label="Condición del Paciente" clearable
                                v-model="form.IdCondicionPacienteCon"
                                hide-details="auto"
                                :error="form.errors.has('IdCondicionPacienteCon')"
                                :error-messages="form.errors.get('IdCondicionPacienteCon')"
                            ></v-select>
                        </v-col>
                        <!-- Transportes -->
                        <v-col cols="12">
                            <v-select dense outlined multiple
                                :items="meta.tiposTransporte"
                                label="Tipo de Transporte"
                                v-model="form.Transportes"
                                hide-details="auto" clearable
                                :error="form.errors.has('Transportes')"
                                :error-messages="form.errors.get('Transportes')"
                            ></v-select>
                        </v-col>
                    </v-row>
                </v-col>

                <!-- Responsables -->
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- IdReferencia -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :items="meta.calificacionesReferencia"
                                :label="`N° de referencia  ${form.IdReferencia? '(ID: '+form.IdReferencia+')': ''}`"
                                v-model="form.NroReferencia"
                                hide-details="auto" clearable
                                :error="form.errors.has('NroReferencia')"
                                :error-messages="form.errors.get('NroReferencia')"
                                readonly
                                :loading="searchingReferencia"
                            >
                                <template #append>
                                    <v-icon v-if="!form.IdReferencia" @click="openBuscarReferencia()">mdi-magnify</v-icon>
                                    <v-icon v-else @click="removeReferencia()">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                        </v-col>
                        <!-- IdCalificacionReferencia -->
                        <v-col cols="12">
                            <v-select dense outlined clearable
                                :items="meta.calificacionesReferencia"
                                label="Calificación de la Referencia"
                                v-model="form.IdCalificacionReferencia"
                                hide-details="auto" clearable
                                :error="form.errors.has('IdCalificacionReferencia')"
                                :error-messages="form.errors.get('IdCalificacionReferencia')"
                            ></v-select>
                        </v-col>
                        <!-- CalificacionReferenciaComentario -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                :items="meta.CalificacionReferenciaComentario"
                                label="Comentario de la calificación"
                                v-model="form.CalificacionReferenciaComentario"
                                hide-details="auto" clearable
                                :error="form.errors.has('CalificacionReferenciaComentario')"
                                :error-messages="form.errors.get('CalificacionReferenciaComentario')"
                            ></v-textarea>
                        </v-col>
                        <!-- Responsable -->
                        <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="Responsable"
                                title="RESPONSABLE"
                            />
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarServicios ref="BuscarServicios" @click:select="handleBuscarServicios" />
        <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstab" />

        <ConsultaReferencia ref="ConsultaReferencia" can-select @click:select="handleConsultaReferencia" />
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
        searchingReferencia: { type: Boolean },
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
            return this.meta.especialidades
        },
    },

    methods: {
        removeReferencia(){
            this.form.IdReferencia = null
            this.form.NroReferencia = null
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
            // console.log('handleConsultaReferencia', data)
            this.form.IdReferencia = data.IdReferencia
            this.form.NroReferencia = data.NumeroReferencia
        },

        changeMotivo() {
            const motivo = this.meta.motivosReferencia.find(x => x.value === this.form.IdMotivoReferencia)

            if(motivo) {
                this.form.DetalleMotivo = motivo.text
            }
        },

        openBuscarEstab(context){
            this.contextBuscarEstab = context
            this.$refs.BuscarEstablecimiento.openForm()
        },

        handleBuscarEstab({item}) {
            this.form[`IdEstab${this.contextBuscarEstab}`] = item.IdEstablecimiento
            this.form[`DescEstab${this.contextBuscarEstab}`] = item.Nombre
            this.form[`IdServicio${this.contextBuscarEstab}`] = null
            this.form[`DescServicio${this.contextBuscarEstab}`] = null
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
