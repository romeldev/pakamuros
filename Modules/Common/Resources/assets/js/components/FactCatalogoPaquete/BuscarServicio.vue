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

            <v-card-text>
                <v-row>
                    <v-col cols="3">
                        <v-text-field dense outlined placeholder="Código" v-model="form.CodigoDet" hide-details="auto"
                            @keyup.enter="getData()"></v-text-field>
                    </v-col>
                    <v-col cols="9">
                        <v-text-field dense outlined placeholder="Descripción" v-model="form.nombreProducto"
                            hide-details="auto" @keyup.enter="getData()"></v-text-field>
                    </v-col>
                </v-row>

                <v-data-table dense :headers="headers" :items="items" disable-pagination disable-filtering
                    disable-sort :loading="loading" :search.sync="search" mobile-breakpoint="0" hide-default-footer>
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
                    @input="getData(false)"></v-pagination>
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
                { text: '', value: 'Select', width: 40 },
                // { text: 'Pto. C', value: 'idPuntoCarga', width: 120, align: 'center'},
                { text: 'Codigo', value: 'CodigoDet', width: 120 },
                // { text: 'Codigo', value: 'idProducto', width: 120 },
                { text: 'Nombre', value: 'nombreProducto' },
                { text: 'Precio', value: 'Precio', width: 40 },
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
