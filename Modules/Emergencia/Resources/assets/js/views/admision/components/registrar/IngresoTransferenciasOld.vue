<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <!-- MedicoOrdena -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="medicosOrigen"
                        label="Medico Ordena"
                        v-model="formT.MedicoOrdena"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="formT.errors.has('IdMedicoOrdena')"
                        :error-messages="formT.errors.get('IdMedicoOrdena')"
                    ></v-autocomplete>
                </v-col>

                <!-- ServicioRecepcion -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="serviciosRecepcion"
                        label="Servicio Recibe"
                        v-model="formT.ServicioRecepcion"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        @change="changeServicioRecepcion()"
                        :error="formT.errors.has('IdServicioRecepcion')"
                        :error-messages="formT.errors.get('IdServicioRecepcion')"
                    ></v-autocomplete>
                </v-col>

                <!-- MedicoRecepcion -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="medicosRecepcion"
                        label="Medico Recibe"
                        v-model="formT.MedicoRecepcion"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="formT.errors.has('IdMedicoRecepcion')"
                        :error-messages="formT.errors.get('IdMedicoRecepcion')"
                    ></v-autocomplete>
                </v-col>

                <!-- Cama -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="camasRecepcion"
                        label="Nro Cama"
                        v-model="formT.CamaRecepcion"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="formT.errors.has('IdCapaRecepcion')"
                        :error-messages="formT.errors.get('IdCapaRecepcion')"
                    ></v-autocomplete>
                </v-col>

                <!-- FechaRecepcion -->
                <v-col cols="12" sm="6">
                    <v-text-field dense
                        type="datetime-local"
                        label="Medico Recibe"
                        v-model="formT.FechaRecepcion"
                        hide-details="auto"
                        append-outer-icon="mdi-plus"
                        @click:append-outer="addTransferencia()"
                        :error="formT.errors.has('FechaRecepcion')"
                        :error-messages="formT.errors.get('FechaRecepcion')"
                    >
                        <template #append-outer>
                            <v-btn icon small title="Agregar"
                                :loading="validating"
                                @click="addTransferencia()"
                            >
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </template>
                    </v-text-field>
                </v-col>
             

                <!-- transferencias -->
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="transferencias"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                    >
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon @click="removeTransf(item)" title="Quitar">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            validating: false,

            items: [],

            headers: [
                { text: 'F.Transf', value: 'FechaTransferencia' },
                { text: 'N° Cama', value: 'NroCama' },
                { text: 'Servicio', value: 'IdServicioRecepcion' },
                { text: 'Nombre', value: 'NombreServicioRecepcion' },
                { text: 'Medico Ordena', value: 'NombreMedicoOrdena' },
                { text: 'Medico Recibe ', value: 'NombreMedicoRecepcion' },
            ],

            medicosOrigen: [],
            medicosRecepcion: [],
            serviciosRecepcion: [],
            camasRecepcion: [],

            formT: new Form({
                MedicoOrdena: null,
                ServicioRecepcion: null,
                MedicoRecepcion: null,
                FechaRecepcion: this.$moment().format('YYYY-MM-DDThh:mm'),
                CamaRecepcion: null
            }),

            transferencias: [],
            errors: [],
        }
    },

    mounted() {
        console.log(this.$moment('2022-09-29T04:52').format('YYYY-MM-DD hh:mm'))


        this.getMedicosOrigen()
        this.getServiciosRecepcion()
    },

    methods: {
        async addTransferencia() {
            const validate = await this.validateAgregarTransferencia();
            if(validate) {
                this.transferencias.push({

                    FechaTransferencia: this.$moment(this.formT.FechaRecepcion).format('YYYY-MM-DD hh:mm'),

                    IdMedicoOrdena: this.formT.MedicoOrdena.IdMedico,
                    NombreMedicoOrdena: [ this.formT.MedicoOrdena.ApellidoMaterno, this.formT.MedicoOrdena.ApellidoPaterno, this.formT.MedicoOrdena.Nombres ].join(" "),

                    IdMedicoRecepcion: this.formT.MedicoRecepcion.IdMedico,
                    NombreMedicoRecepcion: [ this.formT.MedicoRecepcion.ApellidoMaterno, this.formT.MedicoRecepcion.ApellidoPaterno, this.formT.MedicoRecepcion.Nombres ].join(" "),

                    IdServicioRecepcion: this.formT.ServicioRecepcion.IdServicio,
                    NombreServicioRecepcion: this.formT.ServicioRecepcion.Nombre,

                    NroCama: 0,
                })
            }
        },

        async getMedicosOrigen() { // listar solo los son del servicio de ingreso (previo)
            this.medicosOrigen = await this.getMedicosPorEspecialidad(217);
        },

        async getMedicosRecepcion() { //  listar solo medicos que son del servicio de recepcion
            
        },

        async getServiciosRecepcion(){ // servicios por tipo de servicio = 2 Consultorios de emergencia
            this.serviciosRecepcion = await this.getServiciosPorTipoServicio(2);
        },

        async validateAgregarTransferencia() {
            try {
                this.validating = true
                const formData = {
                    IdMedicoOrdena: this.formT.MedicoOrdena? this.formT.MedicoOrdena.IdMedico: null,
                    IdServicioRecepcion: this.formT.ServicioRecepcion? this.formT.ServicioRecepcion.IdServicio: null,
                    IdMedicoRecepcion: this.formT.MedicoRecepcion? this.formT.MedicoRecepcion.IdMedico: null,
                    FechaRecepcion: this.formT.FechaRecepcion,
                }
                
                const {data} = await this.formT.post('/emergencia/admision/validate-agregar-transf', {data: formData})

                if(data.status==false) {
                    return false
                }
                return true
            } catch (error) {
                if(error.response && error.response.status != 422){
                    this.$toast('error', error.message)
                }
                console.log('form errors', this.formT.errors)
                return false
            } finally {
                this.validating = false
            }
        },

        async changeServicioRecepcion() {
            this.formT.MedicoRecepcion = null
            this.formT.CamaRecepcion = null
            if(this.formT.ServicioRecepcion) {
                this.medicosRecepcion = await this.getMedicosPorEspecialidad(this.formT.ServicioRecepcion.IdEspecialidad);
                this.camasRecepcion = await this.getCamasPorServicio(this.formT.ServicioRecepcion.IdServicio)
            }else {
                this.medicosRecepcion = []
                this.camasRecepcion = []
            }
        },

        //API
        async getCamasPorServicio(IdServicio){ // servicios por tipo de servicio = 2 Consultorios de emergencia
            try {
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio,
                }
                const {data} = await this.formT.get('/emergencia/common', {params})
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

        //API
        async getServiciosPorTipoServicio(IdTipoServicio){ // servicios por tipo de servicio = 2 Consultorios de emergencia
            try {
                const params = {
                    service: 'getServiciosPorTipoServicio',
                    IdTipoServicio,
                }
                const {data} = await this.formT.get('/emergencia/common', {params})
                return data.map(x => {
                    const fullname = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ");
                    return { ...x,
                        value: x.IdServicio,
                        text: `${x.Codigo} - ${x.Nombre}`,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
                return []
            }
        },

        //API
        async getMedicosPorEspecialidad(IdEspecialidad) { // listar solo los son del servicio de ingreso (previo)
            try {
                const params = {
                    service: 'getMedicosPorEspecialidad',
                    IdEspecialidad,
                }
                const {data} = await this.formT.get('/emergencia/common', {params})
                return data.map(x => {
                    const fullname = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ");
                    return { ...x,
                        value: x.IdMedico,
                        text: `${x.CodigoPlanilla} - ${fullname}`,
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
        
    }
}
</script>

<style>

</style>
