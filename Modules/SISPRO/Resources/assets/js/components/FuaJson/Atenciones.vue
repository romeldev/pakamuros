<template>
    <v-card outlined>
        <v-card-title>
            {{ title }}

            <v-spacer></v-spacer>
            <v-btn @click="getData()" :loading="loading" icon>
                <v-icon>mdi-refresh</v-icon>
            </v-btn>
        </v-card-title>
        <v-card-text>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaAtencion`]="{ item }" >
                    {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.Estado.Color"
                    >{{item.Estado.Descripcion}}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn
                        @click="onGenerate(item)" icon
                        :loading="generating.includes(item.IdFua)"
                    >
                        <v-icon>mdi-play</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

        </v-card-text>

        <v-card-actions>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            title: 'ATENCIONES',
            apiResource: '/api/center/fuas-json',
            loading: false,
            generating: [],

            form: new Form({

            }),

            headers: [
                { text: 'ID', value: 'IdFua' },
                { text: 'Fecha', value: 'FechaAtencion' },
                { text: 'Lote', value: 'Lote' },
                { text: 'Correlativo', value: 'Correlativo' },
                { text: 'Servicio', value: 'CodigoPrestacion' },
                { text: 'Asegurado', value: 'Asegurado' },
                { text: 'Generar', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            synchronizing: [],

            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(`${this.apiResource}/atenciones`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loading = true
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onGenerate(item) {
            try {
                this.generating.push(item.IdFua)
                const {data} = await this.form.post(`${this.apiResource}/${item.IdFua}`)

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.generating = this.generating.filter(x => x != item.IdFua)
            }
        },  
    }
}
</script>

<style>

</style>