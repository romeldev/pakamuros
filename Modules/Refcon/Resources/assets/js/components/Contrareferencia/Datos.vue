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
                        <!-- CodigoTipoRegistro -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="meta.tiposRegistro"
                                label="Registro"
                                v-model="form.CodigoTipoRegistro"
                                hide-details="auto"
                                :error="form.errors.has('CodigoTipoRegistro')"
                                :error-messages="form.errors.get('CodigoTipoRegistro')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <!-- FechaRegistro -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha Registro"
                                v-model="form.FechaRegistro"
                                hide-details="auto"
                                :error="form.errors.has('FechaRegistro')"
                                :error-messages="form.errors.get('FechaRegistro')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <!-- CodigoUpssOrigen -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :label="`Servicio de origen ${form.CodigoUpssOrigen? `(${form.CodigoUpssOrigen})`: ''}`"
                                v-model="form.UpssOrigenDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoUpssOrigen')"
                                :error-messages="form.errors.get('CodigoUpssOrigen')"
                                :append-icon="!!form.CodigoIpressOrigen? 'mdi-magnify': null"
                                @click:append="openBuscarServicios('Origen')"
                                :disabled="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>

                        <!-- CodigoIpressDestino -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :label="`Estab. destino ${form.CodigoIpressDestino? `(${form.CodigoIpressDestino})`: ''}`"
                                v-model="form.IpressDestinoDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoIpressDestino')"
                                :error-messages="form.errors.get('CodigoIpressDestino')"
                                :disabled="readonly"
                                :clearable="clearable"
                                append-icon="mdi-magnify"
                                @click:append="openBuscarEstab('Destino')"
                            ></v-text-field>
                        </v-col>

                        <!-- CodigoUpssDestino -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :label="`Servicio de destino ${form.CodigoUpssDestino? `(${form.CodigoUpssDestino})`: ''}`"
                                v-model="form.UpssDestinoDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoUpssDestino')"
                                :error-messages="form.errors.get('CodigoUpssDestino')"
                                :append-icon="form.CodigoIpressDestino? 'mdi-magnify': null"
                                @click:append="openBuscarServicios('Destino')"
                                :disabled="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <!-- CodigoEspecialidad -->
                        <v-col cols="12">
                            <v-autocomplete dense outlined
                                :items="meta.especialidades"
                                label="Especialidad"
                                v-model="form.CodigoEspecialidad"
                                hide-details="auto"
                                :error="form.errors.has('CodigoEspecialidad')"
                                :error-messages="form.errors.get('CodigoEspecialidad')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-autocomplete>
                        </v-col>

                        <!-- CodigoCondicion -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="_condiciones"
                                label="Condición del Paciente"
                                v-model="form.CodigoCondicion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoCondicion')"
                                :error-messages="form.errors.get('CodigoCondicion')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-select>
                        </v-col>
                        <!-- Transportes -->
                        <v-col cols="12">
                            <v-select dense outlined multiple
                                :items="meta.transportes"
                                label="Tipo de Transporte"
                                v-model="form.Transportes"
                                hide-details="auto"
                                :error="form.errors.has('Transportes')"
                                :error-messages="form.errors.get('Transportes')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-select>
                        </v-col>
                    </v-row>
                </v-col>

                <!-- Responsables -->
                <v-col cols="12" sm="6">
                    <v-row>
                        <!-- IdReferenciaOrigen -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                :label="`N° de referencia  ${form.NroReferenciaOrigen? '(ID: '+form.IdReferenciaOrigen+')': ''}`"
                                v-model="form.NroReferenciaOrigen"
                                hide-details="auto"
                                :error="form.errors.has('NroReferenciaOrigen')"
                                :error-messages="form.errors.get('NroReferenciaOrigen')"
                                :readonly="readonly"
                                :loading="searchingReferencia"
                            >
                                <template #append v-if="!readonly">
                                    <v-icon v-if="!form.IdReferenciaOrigen" @click="openBuscarReferencia()">mdi-magnify</v-icon>
                                    <v-icon v-else @click="removeReferencia()" color="error">mdi-close</v-icon>
                                </template>
                            </v-text-field>
                        </v-col>
                        <!-- CodigoCalificacion -->
                        <v-col cols="12">
                            <v-select dense outlined clearable
                                :items="meta.calificaciones"
                                label="Calificación de la Referencia"
                                v-model="form.CodigoCalificacion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoCalificacion')"
                                :error-messages="form.errors.get('CodigoCalificacion')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-select>
                        </v-col>
                        <!-- CalificacionDescripcion -->
                        <v-col cols="12">
                            <v-textarea dense outlined rows="1"
                                :items="meta.calificaciones"
                                label="Comentario de la calificación"
                                v-model="form.CalificacionDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('CalificacionDescripcion')"
                                :error-messages="form.errors.get('CalificacionDescripcion')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-textarea>
                        </v-col>
                        <!-- Responsable -->
                        <v-col cols="12">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="Responsable"
                                title="RESPONSABLE"
                                :readonly="readonly"
                                :clearable="clearable"
                            />
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarServicios ref="BuscarServicios" @click:select="handleBuscarServicios" />
        <BuscarEstablecimiento ref="BuscarEstablecimiento" @click:select="handleBuscarEstab" />

        <ConsultaReferencia
            ref="ConsultaReferencia"
            can-select
            @click:select="handleConsultaReferencia"
        />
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
