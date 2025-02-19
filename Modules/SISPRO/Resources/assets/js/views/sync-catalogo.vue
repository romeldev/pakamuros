<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>mdi-database-refresh</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn fab small class="primary" @click="getResumen()" title="Obtener Catálogos" :loading="loading">
                <v-icon>mdi-magnify</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-sort
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaSincronizacion`]="{ item }" >
                            {{ item.FechaSincronizacion }}

                            <v-icon small color="info"
                                @click="openShowInfo(item)"
                                v-if="item.FechaSincronizacion"
                            >mdi-information-outline</v-icon>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon small @click="onSync(item)" :loading="synchronizing.includes(item.IdSyncCatalogo)"
                                :color="needUpdate(item)? 'primary': 'grey'"
                                :disabled="!$canItem('SyncCatalogos', 'Modificar')"
                            >
                                <v-icon>
                                    {{ needUpdate(item)? 'mdi-refresh-circle': 'mdi-refresh' }}
                                </v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-col>
            </v-row>
        </v-card-text>

        <v-dialog
            v-model="info.dialog"
            scrollable
            width="500"
            persistent
        >
            <v-card>
                <v-card-title>
                    <!-- <span class="text-uppercase"> -->
                        <!-- INFO ::  <v-icon left>mdi-database</v-icon>-->
                         <v-icon left>mdi-database-refresh</v-icon>
                        <b style="text-transform: uppercase;">CATÁLOGO - {{ info.data.Nombre  }}</b>
                    <!-- </span> -->
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="closeShowInfo()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="pt-2">
                    <pre>{{ info.data }}</pre>
                </v-card-text>
            </v-card>
        </v-dialog>

    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-database',
            title: 'SYNC - CATÁLOGOS',
            catalogos: [],
            loading: false,

            headers: [
                { text: 'ID', value: 'IdSyncCatalogo', width: 80, align: 'center' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'F. Consulta', value: 'FechaConsulta', width: 180, align: 'center' },
                { text: 'F. Actualización', value: 'FechaActualizacion', width: 180, align: 'center' },
                { text: 'F. Sincronizacion', value: 'FechaSincronizacion', width: 180, align: 'center' },
                { text: 'Sync', value: 'actions', width: 80, align: 'center' },
            ],

            items: [],

            synchronizing: [],

            info: {
                dialog: false,
                data: {},
            }
        }
    },

    mounted() {
        this.getResumen()
    },

    methods: {
        needUpdate(item) {

            if(item.FechaSincronizacion==null) return true

            //crear fecha con moment especificando el formato
            const fechaActualizacion = this.$moment(item.FechaActualizacion, 'YYYY-MM-DD HH:mm')
            const fechaSincronizacion = this.$moment(item.FechaSincronizacion, 'YYYY-MM-DD HH:mm')

            // compara si la fecha de sincronizacion es mayor que la actualizacion
            if(fechaSincronizacion.isAfter(fechaActualizacion)){
                return false
            }else{
                return true
            }
        },

        openShowInfo(item) {
            this.info.dialog = true
            this.info.data = item
        },

        closeShowInfo() {
            this.info.dialog = false
            this.info.data = {}
        },

        async getResumen() {
            try {
                this.loading = true
                const { data } = await axios.get('/sis/sync-catalogo')
                this.items = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener catalogos')
            } finally {
                this.loading = false
            }

        },
        async onSync(item) {
            try {
                this.synchronizing.push(item.IdSyncCatalogo)
                const { data } = await axios.put(`/sis/sync-catalogo/${item.IdSyncCatalogo}/sync`)
                const catalogo = data.data

                if(catalogo.Payload.Fetch.success){
                    const index = this.items.findIndex(i => i.IdSyncCatalogo == catalogo.IdSyncCatalogo)
                    this.items.splice(index, 1, catalogo)
                    this.$toast('success', `Se sincronizó el catalogo <b>${item.Nombre}</b>`)
                }else {
                    this.$toast('error', `Error al sincronizar el catalogo <b>${item.Nombre}<b>`)
                }

            } catch (error) {
                console.error(error.message)
                this.$toast('error', `Error al sincronizar el catalogo ${item.Nombre}`)
            } finally {
                this.synchronizing = this.synchronizing.filter(id => id != item.IdSyncCatalogo)
            }
        },
    },
}
</script>

<style>

</style>
