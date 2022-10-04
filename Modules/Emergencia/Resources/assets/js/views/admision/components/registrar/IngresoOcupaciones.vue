<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- MedicoOrdena -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Medico Ordena"
                        :value="nombreMedicoOrdena"
                        hide-details="auto"
                        append-icon="mdi-magnify"
                        :error="form2.errors.has('IdMedicoOrdena')"
                        :error-messages="form2.errors.get('IdMedicoOrdena')"
                        @click:append="openBuscarMedico(false)"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- ServicioRecepcion -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Servicio Recibe"
                        v-model="nombreServicioRecepcion"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="form2.errors.has('IdServicioRecepcion')"
                        :error-messages="form2.errors.get('IdServicioRecepcion')"
                        @click:append="openBuscarServicioRecepcion()"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- MedicoRecepcion -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        label="Medico Recibe"
                        :value="nombreMedicoRecepcion"
                        hide-details="auto"
                        append-icon="mdi-magnify"
                        :error="form2.errors.has('IdMedicoRecepcion')"
                        :error-messages="form2.errors.get('IdMedicoRecepcion')"
                        @click:append="openBuscarMedico(true)"
                        readonly
                    ></v-text-field>
                </v-col>

                <!-- Cama -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        :items="camasRecepcion"
                        label="Nro Cama"
                        :value="form2.CamaRecepcion? form2.CamaRecepcion.Codigo: ''"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="form2.errors.has('IdCamaRecepcion')"
                        :error-messages="form2.errors.get('IdCamaRecepcion')"
                        @click:append="openBuscarCama()"
                        readonly
                        :disabled="!requiereCama" 
                    ></v-text-field>
                </v-col>

                <!-- FechaHoraRecepcion -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        type="datetime-local"
                        label="FH.Recepcion"
                        v-model="form2.FechaHoraRecepcion"
                        hide-details="auto"
                        :error="form2.errors.has('FechaHoraRecepcion')"
                        :error-messages="form2.errors.get('FechaHoraRecepcion')"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" class="text-right">
                    <v-btn outlined small title="Agregar"
                        @click="clearForm()"
                    >
                        <v-icon left>mdi-broom</v-icon>
                        Limiar
                    </v-btn>

                    <v-btn color="primary" small title="Agregar"
                        :loading="validating"
                        @click="addTransferencia()"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Agregar
                    </v-btn>
                </v-col>

                <!-- form.ocupaciones -->
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="form.ocupaciones"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                    >
                        <template v-slot:[`item.FechaOcupacion`]="{ item }" >
                            {{ item.FechaOcupacion | moment('DD/MM/YYYY') }} {{ item.HoraOcupacion }}
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-btn icon @click="removeTransf(item, index)" title="Quitar">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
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
    },

    data() {
        return {
            validating: false,

            headers: [
                { text: 'F.Transf', value: 'FechaOcupacion' },
                { text: 'N° Cama', value: 'CodigoCama' },
                { text: 'Servicio', value: 'CodigoServicio' },
                { text: 'Nombre', value: 'NombreServicio' },
                { text: 'Medico Ordena', value: 'NombreMedico' },
                { text: 'Medico Recibe', value: 'NombreMedicoOrdena' },
                { text: '', value: 'actions' },
            ],

            medicosOrigen: [],
            medicosRecepcion: [],
            serviciosRecepcion: [],
            camasRecepcion: [],

            form2: new Form({
                MedicoOrdena: null,
                ServicioRecepcion: null,
                MedicoRecepcion: null,
                CamaRecepcion: null,
                FechaHoraRecepcion: null,
            }),

            errors: [],

            busarMedicoRecepcion: false,
        }
    },

    mounted() {
        this.clearForm()
    },

    computed: {
        _ocupaciones() {
            return this.form.ocupaciones || []
        },

        nombreMedicoOrdena() {
            const medico = this.form2.MedicoOrdena
            if(medico){
                return [medico.CodigoPlanilla, "-", medico.ApellidoPaterno, medico.ApellidoMaterno, medico.Nombres].join(" ")
            }else{
                return null
            }
        },

        nombreMedicoRecepcion() {
            const medico = this.form2.MedicoRecepcion
            if(medico){
                return [medico.CodigoPlanilla, "-", medico.ApellidoPaterno, medico.ApellidoMaterno, medico.Nombres].join(" ")
            }else{
                return null
            }
        },

        nombreServicioRecepcion() {
            const servicio = this.form2.ServicioRecepcion
            if(servicio){
                return [servicio.Codigo, "-", servicio.Nombre].join(" ")
            }else{
                return null
            }
        },

        requiereCama() {
            const servicio = this.form2.ServicioRecepcion
            return servicio? (servicio.EsObservacionEmergencia == '1'): false

        }
    },

    methods: {

        clearForm() {
            this.form2.reset()
            this.form2.clear()
            this.form2.FechaHoraRecepcion = this.$moment().format('YYYY-MM-DDTHH:mm')
        },

        removeTransf(item, index) {
            this.form.ocupaciones.splice(index, 1)
        },

        openBuscarMedico(busarMedicoRecepcion=false) {
            this.busarMedicoRecepcion = busarMedicoRecepcion
            if(this.busarMedicoRecepcion){
                if( !this.form2.ServicioRecepcion ){
                    this.$toast('warning', 'Seleccione el servicio que recibe')
                    return
                }
                this.$refs.buscarMedico.openForm(this.form2.ServicioRecepcion.IdEspecialidad)
            }else {
                const IdEspecialidadEgreso = 38; //formularion general
                this.$refs.buscarMedico.openForm(IdEspecialidadEgreso)
            }
        },

        openBuscarServicioRecepcion() {
            const IdTipoServicio = 2;
            this.$refs.buscarServicio.openForm(IdTipoServicio)
        },

        openBuscarCama() {
            const IdTipoServicio = 2; //form principal
            if( !this.form2.ServicioRecepcion ){
                this.$toast('warning', 'Seleccione el servicio de recepcion')
                return
            }
            this.$refs.buscarCama.openForm(IdTipoServicio, this.form2.ServicioRecepcion.IdServicio)
        },

        handleBuscarMedico(medico){
            if(this.busarMedicoRecepcion){
                this.form2.MedicoRecepcion = medico
            }else {
                this.form2.MedicoOrdena = medico
            }
            this.$refs.buscarMedico.closeForm()
        },

        handleBuscarServicio(servicio){
            this.form2.MedicoRecepcion = null
            this.form2.CamaRecepcion = null
            this.form2.ServicioRecepcion = servicio
            this.$refs.buscarServicio.closeForm()
        },

        handleBuscarCama(cama) {
            console.log('handleBuscarCama', cama)
            if(cama.IdEstadoCama!=1){
                this.$toast('warning', 'La cama esta ocupada')
                return
            }

            this.form2.CamaRecepcion = cama
            this.$refs.buscarCama.closeForm()
        },

        async addTransferencia() {
            const validate = await this.validateAgregarTransferencia();
            if(validate) {
                this.form.ocupaciones.unshift({
                    // FechaTransferencia: this.$moment(this.form2.FechaRecepcion).format('YYYY-MM-DD hh:mm'),
                    // IdMedicoOrdena: this.form2.MedicoOrdena.IdMedico,
                    // NombreMedicoOrdena: [ this.form2.MedicoOrdena.ApellidoPaterno, this.form2.MedicoOrdena.ApellidoMaterno, this.form2.MedicoOrdena.Nombres ].join(" "),
                    // IdMedicoRecepcion: this.form2.MedicoRecepcion.IdMedico,
                    // NombreMedicoRecepcion: [ this.form2.MedicoRecepcion.ApellidoPaterno, this.form2.MedicoRecepcion.ApellidoMaterno, this.form2.MedicoRecepcion.Nombres ].join(" "),
                    // IdServicioRecepcion: this.form2.ServicioRecepcion.IdServicio,
                    // NombreServicioRecepcion: this.form2.ServicioRecepcion.Nombre,
                    // CodigoCama: this.form2.CamaRecepcion? this.form2.CamaRecepcion.Codigo: null,
                    // IdCama: this.form2.CamaRecepcion? this.form2.CamaRecepcion.IdCama: null,

                    IdServicio: this.form2.ServicioRecepcion.IdServicio,
                    CodigoServicio: this.form2.ServicioRecepcion.Codigo,
                    NombreServicio: this.form2.ServicioRecepcion.Nombre,

                    IdMedicoOrdena: this.form2.MedicoRecepcion.IdMedico,
                    NombreMedicoOrdena: [ this.form2.MedicoRecepcion.ApellidoPaterno, this.form2.MedicoRecepcion.ApellidoMaterno, this.form2.MedicoRecepcion.Nombres ].join(" "),
                    
                    IdMedicoOrdenaOrigen: this.form2.MedicoOrdena.IdMedico,
                    NombreMedico: [ this.form2.MedicoOrdena.ApellidoPaterno, this.form2.MedicoOrdena.ApellidoMaterno, this.form2.MedicoOrdena.Nombres ].join(" "),
                    
                    FechaOcupacion: this.$moment(this.form2.FechaHoraRecepcion).format('YYYY-MM-DD'), 
                    HoraOcupacion: this.$moment(this.form2.FechaHoraRecepcion).format('HH:mm'), 

                    FechaDesocupacion: null,
                    HoraDesocupacion: null,

                    IdCama: this.form2.CamaRecepcion? this.form2.CamaRecepcion.IdCama: null,
                    CodigoCama: this.form2.CamaRecepcion? this.form2.CamaRecepcion.Codigo: null,

                    IdDiagnostico: null,
                    IdDiagDescripcion: null,
                })
            }
        },

        async validateAgregarTransferencia() {
            try {

                console.log('this.form2.ServicioRecepcion', this.form2.ServicioRecepcion)
                this.validating = true
                const formData = {
                    IdMedicoOrdena: this.form2.MedicoOrdena? this.form2.MedicoOrdena.IdMedico: null,
                    IdServicioRecepcion: this.form2.ServicioRecepcion? this.form2.ServicioRecepcion.IdServicio: null,
                    IdMedicoRecepcion: this.form2.MedicoRecepcion? this.form2.MedicoRecepcion.IdMedico: null,
                    FechaHoraRecepcion: this.form2.FechaHoraRecepcion,
                    IdCamaRecepcion: this.form2.CamaRecepcion? this.form2.CamaRecepcion.IdCama: null,

                    EsObservacionEmergencia: this.form2.ServicioRecepcion? this.form2.ServicioRecepcion.EsObservacionEmergencia==1: false,
                    
                    ocupaciones: this.form.ocupaciones,

                    IdAtencion: this.form.registro.IdAtencion,
                    IdServicioIngreso: this.form.registro.IdServicioIngreso,
                    FechaIngreso: this.form.registro.FechaIngreso,
                    HoraIngreso: this.form.registro.HoraIngreso,
                    Edad: this.form.registro.Edad,
                    IdTipoEdad: this.form.registro.IdTipoEdad,
                    IdTipoSexo: this.form.paciente.IdTipoSexo,
                }

                const {data} = await this.form2.post('/emergencia/atenciones/validate-agregar-transf', {data: formData})
                // this.form.ocupaciones = data.ocupaciones
                return true
            } catch (error) {
                if(error.response && error.response.status != 422){
                    this.$toast('error', error.message)
                }
                return false
            } finally {
                this.validating = false
            }
        },

        //API
        async getCamasPorServicio(IdServicio){ // servicios por tipo de servicio = 2 Consultorios de emergencia
            try {
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio,
                }
                const {data} = await this.form2.get('/emergencia/common', {params})
                return data.camas.map(x => {
                    const disabled = x.Estado=='Ocupada' //estado ocupada

                    const paciente = disabled? [x.ApellidoPaterno, x.ApellidoMaterno, x.PrimerNombre, x.SegundoNombre].join(" "): ""
                    const text = disabled? `${x.Codigo} Ocupado: ${paciente}`: x.Codigo
                    return {
                        ...x,
                        value: x.IdCama,
                        text: text.trim(),
                        disabled: disabled,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
                return []
            }
        },
    }
}
</script>

<style>

</style>
