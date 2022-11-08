<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-btn small @click="openGraficos()">
                DATA SV
            </v-btn>
            <v-spacer></v-spacer>
            <v-btn color="primary"
                small text
                @click="clickCrud('create', {IdAtencion: form.IdAtencion}, null)"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
            <!-- <pre>{{ atencion.data() }}</pre> -->

            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm')}}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>

                    <v-btn @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>

        <Graficos ref="Graficos" />
    </v-card>
</template>

<script>
import Graficos from './Graficos.vue'

export default {
    components: {
        Graficos
    },
    props: {
        IdAtencion: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-doctor',
            title: 'VISITAS - ENFERMERIA',
            loading: false,

            form: new Form({

            }),

            atencion: {
                IdAtencion: null,
                IdCuenta: null,
                IdPaciente: null,
                NroHistoria: null,
                NroDocumento: null,
                IdServicioActual: null,
                ServicioActual: null,
                LlegoAlServicio: null,
                IdCama: null,
                Cama: null,

                IdMedicoActual: null,
                IdEmpleadoActual: null,
                MedicoActual: null,

                Paciente: {},
            },

            headers: [
                { text: 'ID', value: 'IdVisita' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'P.Medico', value: 'Empleado' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            FCardiacaId: 1,
            FRespiratoriaId: 2,
            TemperaturaId: 4,
            PesoId: 5,
            STO2Id: 6,
            GlucosaId: 7,
        }
    },

    mounted() {
        this.getData()
    },


    computed: {

    },

    methods: {

        buildSVData(){

            let svData = [
                this.buildDatasets(this.FCardiacaId)
            ]
        },

        buildDatasets(varId) {
            let labels = []
            let data = []
            this.items.map(item =>  {
                //
                array.forEach(element => {

                });
                console.log(Object.keys(item.Variables))
            })
        },

        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item, index, atencion: this.atencion })
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdAtencion}/visitas`)
                this.items = data.items
                Object.assign(this.atencion, data.atencion)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdVisita==item.IdVisita)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdVisita==item.IdVisita)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
            this.$emit('refresh:items', this.items)
        },

        openGraficos() {
            this.$refs.Graficos.openForm(this.IdAtencion)
        },
    }
}
</script>

<style>

</style>
