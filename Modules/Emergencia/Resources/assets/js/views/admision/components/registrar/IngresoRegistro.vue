<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- registro.IdTipoServicio -->
                <v-col cols="6">
                    <v-select dense clearable
                        :items="servicioTipos"
                        item-value="IdTipoServicio"
                        item-text="Descripcion"
                        label="Tipo Servicio"
                        v-model="form.registro.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdTipoServicio')"
                        :error-messages="form.errors.get('registro.IdTipoServicio')"
                    ></v-select>
                </v-col>
                <!-- registro.IdOrigenAtencion -->
                <v-col cols="6">
                    <v-select dense
                        :items="origenTipos"
                        item-value="IdOrigenAtencion"
                        item-text="DescripcionLarga"
                        label="Origen"
                        v-model="form.registro.IdOrigenAtencion"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdOrigenAtencion')"
                        :error-messages="form.errors.get('registro.IdOrigenAtencion')"
                        @change="handleOrigen"
                    ></v-select>
                </v-col>

                <!-- registro.NombreServicioIngreso(IdServicioIngreso) -->
                <v-col cols="8">
                    <v-text-field dense
                        :label="`Servicio ${form.registro.IdServicioIngreso||''}`"
                        v-model="form.registro.NombreServicioIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdServicioIngreso')"
                        :error-messages="form.errors.get('registro.IdServicioIngreso')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarServicio()"

                        :prepend-inner-icon="form.registro.CodigoServicioIngreso?'mdi-close': ''"
                        @click:prepend-inner="removeServicio()"
                        readonly
                    ></v-text-field>
                </v-col>
                <!-- registro.CodigoServicioIngreso -->
                <v-col cols="4">
                    <v-text-field dense
                        label="S.Codigo"
                        v-model="form.registro.CodigoServicioIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.CodigoServicioIngreso')"
                        :error-messages="form.errors.get('registro.CodigoServicioIngreso')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- registro.FechaIngreso -->
                <v-col cols="4">
                    <v-text-field dense
                        type="date"
                        label="Ingr.Fecha"
                        v-model="form.registro.FechaIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.FechaIngreso')"
                        :error-messages="form.errors.get('registro.FechaIngreso')"
                    ></v-text-field>
                </v-col>
                <!-- registro.HoraIngreso -->
                <v-col cols="4">
                    <v-text-field dense
                        type="time"
                        label="Ingr.Hora"
                        v-model="form.registro.HoraIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.HoraIngreso')"
                        :error-messages="form.errors.get('registro.HoraIngreso')"
                    ></v-text-field>
                </v-col>
                <!-- registro.IdTipoGravedad -->
                <v-col cols="4">
                    <v-select dense
                        :items="gravedadOpciones"
                        item-value="IdTipoGravedad"
                        item-text="DESCRIPCION"
                        label="Gravedad"
                        v-model="form.registro.IdTipoGravedad"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdTipoGravedad')"
                        :error-messages="form.errors.get('registro.IdTipoGravedad')"
                    ></v-select>
                </v-col>

                <!-- registro.NombreMedicoIngreso (IdMedicoIngreso) -->
                <v-col cols="8">
                    <v-text-field dense
                        label="Medico"
                        v-model="form.registro.NombreMedicoIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdMedicoIngreso')"
                        :error-messages="form.errors.get('registro.IdMedicoIngreso')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarMedico()"
                        readonly
                        :prepend-inner-icon="form.registro.IdMedicoIngreso?'mdi-close': ''"
                        @click:prepend-inner="removeMedico()"
                    >
                    </v-text-field>
                </v-col>
                <!-- registro.CodigoMedicoIngreso -->
                <v-col cols="4">
                    <v-text-field dense
                        label="M.Codigo"
                        v-model="form.registro.CodigoMedicoIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.CodigoMedicoIngreso')"
                        :error-messages="form.errors.get('registro.CodigoMedicoIngreso')"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- registro.Edad -->
                <v-col cols="4">
                    <v-text-field dense
                        label="Edad"
                        v-model="form.registro.Edad"
                        hide-details="auto"
                        :error="form.errors.has('registro.Edad')"
                        :error-messages="form.errors.get('registro.Edad')"
                    ></v-text-field>
                </v-col>

                <!-- registro.IdTipoEdad -->
                <v-col cols="4">
                    <v-select dense
                        :items="edadTipos"
                        item-value="IdTipoEdad"
                        item-text="DescripcionLarga"
                        label="Edad Tipo"
                        v-model="form.registro.IdTipoEdad"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdTipoEdad')"
                        :error-messages="form.errors.get('registro.IdTipoEdad')"
                    ></v-select>
                </v-col>

                <!-- registro.RecienNacido -->
                <v-col cols="4">
                    <v-checkbox dense
                        label="¿Recien nacido?"
                        v-model="form.registro.RecienNacido"
                        hide-details="auto"
                        :error="form.errors.has('registro.RecienNacido')"
                        :error-messages="form.errors.get('registro.RecienNacido')"
                    ></v-checkbox>
                </v-col>

                <!-- registro.IdCamaIngreso -->
                <v-col cols="12">
                    <v-text-field dense
                        label="Cama"
                        v-model="form.registro.CodigoCamaIngreso"
                        hide-details="auto"
                        :error="form.errors.has('registro.IdCamaIngreso')"
                        :error-messages="form.errors.get('registro.IdCamaIngreso')"
                        append-icon="mdi-magnify"
                        @click:append="openBuscarCama()"
                        readonly
                        :prepend-inner-icon="form.registro.IdCamaIngreso?'mdi-close': ''"
                        @click:prepend-inner="removeCama()"
                    >
                    </v-text-field>
                </v-col>

                <!-- registro.ComoLLego -->
                <v-col cols="6">
                    <v-select dense
                        :items="comoLlegoOpciones"
                        label="Como LLegó"
                        v-model="form.registro.ComoLLego"
                        hide-details="auto"
                        :error="form.errors.has('registro.ComoLLego')"
                        :error-messages="form.errors.get('registro.ComoLLego')"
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
                <!-- registro.EstadoLLego -->
                <v-col cols="6">
                    <v-select dense
                        :items="estadoOpciones"
                        label="registro.EstadoLLego"
                        v-model="form.registro.EstadoLLego"
                        hide-details="auto"
                        :error="form.errors.has('registro.EstadoLLego')"
                        :error-messages="form.errors.get('registro.EstadoLLego')"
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
        edadTipos: { type: Array, default: () => [] },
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
            let servicioId = this.form.registro.IdServicioIngreso
            this.$refs.buscarCama.openForm(servicioTipoId, servicioId)
        },
        handleBuscarCama(cama) {

            if(cama.Estado=='Ocupada') {
                this.$toast('warning', 'La cama no esta disponible');
            }else {
                this.form.registro.IdCamaIngreso = cama.IdCama
                this.form.registro.CodigoCamaIngreso = cama.Codigo
                this.$refs.buscarCama.closeForm()
            }
        },
        removeCama() {
            this.form.registro.IdCamaIngreso = null
            this.form.registro.CodigoCamaIngreso = null
        },


        handleOrigen() {
            if(['21', '22'].includes(this.form.registro.IdOrigenAtencion)) {
                if(this.form.referencia_tipo==null) {
                    this.form.referencia_tipo = '1'
                }
            }else {
                this.form.referencia_tipo = null
            }
        },

        removeMedico() {
            this.form.registro.IdMedicoIngreso = null
            this.form.registro.CodigoMedicoIngreso = null
            this.form.registro.NombreMedicoIngreso = null
        },

        removeServicio() {
            this.form.registro.IdServicioIngreso = null
            this.form.registro.CodigoServicioIngreso = null
            this.form.registro.NombreServicioIngreso = null
        },

        openBuscarServicio() {
            this.$refs.buscarServicio.openForm(this.form.registro.IdTipoServicio)
        },

        openBuscarMedico() {
            // const servicioId = '38'
            this.$refs.buscarMedico.openForm(this.form.registro.IdEspecialidad)
        },

        handleBuscarMedico(item) {
            this.$refs.buscarMedico.closeForm()
            this.form.registro.IdMedicoIngreso = item.IdMedico
            this.form.registro.NombreMedicoIngreso = `${item.ApellidoPaterno} ${item.ApellidoMaterno} ${item.Nombres}`
            this.form.registro.CodigoMedicoIngreso = item.CodigoPlanilla
        },

        async handleBuscarServicio(item) {
            // console.log('handleBuscarServicio', item)
            this.$refs.buscarServicio.closeForm()
            this.form.registro.IdServicioIngreso = item.IdServicio
            this.form.registro.CodigoServicioIngreso = item.Codigo
            this.form.registro.NombreServicioIngreso = item.Nombre

            //consultar servicio
            try {
                const params = {
                    service: 'getServicioPorId',
                    IdServicio: item.IdServicio,
                }
                const {data} = await axios.get('/common', {params})
                this.form.registro.IdEspecialidad = data.servicio.IdEspecialidad
                this.form.registro.IdProductoServicio = data.servicio.IdProducto
            } catch (error) {
                this.form.registro.IdEspecialidad = null
                this.form.registro.IdProductoServicio = null
                this.$toast('error', 'No se pudo cargar datos del servicio para obtener la especialidad')
            }
        }
    }
}
</script>

<style>

</style>
