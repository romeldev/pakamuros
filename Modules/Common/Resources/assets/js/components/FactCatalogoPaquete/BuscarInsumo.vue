<template>
    <v-dialog v-model="dialog" persistent scrollable width="850">
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }} - Farmacia: 5
                <v-spacer></v-spacer>
                <v-btn @click="close()" fab color="error" x-small>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-4"></v-divider>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="4" md="4">
                        <v-text-field dense outlined label="Código" v-model="form.CodigoDet" hide-details="auto" clearable
                            @keyup.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="10" sm="6" md="6">
                        <v-text-field dense outlined label="Descripción" v-model="form.nombreProducto" clearable
                            hide-details="auto" @keyup.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="2" sm="2" md="2" class="text-left">
                        <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="mb-2">
                        <v-data-table dense :headers="headers" :items="items" :loading="loading" :search.sync="search" class="elevation-2 rounded"
                            hide-default-footer disable-filtering disable-pagination disable-sort>
                            <template v-slot:[`item.Select`]="{ item }">
                                <v-btn icon @click="$emit('select', item)" title="Seleccionar"
                                    :loading="loading">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>

                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination  v-model="page" :length="pageCount" total-visible="7"
                            @input="getData(false)">
                        </v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
            <!-- <v-card-actions>
                <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Ítem por página"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
                <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="7"
                    @input="getData(false)">
                </v-pagination>
            </v-card-actions> -->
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
            icon: 'mdi-pill',
            title: 'Bienes e Insumos',
            apiResource: '/common/search/medicamentosPaquetes',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'Select', width: 40, align: 'center'  },
                // { text: 'Pto. C', value: 'idPuntoCarga', width: 120 },
                { text: 'Codigo', value: 'CodigoDet', width: 120, align: 'center'  },
                // { text: 'Codigo', value: 'idProducto', width: 120 },
                { text: 'Nombre', value: 'nombreProducto' },
                { text: 'Precio', value: 'Precio', width: 100, align: 'center' },
            ],

            form: new Form({
                idPuntoCarga: 5,
                CodigoDet: null,
                idProducto: null,
                nombreProducto: null,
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

        open(IdEstab = null) {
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

        async getData(resetPage = true) {
            if (resetPage) this.page = 1
            try {
                this.loading = true
                this.items = []
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                    service: 'insumospuntocarga'
                }
                const { data } = await axios.get(`/farmacia/common`, { params })
                this.items = data.data
                this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style></style>
