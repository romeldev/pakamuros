<template>
    <v-dialog v-model="dialog" persistent scrollable width="850">
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }} - {{ titleADD }}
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
                    <v-col cols="12" class="mb-2">
                        <v-data-table dense :headers="headers" :items="items" disable-pagination disable-filtering class="elevation-2 rounded"
                            disable-sort :loading="loading" :search.sync="search" hide-default-footer>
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
                        <v-pagination v-model="page" :length="pageCount" total-visible="7"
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
                    @input="getData(false)"></v-pagination>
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
        serviciospuntocarga: {
            type: Array,
            default: () => [],
        },
        IdPuntoCarga: {
            type: Number,
            required: true, // Hacemos que idPuntoCarga sea requerido
        },
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'SERVICIOS',
            apiResource: '/common/search/serviciosPaquetes',
            loading: false,
            dialog: false,

            headers: [
                { text: '', value: 'Select', width: 40, align: 'center' },
                // { text: 'Pto. C', value: 'idPuntoCarga', width: 120, align: 'center'},
                { text: 'Código', value: 'CodigoDet', width: 120, align: 'center' },
                // { text: 'Codigo', value: 'idProducto', width: 120 },
                { text: 'Nombre', value: 'nombreProducto' },
                { text: 'Precio', value: 'Precio', width: 40, align: 'center' },
            ],

            form: new Form({
                idProducto: null,
                CodigoDet: null,
                nombreProducto: null,
            }),

            search: null,

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
            // medicamentos: [],

        }
    },
    // mounted() {
    //     this.getData()
    // },

    computed: {
        titleADD() {
            // Encontramos el texto correspondiente a 'ptoCarga' en headers
            const ptoCargaText = this.items.length > 0 ? this.items[0].ptoCarga : 'Cargando';

            // Puedes usar la prop para construir el título
            return `${ptoCargaText}: ${this.IdPuntoCarga || 'Selecciona un Punto de Carga'}`;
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
        },

        async getData(resetPage = true) {
            if (resetPage) this.page = 1;
            try {
                this.loading = true;
                this.items = [];
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                    service: 'serviciospuntocarga',
                    //------------------------------------------------------------------
                    IdPuntoCarga: this.IdPuntoCarga,  // Añadimos el IdPuntoCarga
                };
                const { data } = await axios.get(`/farmacia/common`, { params });
                this.items = data.data;
                this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page;
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },

    }
}
</script>

<style></style>
