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
                    </v-row>
                </v-col>

                <!-- Responsables -->
                <v-col cols="12" sm="6">
                    <v-row>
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
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarServicios ref="BuscarServicios" @click:select="handleBuscarServicios" />
        <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstab" />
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
    },

    methods: {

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