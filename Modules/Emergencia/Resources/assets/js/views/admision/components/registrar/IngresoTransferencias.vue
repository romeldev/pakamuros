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
                        :error="formT.errors.has('formT.IdMedicoOrdena')"
                        :error-messages="formT.errors.get('formT.IdMedicoOrdena')"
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
                        @change="getMedicosRecepcion()"
                        :error="formT.errors.has('formT.IdServicioRecepcion')"
                        :error-messages="formT.errors.get('formT.IdServicioRecepcion')"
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
                        :error="formT.errors.has('formT.IdMedicoRecepcion')"
                        :error-messages="formT.errors.get('formT.IdMedicoRecepcion')"
                    ></v-autocomplete>
                </v-col>

                <!-- Cama -->
                <v-col cols="12" sm="6">
                    <v-autocomplete dense
                        :items="camas"
                        label="Medico Recibe"
                        v-model="formT.IdCama"
                        hide-details="auto"
                        return-object
                        append-icon="mdi-magnify"
                        :error="formT.errors.has('formT.IdCama')"
                        :error-messages="formT.errors.get('formT.IdCama')"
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
                        :error="formT.errors.has('formT.FechaRecepcion')"
                        :error-messages="formT.errors.get('formT.FechaRecepcion')"
                    ></v-text-field>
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

            formT: new Form({
                MedicoOrdena: null,
                ServicioRecepcion: null,
                MedicoRecepcion: null,
                FechaRecepcion: this.$moment().format('YYYY-MM-DDThh:mm'),
                Cama: null
            }),

            transferencias: [],

            errors: [],

            camas: [],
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

            console.log('validate', this.formT.data())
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
            this.formT.MedicoRecepcion = null
            if(this.formT.ServicioRecepcion) {
                this.medicosRecepcion = await this.getMedicosPorEspecialidad(this.formT.ServicioRecepcion.IdEspecialidad);
            }else {
                this.medicosRecepcion = []
            }
        },

        async getServiciosRecepcion(){ // servicios por tipo de servicio = 2 Consultorios de emergencia
            this.serviciosRecepcion = await this.getServiciosPorTipoServicio(2);
        },

        async validateAgregarTransferencia() {
            try {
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
                console.log(error.response)
                this.$toast('error', error.message)
                return false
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

        //API
        async getCamasPorServicio(IdServicio) { // listar solo los son del servicio de ingreso (previo)
            try {
                const params = {
                    service: 'getCamasPorServicio',
                    IdEspecialidad,
                }
                const {data} = await this.formT.get('/emergencia/common', {params})
                this.camas = data.map(x => {
                    const fullname = [x.ApellidoPaterno, x.ApellidoMaterno, x.Nombres].join(" ");
                    return { ...x,
                        value: x.IdCama,
                        text: `${x.Descripcion} - cama`,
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
