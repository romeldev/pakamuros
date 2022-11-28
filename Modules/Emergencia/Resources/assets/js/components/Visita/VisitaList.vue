<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <v-btn color="primary" small class="ml-3"
                @click="clickCrud('create', {IdAtencion: form.IdAtencion}, null)"
            >
                <v-icon left>mdi-plus</v-icon>
                Nueva
            </v-btn>

            <v-btn small @click="openGraficos()" class="ml-3" v-if="items.length">
                <v-icon left color="pink">mdi-heart-pulse</v-icon>
                SV
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn icon @click="$emit('click:close')">
                <v-icon>mdi-close</v-icon>
            </v-btn>
        </v-card-title>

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
        IdCuenta: { type: Number },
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
        // this.getData()
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdCuenta: this.IdCuenta
                }
            }
            this.$emit('click:crud', {action, item, index, atencion: this.atencion })
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/atenciones/${this.IdCuenta}/visitas-enfermeria`)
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
