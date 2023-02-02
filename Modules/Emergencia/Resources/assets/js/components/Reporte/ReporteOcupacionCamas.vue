<template>
    <v-card>
        <v-card-title>
            {{ title }}

            <v-btn icon color="primary" @click="getData()" :loading="loading">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text>

            <v-row>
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
            >
                <template v-slot:[`item.index`]="{ index }" >
                    {{ index + 1 }}
                </template>
                <template v-slot:[`item.camas`]="{ item }" >
                    {{ item.camas.length }}
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'OCUPACIÓN DE CAMAS',
            loading: false,

            headers: [
                { value: 'index', text: 'N°' },
                { value: 'Nombre', text: 'Servicio' },
                { value: 'camas', text: 'Camas' },
                { value: 'C.Ocupadas', text: 'C.Ocupada' },
                { value: 'C.Libres', text: 'C.Libre' },
            ],

            form: new Form({
                desdeFecha: this.$moment('05-12-2022 7:30 AM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                hastaFecha: this.$moment('05-12-2022 1:29 PM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
            }),

            items: [],
        }
    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get('/emergencia/reporte/ocupacion-camas', {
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