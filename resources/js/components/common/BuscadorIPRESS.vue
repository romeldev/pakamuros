<template>
    <div class="text-center">
        <v-menu
            v-model="menu"
            :close-on-content-click="false"
            :close-on-press-espace="true"
            :nudge-width="500"
            offset-y

            max-width="500"
        >
            <template v-slot:activator="{ on, attrs }">
                <v-btn
                    color="info"
                    dark
                    v-bind="attrs"
                    v-on="on"
                    rounded
                    small
                    icon
                >
                    <v-icon>mdi-magnify</v-icon>
                </v-btn>
            </template>

            <v-card>
                <v-card-title>

                    <v-row no-gutters>

                        <v-col cols="12" class="mt-2">
                            <v-select dense outlined
                                :items="tiposEstablecimientos"
                                label="Tipo"
                                v-model="form.IdTipo"
                                hide-details="auto"
                                :error="form.errors.has('IdTipo')"
                                :error-messages="form.errors.get('IdTipo')"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" class="mt-2">
                            <v-select dense outlined
                                :items="filters"
                                label="Buscar por"
                                v-model="form.SearchBy"
                                hide-details="auto"
                                :error="form.errors.has('SearchBy')"
                                :error-messages="form.errors.get('SearchBy')"
                            ></v-select>
                        </v-col>

                        <v-col cols="10" class="mt-2">
                            <v-text-field dense outlined
                                class="select-prepend"
                                type="search"
                                autofocus
                                ref="search"
                                label="Buscar"
                                v-model="form.SearchText"
                                @keydown.stop="onKeyDown"
                                @keyup.enter="getData()"
                                hide-details="auto"
                                :error="form.errors.has('SearchText')"
                                :error-messages="form.errors.get('SearchText')"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="2" class="mt-2 text-center">
                            <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                        </v-col>
                    </v-row>
                </v-card-title>
                <v-card-text>
                    <v-row>
                        <v-col cols="12" md="12">
                            <v-data-table dense
                                :headers="headers"
                                :items="items"
                                :loading="loading"
                                item-key="Codigo"
                                @click:row="clickRow"

                                disable-sort
                                disable-filter
                                disable-pagination
                                hide-default-footer

                                fixed-header
                                height="350px"

                                class="custom-table"
                            >
                                <template v-slot:[`item.SaldoCantidad`]="{ item }" >
                                    {{ item.SaldoCantidad | decimal(0) }}
                                </template>
                                <template v-slot:[`item.SaldoFarm`]="{ item }" >
                                    {{ item.SaldoFarm | decimal(0) }}
                                </template>
                                <template v-slot:[`item.StockGeneral`]="{ item }" >
                                    {{ item.StockGeneral | decimal(0) }}
                                </template>
                                <template v-slot:[`item.Precio`]="{ item }" >
                                    {{ item.Precio | decimal(2) }}
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12">
                            <v-pagination
                                v-model="page"
                                :length="pageCount"
                                total-visible="6"
                                @input="getData(false)"
                            ></v-pagination>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-menu>
    </div>
</template>

<script>
import { mapState } from 'vuex'

export default {

    props: {
        IdFarmacia: { type: Number },
        title: { type: String, default: 'Buscar' },
    },

    data: () => ({
        menu: false,

        apiResource: '/buscarV2/ipress',

        searchBy: 'Nombre',

        form: new Form({
            IdTipo: 1,
            SearchBy: 'Nombre',
            SearchText: null,
        }),

        tiposEstablecimientos: [
            { value: 1, text: 'Minsa' },
            { value: 2, text: 'No Minsa' },
        ],

        filters: [
            { value: 'Codigo', text: 'Codigo' },
            { value: 'Nombre', text: 'Nombre' },
        ],

        loading: false,

        items: [],

        allowEscKey: true,

        canFetch: false,

        page: 1,
        pageCount: 0,
        itemsPerPage: 10,


        headers: [
            { value: 'Codigo', text: 'Codigo' },
            { value: 'Nombre', text: 'Nombre' },
            { value: 'Ubigeo', text: 'Ubigeo' },
            { value: 'Direccion', text: 'Direccion' },
        ],
    }),

    watch: {
        menu(value) {
            this.clearData()
            if(value){
                // this.clearData()
                // this.$nextTick(() => {
                //     this.$refs.search.focus()
                // })
            }else {
                // this.$refs.search.blur()
            }
        },

        'form.search'() {
            this.allowEscKey = true; // establece la variable de estado en true cuando se escribe texto
        }
    },


    methods: {
        clickRow(item) {
            this.$emit('click:row', item)
            this.menu = false
        },

        changeFilter() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        onKeyDown(event) {
            this.canFetch = true
            if (event.keyCode === 27 && this.allowEscKey) { // 27 es el código de la tecla "Esc"
                event.preventDefault(); // evita que se cierre el campo de texto
                this.allowEscKey = false; // establece la variable de estado en false
                this.form.search = ''
            }
        },

        clearData() {
            this.form.clear()
            this.form.reset()
            this.form.SearchText = null
            this.items = []
            this.page = 1
            this.pageCount = 0
            this.canFetch = false
        },

        async getData(resetPage=true) {
            if(this.canFetch==false) return this.canFetch=true

            if(resetPage) this.page = 1

            try {
                this.loading = true
                this.form.clear()
                const url = this.apiResource

                const params = {
                    ...this.form.data(),
                    page: this.page,
                    IdFarmacia: this.IdFarmacia,
                }

                const {data} = await this.form.get(url, {params})

                this.items = data.data
                this.pageCount = data.meta.last_page

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>

<style scoped>
    .select-prepend > .v-input__prepend-outer {
        margin-top: 0px !important;
    }

    .custom-table >>> tbody:hover {
        cursor: pointer;
    }

</style>
