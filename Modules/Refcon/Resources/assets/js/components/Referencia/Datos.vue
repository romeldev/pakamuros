<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <b>DATOS DE LA REFERENCIA</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Datos -->
                <v-col cols="12" sm="12">
                    <v-row>
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposServicio"
                                label="Tipo Servicio"
                                v-model="form.TipoServicio"
                                hide-details="auto"
                                :error="form.errors.has('TipoServicio')"
                                :error-messages="form.errors.get('TipoServicio')"
                                :readonly="readonly"
                                @change="changeTipoServicio"
                            ></v-select>
                        </v-col>
                        <!-- IdTipoRegistro -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="meta.tiposRegistro"
                                label="Registro"
                                v-model="form.CodigoTipoRegistro"
                                hide-details="auto"
                                :error="form.errors.has('IdTipoRegistro')"
                                :error-messages="form.errors.get('IdTipoRegistro')"
                                disabled
                            ></v-select>
                        </v-col>
                        <!-- FechaRegistro -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                type="datetime-local"
                                label="Fecha y hora"
                                v-model="form.FechaRegistro"
                                hide-details="auto"
                                :error="form.errors.has('FechaRegistro')"
                                :error-messages="form.errors.get('FechaRegistro')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>
                        <!-- IdServicioOrigen -->
                        <v-col cols="12" sm="6">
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

                        <!-- IdEstabDestino -->
                        <v-col cols="12" sm="6">
                            <v-text-field dense outlined
                                :label="`Estab. destino ${form.CodigoIpressDestino? `(${form.CodigoIpressDestino})`: ''}`"
                                v-model="form.IpressDestinoDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoIpressDestino')"
                                :error-messages="form.errors.get('CodigoIpressDestino')"
                                append-icon="mdi-magnify"
                                @click:append="openBuscarEstab('Destino')"
                                :disabled="readonly"
                                :clearable="clearable"
                            ></v-text-field>
                        </v-col>

                        <!-- CodigoUpssDestino -->
                        <v-col cols="12" sm="6">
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
                                readonly
                            ></v-text-field>
                        </v-col>
                        <!-- IdEspecialidad -->
                        <v-col cols="12" sm="6">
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
                        <!-- IdMotivoReferencia -->
                        <v-col cols="12" sm="6">
                            <v-autocomplete dense outlined
                                :items="meta.motivos"
                                label="Motivo de Referencia"
                                v-model="form.CodigoMotivo"
                                hide-details="auto"
                                :error="form.errors.has('CodigoMotivo')"
                                :error-messages="form.errors.get('CodigoMotivo')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-autocomplete>
                        </v-col>
                        <!-- DetalleMotivo -->
                        <v-col cols="12" sm="6">
                            <v-textarea dense outlined rows="1"
                                label="Detalle del motivo"
                                v-model="form.MotivoDescripcion"
                                hide-details="auto"
                                :error="form.errors.has('MotivoDescripcion')"
                                :error-messages="form.errors.get('MotivoDescripcion')"
                                :readonly="readonly"
                                :clearable="clearable"
                            ></v-textarea>
                        </v-col>
                        <!-- IdCondicionPaciente -->
                        <v-col cols="12" sm="6">
                            <v-select dense outlined
                                :items="_condiciones"
                                label="Condición del Paciente"
                                v-model="form.CodigoCondicion"
                                hide-details="auto"
                                :error="form.errors.has('CodigoCondicion')"
                                :error-messages="form.errors.get('CodigoCondicion')"
                                :readonly="readonly"
                            ></v-select>
                        </v-col>
                        <!-- Transportes -->
                        <v-col cols="12" sm="6">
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
                <v-col cols="12" sm="12">
                    <v-row>
                        <!-- ResponsableReferencia -->
                        <v-col cols="12" sm="12" md="6">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableSolicitud"
                                title="RESPONSABLE DE LA REFERENCIA"
                                :readonly="readonly"
                                :clearable="clearable"
                            />
                        </v-col>
                        <!-- ResponsableEstab -->
                        <v-col cols="12" sm="12" md="6">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableEstablecimiento"
                                title="PERSONAL DEL ESTABLECIMIENTO"
                                :readonly="readonly"
                                :clearable="clearable"
                            />
                        </v-col>
                        <!-- TUTOR -->
                        <v-col cols="12" sm="12" md="6" v-if="esMenorEdad">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableTutor"
                                title="TUTOR"
                                :readonly="readonly"
                                :clearable="clearable"
                            />
                        </v-col>
                        <!-- ResponsableAcompania -->
                        <v-col cols="12" sm="12" md="6">
                            <Responsable
                                :form="form"
                                :meta="meta"
                                formKey="ResponsableAcompania"
                                title="PERSONAL QUE ACOMPAÑA"
                                :readonly="readonly"
                                :clearable="clearable"
                            />
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
        <BuscarServicios ref="BuscarServicios" :TipoServicio="form.TipoServicio" @click:select="handleBuscarServicios" />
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
        readonly: { type: Boolean, default: false },
        clearable: { type: Boolean, default: false },
    },

    data() {
        return {
            loadingPaciente: null,
            contextBuscarEstab: null,
            contextBuscarServicio: null,
            contextBuscarDistrito: null,


        }
    },

    /*watch:{
        'form.UpssDestinoDescripcion'(newVal){
            if (!newVal) {
                this.form.CodigoUpssDestino = null
            }
            
        }
    },*/

    computed: {

        _condiciones() {
            return this.meta.condiciones.filter(x => x.Tipo === 'R')
        },

        _tiposDocumento() {
            return this.meta.tiposDocumento.map(x => {
                return {
                    value: x.value,
                    text: `${x.value} - ${x.text}`
                }
            })
        },

        esMenorEdad() {
            const hoy = new Date();
            const nacimiento = new Date(this.form.Paciente.FechaNacimiento);

            const edad = hoy.getFullYear() - nacimiento.getFullYear();
            const mes = hoy.getMonth() - nacimiento.getMonth();
            const dia = hoy.getDate() - nacimiento.getDate();
            if (mes < 0 || (mes === 0 && dia < 0)) {
                return edad - 1 < 18;
            }

            return edad < 18;
        }

    },

    methods: {

        openBuscarEstab(context){
            this.contextBuscarEstab = context
            this.$refs.BuscarEstablecimiento.openForm()
        },

        handleBuscarEstab({item}) {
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
            this.form[`CodigoUpss${this.contextBuscarServicio}`] = item.codUps
            this.form[`Upss${this.contextBuscarServicio}Descripcion`] = item.descripcion
        },

        changeTipoServicio(){
            this.form.CodigoUpssOrigen = null
            this.form.UpssOrigenDescripcion = null

            this.form.CodigoUpssDestino = null
            this.form.UpssDestinoDescripcion = null

            this.form.CodigoEspecialidad = null
        }
    }
}
</script>

<style scoped>
    .custom-label >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>