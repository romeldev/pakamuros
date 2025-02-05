<template>
    <v-dialog v-model="dialog" persistent scrollable width="70rem">
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" fab color="error" x-small>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>

                <v-row dense>
                    <v-col cols="12">
                        <v-text-field dense outlined placeholder="Código|Descripción" v-model="filtro.Search"
                            hide-details="auto" :error-messages="filtro.errors.get('Search')"
                            @keyup.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-autocomplete dense outlined label="Farmacia" :items="meta.Farmacias"
                            v-model="filtro.IdFarmacia" hide-details="auto" @change="changeFarm()"
                            :error-messages="filtro.errors.get('IdFarmacia')">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-autocomplete dense outlined label="T.Financimiento" :items="meta.TiposFinanciamientos"
                            v-model="filtro.IdTipoFinanciamiento" hide-details="auto"
                            :error-messages="filtro.errors.get('TiposFinanciamientos')" @change="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-autocomplete dense outlined label="T.Salida" :items="meta.TiposSalidas"
                            v-model="filtro.IdTipoSalidaBienInsumo" hide-details="auto"
                            :error-messages="filtro.errors.get('IdTipoSalidaBienInsumo')" @change="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-checkbox v-model="filtro.HideStockZero" :false-value="0" :true-value="1" hide-details="auto"
                            label="Ocultar Stock 0" class="fix-check-lbl" @change="getData()"></v-checkbox>
                    </v-col>
                </v-row>
                <v-data-table dense :headers="headers" :items="items" :loading="filtro.busy" mobile-breakpoint="0"
                    hide-default-footer>
                    <template v-slot:[`item.SaldoFarm`]="{ item }">
                        <v-chip label class="mr-1" :color="item.SaldoFarm > 0 ? 'success' : 'error'" small>
                            {{ item.SaldoFarm }}
                        </v-chip>
                    </template>
                    <template v-slot:[`item.StockGeneral`]="{ item }">
                        <v-menu top>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn :color="item.StockGeneral > 0 ? 'success' : 'error'" v-bind="attrs" v-on="on"
                                    small label>
                                    {{ item.StockGeneral }}
                                </v-btn>
                            </template>

                            <v-list dense>
                                <v-list-item v-for="(row, idx) in item._Saldos" :key="idx">
                                    <v-list-item-title>{{ row.Text }}</v-list-item-title>
                                </v-list-item>
                            </v-list>
                        </v-menu>
                    </template>
                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <v-pagination class="mx-auto" v-model="filtro.page" :length="filtro.pageCount" total-visible="7"
                    @input="getData(false)">
                </v-pagination>
            </v-card-actions>
            <v-card-actions>
                <small class="error--text">(F3)ABRIR</small>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapActions } from "vuex";
export default {

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'STOCK DE MEDICAMENTOS',
            loading: false,
            dialog: false,
            metaLoaded: false,
            meta: [],

            headers: [
                { text: 'Codigo', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Descripcion', value: 'Nombre' },
                { text: 'Precio', value: 'Precio' },
                { text: 'SaldoFarm', value: 'SaldoFarm' },
                { text: 'StockGeneral', value: 'StockGeneral' },
            ],

            filtro: new Form({
                IdFarmacia: null,
                IdTipoFinanciamiento: 1,
                IdTipoSalidaBienInsumo: 1,
                Search: null,
                HideStockZero: 1,
                itemsPerPage: 10,
                pageCount: 0,
                page: 1,
            }),

            items: [],
        }
    },

    created() {
        window.addEventListener('keydown', this.handleKeyDown);
    },
    beforeDestroy() {
        window.removeEventListener('keydown', this.handleKeyDown);
    },

    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        // handleKeyDown(event) {
        //     //press F3
        //     let can = this.$canPermissions('Farmacia - Puede ver stock de medicamentos');
        //     if (event.keyCode === 114 && can) {
        //         this.open();
        //         event.preventDefault()
        //     }
        // },
        changeFarm() {
            localStorage.setItem('Common.IdFarmacia', this.filtro.IdFarmacia);
            this.getData();
        },
        async getResources() {
            if (this.metaLoaded) return;
            try {
                this.filtro.busy = true;
                let { data } = await this.fetchCommon('listStockDisponible');
                this.meta = data;
                this.metaLoaded = true;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.filtro.busy = false;
            }
        },

        open() {
            this.getResources()
            let IdFarmacia = localStorage.getItem('Common.IdFarmacia');
            if (!this.isNull(IdFarmacia)) {
                this.filtro.IdFarmacia = parseInt(IdFarmacia);
            }
            this.dialog = true
            this.getData()
        },

        close() {
            this.items = []
            this.dialog = false
            this.filtro.reset();
            this.filtro.clear();
        },

        async getData(resetPage = true) {
            if (resetPage) this.filtro.page = 1
            try {
                this.filtro.busy = true
                this.items = []
                const params = {
                    ...this.filtro.data(),
                    service: 'medicamentosStock'
                }
                const { data } = await axios.get(`/farmacia/common`, { params })
                this.items = data.data
                this.filtro.pageCount = data.data.length == 0 ? 0 : data.meta.last_page
            } catch (error) {
                if (error.response && error.response.status == 422) {
                    this.filtro.errors.set(this.filtro.extractErrors(error.response))
                } else {
                    this.$toast('error', error.message)
                }
            } finally {
                this.filtro.busy = false
            }
        },
    }
}
</script>

<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}

.fix-check-lbl {
    margin-top: 0px !important;
}
</style>
