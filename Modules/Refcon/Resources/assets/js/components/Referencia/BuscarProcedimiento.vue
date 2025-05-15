<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="800"
        :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" dark fab x-small color="error">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="6" md="4">
                        <v-select dense outlined
                            :items="grupos"
                            label="Grupo"
                            v-model="filtro.Grupo"
                            hide-details="auto"
                            :error="filtro.errors.has('Grupo')"
                            :error-messages="filtro.errors.get('Grupo')"
                            @keyup.enter="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            label="Código"
                            v-model="filtro.Codigo"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="6" md="4">
                        <v-text-field dense outlined
                            label="Descripción"
                            v-model="filtro.Descripcion"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="1" md="1" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            :search.sync="search"
                            hide-default-footer
                            disable-sort
                            disable-filtering
                            disable-pagination
                            class="elevation-2 rounded mb-2"
                        >
                            <template v-slot:[`item.select`]="{ item }" >
                                <v-btn icon @click="selectItem(item)" title="Seleccionar"
                                    :loading="loadingCiex.includes(item.CodigoSinPto)"
                                >
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12">
                        <v-pagination class="mx-auto"
                            v-model="page"
                            :length="pageCount"
                            total-visible="6"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'PROCEDIMIENTOS',
            loading: false,
            dialog: false,

            headers: [
                { text: 'Seleccionar', value: 'select', width: 40, align: 'center' },
                { text: 'Código', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
            ],

            grupos: [
                { value: 'L', text: 'Laboratorio' },
                { value: 'I', text: 'Imágenes' },
                { value: 'P', text: 'Procedimientos' },
            ],

            filtro: new Form({
                Codigo: null,
                Descripcion: null,
                Grupo: 'P',
            }),

            search: null,

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            loadingCiex: [],
        }
    },

    methods: {

        async selectItem(item) {
            const itemTmp = {
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                Grupo: this.filtro.Grupo,
            }
            this.$emit('click:select', {item: itemTmp})
        },

        open(IdEstab=null){
            this.IdEstab = IdEstab
            this.dialog = true
            this.getData()
        },

        close() {
            this.IdEstab = null
            this.items = []
            this.dialog = false
            this.loadingCiex = []
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.filtro.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const { data } = await this.filtro.get(`/refcon/buscar-procedimientos`, { params })
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style>

</style>
