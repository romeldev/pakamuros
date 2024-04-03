<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="700"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="4">
                        <v-select dense outlined
                            :items="grupos"
                            placeholder="Grupo"
                            v-model="filtro.Grupo"
                            hide-details="auto"
                            :error="filtro.errors.has('Grupo')"
                            :error-messages="filtro.errors.get('Grupo')"
                            @keyup.enter="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            placeholder="Código"
                            v-model="filtro.Codigo"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            placeholder="Descripción"
                            v-model="filtro.Descripcion"
                            hide-details="auto"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                </v-row>
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    :search.sync="search"
                    mobile-breakpoint="0"
                    hide-default-footer
                >
                    <template v-slot:[`item.select`]="{ item }" >
                        <v-btn icon @click="selectItem(item)" title="Seleccionar"
                            :loading="loadingCiex.includes(item.CodigoSinPto)"
                        >
                            <v-icon>mdi-cursor-pointer</v-icon>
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
                { text: '', value: 'select', width: 40 },
                { text: 'Codigo', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Descripcion', value: 'Descripcion' },
            ],

            grupos: [
                { value: 'L', text: 'LABORATORIO' },
                { value: 'I', text: 'IMAGENES' },
                { value: 'P', text: 'PROCEDIMIENTOS' },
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
            // this.getData()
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
