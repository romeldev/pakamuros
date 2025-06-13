<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card>
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined
                            label="N° Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                            class="custom-text-field"
                            append-outer-icon="mdi-magnify"
                            @click:append-outer="getData()"
                            @keyup.enter="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" md="3">
                        <v-text-field dense outlined clearable
                            type="date"
                            label="Fecha Atención"
                            v-model="form.FechaAtencion"
                            hide-details="auto"
                            @keyup.enter="getData()"
                            @change="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <v-autocomplete dense outlined clearable
                            :items="serviciosPorTipo"
                            label="Servicio"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            @change="getData()"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            :loading="loading"
                            class="elevation-2 rounded mb-2"
                        >
                            <template v-slot:[`item.FechaAtencion`]="{ item }" >
                                {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                            </template>

                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon @click="onSelect(item)"
                                    :loading="selecting===item.IdAtencion"
                                    :disabled="selecting!==-1"
                                >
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
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="5"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {

    data() {
        return {
            icon: 'mdi-file-search-outline',
            title: 'SELECCIONAR ATENCIÓN',
            apiResource: '/his/buscar/atenciones',
            dialog: false,
            loading: false,
            selecting: -1,

            form: new Form({
                FechaAtencion: null,
                IdCuenta: null,
                IdServicio: null,
            }),

            action: null,

            items: [],

            headers: [
                { text: '', value: 'actions', width: '50', align: 'center'  },
                { text: 'N° Cuenta', value: 'IdCuenta', width: '100', align: 'center' },
                { text: 'F. Atención', value: 'FechaAtencion', width: '100', align: 'center' },
                { text: 'Servicio', value: 'ServicioIngreso' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'ID HIS', value: 'IdHis', align: 'center' },
            ],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            loadingData: false,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosPorTipo() {
            return this.servicios.filter(x => x.IdTipoServicio==1)
        },
    },

    methods: {
        open(){
            this.form.clear()
            this.dialog = true
            if(!this.loadingData) this.getData()
        },

        close(){
            this.dialog = false
            this.action = null
        },

        async onSelect(item){
            const data = {
                IdAtencion: item.IdAtencion,
            }
            this.$emit('selected', data)
            this.close()
        },

        async getData(resetPage=true) {
            this.loadingData = false
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loadingData = true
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
    .custom-text.field >>> .v-input__append-inner {
        margin-top: 4px;
    }
</style>
