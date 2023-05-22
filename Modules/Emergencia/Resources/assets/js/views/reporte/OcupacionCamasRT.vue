<template>
    <v-card outlined class="mt-3">
        <v-card-title>
            {{ title }}

            <v-btn icon color="primary" @click="getData()" :loading="loading" class="ml-3">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn color="green" dark x-small @click="onDownload('excel')" :loading="downloading">
                <v-icon left>mdi-file-excel</v-icon>
                Excel
            </v-btn>
        </v-card-title>
        <v-card-text class="pa-0">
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
            downloading: false,

            headers: [
                { value: 'index', text: 'N°' },
                { value: 'Servicio', text: 'Servicio' },
                { value: 'CamasTotales', text: 'Camas', align: 'right' },
                { value: 'CamasOcupadas', text: 'Ocupadas', align: 'right' },
                { value: 'CamasLibres', text: 'Libres', align: 'right' },
            ],

            form: new Form({
                // desdeFecha: this.$moment('05-12-2022 7:30 AM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                // hastaFecha: this.$moment('05-12-2022 1:29 PM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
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
        },

        async onDownload(format='excel') {
            try {
                this.downloading = true

                const response = await this.form.get(`/emergencia/reporte/ocupacion-camas?format=${format}`, {
                    params: {...this.form.data() },
                    responseType: 'blob'
                })

                // return

                const title = response.headers['content-disposition'].split('=')[1];
                
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', title);
                document.body.appendChild(link);
                link.click();
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.downloading = false
            }
        },
    }
}
</script>

<style>

</style>
