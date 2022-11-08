<template>
    <v-card outlined>
        <v-card-subtitle>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-btn icon small @click="getData('1', '72918104')" class="ml-3" :loading="loading">
                <v-icon>mdi-reload</v-icon>
            </v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.created_at`]="{ item }" >
                    {{ item.created_at | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="showDetail(item, index )" icon small>
                        <v-icon small>mdi-eye</v-icon>
                    </v-btn>
                </template>

            </v-data-table>
        </v-card-text>

        <HistorialDetalle ref="HistorialDetalle" />
    </v-card>
</template>

<script>
import HistorialDetalle from './HistorialDetalle.vue'

export default {
    components: {
        HistorialDetalle
    },

    data() {
        return {
            icon: 'mdi-folder-open',
            title: 'HISTORIAL',
            loading: false,
            form: new Form({

            }),

            items: [],

            headers: [
                { text: 'Fecha', value: 'created_at' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Prof. Salud', value: 'Empleado' },
                { text: '', value: 'actions' },
            ],
        }
    },

    methods: {
        showDetail(item, index) {
            this.$refs.HistorialDetalle.openForm(item)
        },

        async getData(IdDocIdentidad, NroDocumento) {
            try {
                this.loading = true
                const params = {
                    IdDocIdentidad,
                    NroDocumento,
                }
                const { data } = await this.form.get('/emergencia/triajes/historial', {params})
                this.items = data.data
                console.log(this.items)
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
