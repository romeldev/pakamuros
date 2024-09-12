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

            <v-card-text>
                <v-row>
                    <v-col cols="3">
                        <v-text-field dense outlined placeholder="Código" v-model="form.idProducto" hide-details="auto"
                            @keyup.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="9">
                        <v-text-field dense outlined placeholder="Descripción" v-model="form.nombreProducto"
                            hide-details="auto" @keyup.enter="getData()"></v-text-field>
                    </v-col>
                </v-row>

                <v-data-table dense :headers="headers" :items="items" :loading="loading" :search.sync="search"
                    mobile-breakpoint="0" hide-default-footer disable-filtering disable-pagination disable-sort>
                    <template v-slot:[`item.Select`]="{ item }">
                        <v-btn icon @click="$emit('select', item)" title="Seleccionar"
                            :loading="loading">
                            <v-icon>mdi-cursor-pointer</v-icon>
                        </v-btn>
                    </template>

                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
                <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="7"
                    @input="getData(false)">
                </v-pagination>
            </v-card-actions>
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
            title: 'Bienes e Insumos',
            apiResource: '/common/search/medicamentosPaquetes',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'Select', width: 40 },
                { text: 'Pto. C', value: 'idPuntoCarga', width: 120 },
                { text: 'Codigo', value: 'idProducto', width: 120 },
                { text: 'Nombre', value: 'nombreProducto' },
                { text: 'Precio', value: 'Precio', width: 100},
            ],

            form: new Form({
                idPuntoCarga: 5,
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

        // async selectItem(item) {
        //     console.log('item--->',item)
        //     this.$emit('click:select', { item })
        // },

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


        // async getSearch() {
        //     try {
        //         this.loading = true
        //         const params = {
        //             idProducto: this.form.idProducto,
        //             nombreProducto: this.form.nombreProducto
        //         }
        //         const {data} = await this.form.get(this.apiResource, {params})
        //         this.items = data.data
        //         this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page
        //     } catch (error) {
        //         this.$toast('error', error.message)
        //     } finally {
        //         this.loading = false
        //     }
        // },
    }
}
</script>

<style></style>
