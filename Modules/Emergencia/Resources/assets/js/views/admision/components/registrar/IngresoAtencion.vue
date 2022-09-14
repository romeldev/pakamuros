<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- tipo_servicio -->
                <v-col cols="6">
                    <v-select dense
                        :items="servicioTipos"
                        item-value="IdTipoServicio"
                        item-text="Descripcion"
                        label="Tipo Servicio"
                        v-model="form.tipo_servicio"
                        hide-details="auto"
                        :error="form.errors.has('tipo_servicio')"
                        :error-message="form.errors.get('tipo_servicio')"
                    ></v-select>
                </v-col>
                <!-- origen -->
                <v-col cols="6">
                    <v-select dense
                        :items="origenTipos"
                        item-value="IdOrigenAtencion"
                        item-text="DescripcionLarga"
                        label="Origen"
                        v-model="form.origen"
                        hide-details="auto"
                        :error="form.errors.has('origen')"
                        :error-message="form.errors.get('origen')"
                        @change="handleOrigen"
                    ></v-select>
                </v-col>

                <!-- ingreso_servicio_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Servicio"
                        v-model="form.ingreso_servicio_nombre"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_servicio_nombre')"
                        :error-message="form.errors.get('ingreso_servicio_nombre')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarServicio()"

                        :prepend-inner-icon="form.ingreso_servicio_codigo?'mdi-close': ''"
                        @click:prepend-inner="removeServicio()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- ingreso_servicio_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="S.Codigo"
                        v-model="form.ingreso_servicio_codigo"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_servicio_codigo')"
                        :error-message="form.errors.get('ingreso_servicio_codigo')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- ingreso_fecha -->
                <v-col cols="4">
                    <v-text-field dense
                        type="date"
                        label="Ingr.Fecha"
                        v-model="form.ingreso_fecha"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_fecha')"
                        :error-message="form.errors.get('ingreso_fecha')"
                    ></v-text-field>
                </v-col>
                <!-- ingreso_hora -->
                <v-col cols="4">
                    <v-text-field dense
                        type="time"
                        label="Ingr.Hora"
                        v-model="form.ingreso_hora"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_hora')"
                        :error-message="form.errors.get('ingreso_hora')"
                    ></v-text-field>
                </v-col>
                <!-- gravedad -->
                <v-col cols="4">
                    <v-select dense
                        :items="gravedadOpciones"
                        item-value="IdTipoGravedad"
                        item-text="DESCRIPCION"
                        label="Gravedad"
                        v-model="form.gravedad"
                        hide-details="auto"
                        :error="form.errors.has('gravedad')"
                        :error-message="form.errors.get('gravedad')"
                    ></v-select>
                </v-col>

                <!-- ingreso_medico_nombre -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Medico"
                        v-model="form.ingreso_medico_nombre"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_medico_nombre')"
                        :error-message="form.errors.get('ingreso_medico_nombre')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarMedico()"
                        readonly
                        :prepend-inner-icon="form.ingreso_medico_codigo?'mdi-close': ''"
                        @click:prepend-inner="removeMedico()"
                    >
                    </v-text-field>
                </v-col>
                <!-- ingreso_medico_codigo -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.ingreso_medico_codigo"
                        hide-details="auto"
                        :error="form.errors.has('ingreso_medico_codigo')"
                        :error-message="form.errors.get('ingreso_medico_codigo')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- edad -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Edad"
                        v-model="form.edad"
                        hide-details="auto"
                        :error="form.errors.has('edad')"
                        :error-message="form.errors.get('edad')"
                    ></v-text-field>
                </v-col>

                <!-- edad_medida -->
                <v-col cols="4">
                    <v-text-field dense
                        label="E.Medida"
                        v-model="form.edad_medida"
                        hide-details="auto"
                        :error="form.errors.has('edad_medida')"
                        :error-message="form.errors.get('edad_medida')"
                    ></v-text-field>
                </v-col>

                <!-- recien_nacido -->
                <v-col cols="4">
                    <v-checkbox dense
                        label="¿Recien nacido?"
                        v-model="form.recien_nacido"
                        hide-details="auto"
                        :error="form.errors.has('recien_nacido')"
                        :error-message="form.errors.get('recien_nacido')"
                    ></v-checkbox>
                </v-col>

                <!-- como_llego -->
                <v-col cols="6">
                    <v-select dense
                        :items="comoLlegoOpciones"
                        label="Como LLegó"
                        v-model="form.como_llego"
                        hide-details="auto"
                        :error="form.errors.has('como_llego')"
                        :error-message="form.errors.get('como_llego')"
                    ></v-select>
                </v-col>
                <!-- tipo_atencion -->
                <v-col cols="6">
                    <v-select dense
                        :items="tipoAtencionOpciones"
                        label="Tipo Atención"
                        v-model="form.tipo_atencion"
                        hide-details="auto"
                        :error="form.errors.has('tipo_atencion')"
                        :error-message="form.errors.get('tipo_atencion')"
                    ></v-select>
                </v-col>
                <!-- estado -->
                <v-col cols="6">
                    <v-select dense
                        :items="estadoOpciones"
                        label="estado"
                        v-model="form.estado"
                        hide-details="auto"
                        :error="form.errors.has('estado')"
                        :error-message="form.errors.get('estado')"
                    ></v-select>
                </v-col>
            </v-row>
        </v-card-text>

        <BuscarMedico ref="buscarMedico" @selected="handleBuscarMedico" />
        <BuscarServicio ref="buscarServicio" @selected="handleBuscarServicio" />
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
                { value: 'Caminando', text: 'Caminando' },
                { value: 'Silla de Ruedas', text: 'Silla de Ruedas' },
                { value: 'Camilla', text: 'Camilla' },
                { value: 'Otros', text: 'Otros' },
            ],

            tipoAtencionOpciones: [
                { value: 'Emergencia', text: 'Caminando' },
                { value: 'Urgencia', text: 'Urgencia' },
            ],

            estadoOpciones: [
                { value: 'Despierto', text: 'Despierto' },
                { value: 'Etílico', text: 'Etílico' },
                { value: 'Inconciente', text: 'Inconciente' },
            ],
        }
    },

    mounted() {
        console.log(this.servicioTipos)
    },

    methods: {

        handleOrigen() {
            if(['21', '22'].includes(this.form.origen)) {
                if(this.form.referencia_tipo==null) {
                    this.form.referencia_tipo = '1'
                }
            }else {
                this.form.referencia_tipo = null
            }
        },

        removeMedico() {
            this.form.ingreso_medico_codigo = null
            this.form.ingreso_medico_nombre = null
        },

        removeServicio() {
            this.form.ingreso_servicio_codigo = null
            this.form.ingreso_servicio_nombre = null
        },

        openBuscarServicio() {
            this.$refs.buscarServicio.openForm('2')
        },

        openBuscarMedico() {
            this.$refs.buscarMedico.openForm('38')
        },

        handleBuscarMedico(item) {
            this.$refs.buscarMedico.closeForm()
            this.form.ingreso_medico_nombre = `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.Nombres}`
            this.form.ingreso_medico_codigo = item.CodigoPlanilla
        },

        handleBuscarServicio(item) {
            this.$refs.buscarServicio.closeForm()
            this.form.ingreso_servicio_codigo = item.Codigo
            this.form.ingreso_servicio_nombre = item.Nombre
        }
    }
}
</script>

<style>

</style>