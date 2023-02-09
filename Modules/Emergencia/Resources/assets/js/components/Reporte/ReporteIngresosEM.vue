<template>
    <v-card outlined>
        <v-card-title>
            {{ title }}
            <v-btn icon color="primary" @click="getData()" :loading="loading" class="ml-3">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text class="pa-0">
            <v-row class="px-3">
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Buscar"
                        single-line
                        hide-details
                        v-model="form.desdeFecha"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Buscar"
                        single-line
                        hide-details
                        v-model="form.hastaFecha"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-data-table dense
                :headers="headers"
                :items="items"
                pagination.sync="pagination"
                :loading="loading"
                disable-filtering
                disable-sort
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.index`]="{ index }" >
                    {{ index + 1 }}
                </template>
                <template v-slot:[`item.TipoCondicionALEstab`]="{ item }" >
                    {{ item.TipoCondicionALEstab?.abrev }}
                </template>
                <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                    {{ item.FechaHoraIngreso | moment('YYYY/MM/DD HH:mm') }}
                </template>
                <template v-slot:[`item.IdMovimientoHC`]="{ item }" >
                    {{ item.IdMovimientoHC? 'SI': 'NO' }}
                </template>
            </v-data-table>
            
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'EMERGENCIA - INGRESOS',
            loading: false,

            headers: [
                { value: 'index', text: 'N°' },
                { value: 'FechaHoraIngreso', text: 'Fecha' },
                { value: 'ServicioIngreso', text: 'Servicio Ingreso' },
                { value: 'NroHistoriaClinica', text: 'HC' },
                { value: 'TipoCondicionALEstab', text: 'Condicion', align: 'center' },
                { value: 'IdMovimientoHC', text: 'Movimiento HH.CC', align: 'center' },
                { value: 'FuenteFinanciamiento', text: 'FuenteFinanciamiento' },
            ],

            form: new Form({
                desdeFecha: this.$moment('05-12-2022 7:30 AM', 'DD-MM-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                hastaFecha: this.$moment('05-12-2022 1:29 PM', 'DD-MM-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
            }),

            items: [],
        }
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get('/emergencia/reporte/atencion-ingresos', {
                    params: {...this.form.data() }
                })

                this.items = data.data

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
