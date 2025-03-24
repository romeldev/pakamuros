<template>
    <div class="text-center">
        <v-menu
            v-model="menu"
            :close-on-content-click="false"
            :close-on-press-espace="true"
            :nudge-width="width"
            offset-y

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
                    <v-text-field dense solo
                        class="select-prepend"
                        type="search"
                        autofocus
                        ref="search"
                        placeholder="Buscar"
                        v-model="form.search"
                        @keydown.stop="onKeyDown"
                        @keyup.enter="getData()"
                        hide-details="auto"
                        :error="form.errors.has('search')"
                        :error-messages="form.errors.get('search')"
                    ></v-text-field>
                </v-card-title>

                <v-card-text class="pa-0">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        item-key="IdDiagnostico"
                        @click:row="onSelect"

                        disable-sort
                        disable-filter
                        disable-pagination
                        hide-default-footer
                        mobile-breakpoint="0"

                        fixed-header
                        height="300px"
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
        </v-menu>
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'

export default {

    props: {
        width: { type: Number, default: 500 },
        closeAfterSelect: { type: Boolean, default: false },

    },
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },


    data() {
        return {
            menu: false,
            apiResource: '/cqx/search/insumos',

            form: new Form({
                search: null,
                IdAtencion: null
            }),

            loading: false,

            items: [],

            allowEscKey: true,

            canFetch: false,

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
            
            { text: "IdReceta", value: "IdReceta" }, 
            { text: "Descripción", value: "Detalles[0].Nombre" }, 
            ],
        }
    },

    watch: {
        menu(value) {
            this.clearData()
        },

        'form.search'() {
            this.allowEscKey = true; // establece la variable de estado en true cuando se escribe texto
        },
        
    },
    
    computed: {
        ...mapState({
            programacion: state => state.cqx.atencion.programacion,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,

            tiposRecuentoGasas: state => state.cqx.meta.tiposRecuentoGasas,
            tiposDrenaje: state => state.cqx.meta.tiposDrenaje,

            atencion: state => state.cqx.atencion.data,

            paciente: (state) => state.cqx.atencion.data.Paciente || {},
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe

        }),

    },


    methods: {

        onSelect(item) {
            this.$emit('select', item)

            if (this.closeAfterSelect) {
                this.menu = false
            }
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
                const params = {
                    ...this.form.data(),
                    page: this.page,
                }

                const {data} = await this.form.get(`${this.apiResource}`, {params})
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


    .table-detail {
        padding: 0px !important;
    }

</style>
