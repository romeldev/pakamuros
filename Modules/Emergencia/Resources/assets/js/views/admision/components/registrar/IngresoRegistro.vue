<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- registro.tipo_servicio_id -->
                <v-col cols="6">
                    <v-select dense clearable
                        :items="servicioTipos"
                        item-value="IdTipoServicio"
                        item-text="Descripcion"
                        label="Tipo Servicio"
                        v-model="form.registro.tipo_servicio_id"
                        hide-details="auto"
                        :error="form.errors.has('registro.tipo_servicio_id')"
                        :error-messages="form.errors.get('registro.tipo_servicio_id')"
                    ></v-select>
                </v-col>
                <!-- registro.vias_adminsion_id -->
                <v-col cols="6">
                    <v-select dense
                        :items="origenTipos"
                        item-value="IdOrigenAtencion"
                        item-text="DescripcionLarga"
                        label="Origen"
                        v-model="form.registro.vias_adminsion_id"
                        hide-details="auto"
                        :error="form.errors.has('registro.vias_adminsion_id')"
                        :error-messages="form.errors.get('registro.vias_adminsion_id')"
                        @change="handleOrigen"
                    ></v-select>
                </v-col>

                <!-- registro.servicio_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Servicio"
                        v-model="form.registro.servicio_nombre"
                        hide-details="auto"
                        :error="form.errors.has('registro.servicio_id')"
                        :error-messages="form.errors.get('registro.servicio_id')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarServicio()"

                        :prepend-inner-icon="form.registro.servicio_codigo?'mdi-close': ''"
                        @click:prepend-inner="removeServicio()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- registro.servicio_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="S.Codigo"
                        v-model="form.registro.servicio_codigo"
                        hide-details="auto"
                        :error="form.errors.has('registro.servicio_codigo')"
                        :error-messages="form.errors.get('registro.servicio_codigo')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- registro.fecha -->
                <v-col cols="4">
                    <v-text-field dense
                        type="date"
                        label="Ingr.Fecha"
                        v-model="form.registro.fecha"
                        hide-details="auto"
                        :error="form.errors.has('registro.fecha')"
                        :error-messages="form.errors.get('registro.fecha')"
                    ></v-text-field>
                </v-col>
                <!-- registro.hora -->
                <v-col cols="4">
                    <v-text-field dense
                        type="time"
                        label="Ingr.Hora"
                        v-model="form.registro.hora"
                        hide-details="auto"
                        :error="form.errors.has('registro.hora')"
                        :error-messages="form.errors.get('registro.hora')"
                    ></v-text-field>
                </v-col>
                <!-- registro.tipo_gravedad_id -->
                <v-col cols="4">
                    <v-select dense
                        :items="gravedadOpciones"
                        item-value="IdTipoGravedad"
                        item-text="DESCRIPCION"
                        label="Gravedad"
                        v-model="form.registro.tipo_gravedad_id"
                        hide-details="auto"
                        :error="form.errors.has('registro.tipo_gravedad_id')"
                        :error-messages="form.errors.get('registro.tipo_gravedad_id')"
                    ></v-select>
                </v-col>

                <!-- registro.medico_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Medico"
                        v-model="form.registro.medico_nombre"
                        hide-details="auto"
                        :error="form.errors.has('registro.medico_id')"
                        :error-messages="form.errors.get('registro.medico_id')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarMedico()"
                        readonly
                        :prepend-inner-icon="form.registro.medico_id?'mdi-close': ''"
                        @click:prepend-inner="removeMedico()"
                    >
                    </v-text-field>
                </v-col>
                <!-- registro.medico_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.registro.medico_codigo"
                        hide-details="auto"
                        :error="form.errors.has('registro.medico_codigo')"
                        :error-messages="form.errors.get('registro.medico_codigo')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- registro.edad -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Edad"
                        v-model="form.registro.edad"
                        hide-details="auto"
                        :error="form.errors.has('registro.edad')"
                        :error-messages="form.errors.get('registro.edad')"
                    ></v-text-field>
                </v-col>

                <!-- registro.edad_tipo_id -->
                <v-col cols="4">
                    <v-select dense
                        label="Edad Tipo"
                        v-model="form.registro.edad_tipo_id"
                        hide-details="auto"
                        :error="form.errors.has('registro.edad_tipo_id')"
                        :error-messages="form.errors.get('registro.edad_tipo_id')"
                    ></v-select>
                </v-col>

                <!-- registro.recien_nacido -->
                <v-col cols="4">
                    <v-checkbox dense
                        label="¿Recien nacido?"
                        v-model="form.registro.recien_nacido"
                        hide-details="auto"
                        :error="form.errors.has('registro.recien_nacido')"
                        :error-messages="form.errors.get('registro.recien_nacido')"
                    ></v-checkbox>
                </v-col>

                <!-- registro.ingreso_cama_id -->
                <v-col cols="12">
                    <v-text-field dense
                        label="Cama"
                        v-model="form.registro.ingreso_cama_codigo"
                        hide-details="auto"
                        :error="form.errors.has('registro.ingreso_cama_id')"
                        :error-messages="form.errors.get('registro.ingreso_cama_id')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarCama()"
                        readonly
                        :prepend-inner-icon="form.registro.ingreso_cama_id?'mdi-close': ''"
                        @click:prepend-inner="removeCama()"
                    >
                    </v-text-field>
                </v-col>

                <!-- registro.como_llego -->
                <v-col cols="6">
                    <v-select dense
                        :items="comoLlegoOpciones"
                        label="Como LLegó"
                        v-model="form.registro.como_llego"
                        hide-details="auto"
                        :error="form.errors.has('registro.como_llego')"
                        :error-messages="form.errors.get('registro.como_llego')"
                    ></v-select>
                </v-col>
                <!-- registro.tipo_atencion -->
                <v-col cols="6">
                    <v-select dense
                        :items="tipoAtencionOpciones"
                        label="Tipo Atención"
                        v-model="form.registro.tipo_atencion"
                        hide-details="auto"
                        :error="form.errors.has('registro.tipo_atencion')"
                        :error-messages="form.errors.get('registro.tipo_atencion')"
                    ></v-select>
                </v-col>
                <!-- registro.estado_llego -->
                <v-col cols="6">
                    <v-select dense
                        :items="estadoOpciones"
                        label="registro.estado_llego"
                        v-model="form.registro.estado_llego"
                        hide-details="auto"
                        :error="form.errors.has('registro.estado_llego')"
                        :error-messages="form.errors.get('registro.estado_llego')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>

        <BuscarMedico ref="buscarMedico" @selected="handleBuscarMedico" />
        <BuscarServicio ref="buscarServicio" @selected="handleBuscarServicio" />
        <BuscarCama ref="buscarCama" @selected="handleBuscarCama" />
    </v-card>
