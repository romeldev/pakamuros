<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row dense no-gutters>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>mdi-bed</v-icon>
                            {{ title }}
                        </v-chip>
                        <!-- <v-btn small text class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>
                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn> -->

                    </v-col>
                    <v-btn color="primary" @click="getData()" :loading="loading" fab x-small class="ml-3">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>

                    <v-spacer></v-spacer>
                    <v-btn color="#107D42" dark small @click="onDownload('excel')" :loading="downloading">
                        <v-icon left>mdi-microsoft-excel</v-icon>
                        Exportar
                    </v-btn>
                </v-row>
            </legend>
            </fieldset>
    </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        pagination.sync="pagination"
                        :loading="loading"
                        disable-filtering
                        disable-sort
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.index`]="{ index }" >
                            {{ index + 1 }}
                        </template>
                        <template v-slot:[`item.camas`]="{ item }" >
                            {{ item.camas.length }}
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
            title: 'OCUPACIÓN DE CAMAS',
            loading: false,
            downloading: false,

            headers: [
                { value: 'index', text: 'N°', align: 'center'  },
                { value: 'Servicio', text: 'Consultorio' },
                { value: 'CamasTotales', text: 'N° Camas', align: 'center' },
                { value: 'CamasOcupadas', text: 'Camas Ocupadas', align: 'center' },
                { value: 'CamasLibres', text: 'Camas Libres', align: 'center' },
            ],

            form: new Form({
                // desdeFecha: this.$moment('05-12-2022 7:30 AM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
                // hastaFecha: this.$moment('05-12-2022 1:29 PM', 'MM-DD-YYYY hh:mm A').format('YYYY-MM-DDTHH:mm'),
            }),

            items: [],
        }
    },

    mounted() {
        this.getData()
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
