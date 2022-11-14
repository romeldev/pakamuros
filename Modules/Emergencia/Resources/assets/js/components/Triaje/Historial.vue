<template>
    <v-card outlined>
        <v-card-subtitle>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-btn icon small class="ml-3"
                :loading="loading"
                @click="getData()"
                v-if="canSearch"
            >
                <v-icon small>mdi-reload</v-icon>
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
    props: {
        IdDocIdentidad: { type: Number },
        NroDocumento: { type: String },
    },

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
                { text: 'Atencion', value: 'TipoAtencionText' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Prof. Salud', value: 'Empleado' },
                { text: '', value: 'actions' },
            ],
        }
    },

    computed: {
        canSearch() {
            return this.isNull(this.NroDocumento)
        }
    },

    methods: {
        showDetail(item, index) {
            this.$refs.HistorialDetalle.openForm(item)
        },

        clearItems() {
            this.items = []
        },

        async getData() {
            console.log('getData Historial')
            try {
                this.items = []
                this.loading = true
                const params = {
                    IdDocIdentidad: this.IdDocIdentidad,
                    NroDocumento: this.NroDocumento,
                }
                const { data } = await this.form.get('/emergencia/triajes/historial', {params})
                this.items = data.data
            } catch (error) {
                if(this.form.errors.any()){
                    let errors = []
                    Object.values(this.form.errors.all()).forEach(value => {
                        errors.push(...value)
                    })
                    this.$toast('error', errors.join("<br>"))
                }
                if(error.response && error.response.status!==422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style>

</style>