</template>

<script>
export default {
    props: {
        form: { type: Object },
        servicioTipos: { type: Array, default: () => [] },
        origenTipos: { type: Array, default: () => [] },
        gravedadOpciones: { type: Array, default: () => [] },
    },

    data() {
        return {
            comoLlegoOpciones: [
                { value: 1, text: 'Caminando' },
                { value: 2, text: 'Silla de Ruedas' },
                { value: 3, text: 'Camilla' },
                { value: 4, text: 'Otros' },
            ],

            tipoAtencionOpciones: [
                { value: 'Emergencia', text: 'Emergencia' },
                { value: 'Urgencia', text: 'Urgencia' },
            ],

            estadoOpciones: [
                { value: 1, text: 'Despierto' },
                { value: 2, text: 'Etílico' },
                { value: 3, text: 'Inconciente' },
            ],
        }
    },

    mounted() {

        
    },

    methods: {
        openBuscarCama() {
            let servicioTipoId = '2'
            let servicioId = this.form.registro.servicio_id
            this.$refs.buscarCama.openForm(servicioTipoId, servicioId)
        },
        handleBuscarCama(cama) {

            if(cama.Estado=='Ocupada') {
                this.$toast('warning', 'La cama no esta disponible');
            }else {
                this.form.registro.ingreso_cama_id = cama.IdCama
                this.form.registro.ingreso_cama_codigo = cama.Codigo
                this.$refs.buscarCama.closeForm()
            }
        },
        removeCama() {
            this.form.registro.ingreso_cama_id = null
            this.form.registro.ingreso_cama_codigo = null
        },


        handleOrigen() {
            if(['21', '22'].includes(this.form.registro.vias_adminsion_id)) {
                if(this.form.referencia_tipo==null) {
                    this.form.referencia_tipo = '1'
                }
            }else {
                this.form.referencia_tipo = null
            }
        },

        removeMedico() {
            this.form.registro.medico_id = null
            this.form.registro.medico_codigo = null
            this.form.registro.medico_nombre = null
        },

        removeServicio() {
            this.form.registro.servicio_id = null
            this.form.registro.servicio_codigo = null
            this.form.registro.servicio_nombre = null
        },

        openBuscarServicio() {
            this.$refs.buscarServicio.openForm('2')
        },

        openBuscarMedico() {
            this.$refs.buscarMedico.openForm('38')
        },

        handleBuscarMedico(item) {
            this.$refs.buscarMedico.closeForm()
            this.form.registro.medico_id = item.IdMedico
            this.form.registro.medico_nombre = `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.Nombres}`
            this.form.registro.medico_codigo = item.CodigoPlanilla
        },

        handleBuscarServicio(item) {
            this.$refs.buscarServicio.closeForm()
            this.form.registro.servicio_id = item.IdServicio
            this.form.registro.servicio_codigo = item.Codigo
            this.form.registro.servicio_nombre = item.Nombre
        }
    }
}
</script>

<style>

</style>