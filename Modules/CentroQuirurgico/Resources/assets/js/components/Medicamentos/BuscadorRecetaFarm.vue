<template>
    <div class="text-center">
        <v-menu v-model="menu" :close-on-content-click="false" :close-on-press-espace="true" :nudge-width="width"
            offset-y>
            <template v-slot:activator="{ on, attrs }">
                <v-btn color="info" dark v-bind="attrs" v-on="on" rounded small >
                    <v-icon>mdi-magnify</v-icon>Agregar medicamentos para el monitoreo
                </v-btn>
            </template>

            <v-card>
                <v-card-title>
                    <v-text-field dense solo class="select-prepend" type="search" autofocus ref="search"
                        placeholder="Buscar" v-model="form.search" @keydown.stop="onKeyDown" @keyup.enter="getData()"
                        hide-details="auto" :error="form.errors.has('search')"
                        :error-messages="form.errors.get('search')"></v-text-field>
                </v-card-title>

                <v-card-text class="pa-0">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" item-key="idReceta"
                        @click:row="selectItem" disable-sort disable-filter disable-pagination hide-default-footer
                        mobile-breakpoint="0" height="300px">
                        <template v-slot:[`item.SaldoCantidad`]="{ item }">
                            {{ item.SaldoCantidad | decimal(0) }}
                        </template>

                    </v-data-table>
                </v-card-text>
                <v-card-actions>
                    <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="7"
                        @input="getData(false)"></v-pagination>
                </v-card-actions>
            </v-card>
        </v-menu>
    </div>
</template>


<script>
import { mapState, mapGetters } from 'vuex'
export default {

    // props: {
    //     width: { type: Number, default: 500 },
    //     closeAfterSelect: { type: Boolean, default: false },
    //     recetas: Array,
    // },
     props: {
       // atencion: { type: Object, default: () => { } },
        width: { type: Number, default: 500 },
        closeAfterSelect: { type: Boolean, default: false },
        recetas: Array,
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            menu: false,
          //  apiResource: '/common/search/recetas',
            apiResource: '/cqx/search/recetas',



            form: new
                Form({
                    search: null,
                }),

            loading: false,

            items: [],

            allowEscKey: true,

            canFetch: false,

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,



            headers: [
                // { text: 'idReceta', value: 'idReceta' },
                { text: 'idCuentaAtencion', value: 'idCuentaAtencion' },
                { text: 'IdReceta', value: 'idReceta' },
                { text: 'Nombre', value: 'Nombre' },
                { text: 'IdVia', value: 'IdVia' },
                { text: 'Via', value: 'Via' },
                { text: 'DosisUnitaria', value: 'DosisUnitaria' },
            ],
            colorMap: {} // Aquí guardaremos los colores asignados
        }
    },
    mounted() {
       // console.log("Recetas en el BuscadorRecetaFarm:", this.recetas);
    },

    watch: {
        menu(value) {
            this.clearData()
        },

        'form.search'() {
            this.allowEscKey = true; // establece la variable de estado en true cuando se escribe texto
        }
    },
   computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,

            atencion: (state) => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.cqx.atencion.atencion.Estancias,
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),
        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.FechaRegistro) - new Date(a.FechaRegistro));
        },

    },



    methods: {

        onSelect(item) {
            this.$emit('select', item)

            if (this.closeAfterSelect) {
                this.menu = false
            }
        },
        selectItem(item) {
            if (!item || Object.keys(item).length === 0) {
                console.warn(" La receta seleccionada está vacía:", item);
                return;
            }
            this.$emit("receta-seleccionada", { ...item }); // Emitimos una copia del objeto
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

        async getData(resetPage = true) {
            if (this.canFetch == false) return (this.canFetch = true);
            if (resetPage) this.page = 1;

            try {
                this.loading = true;
                this.form.IdAtencion = this.atencion?.IdAtencion || null;
                this.form.clear();
                const params = {
                    ...this.form.data(),
                    page: this.page,
                };

                const { data } = await this.form.get(`${this.apiResource}`, { params });

                console.log("Datos recibidos:", data);

                // Transformar los datos correctamente
                //  this.items = data.data;
                // this.pageCount = data.meta.last_page;
                this.items = data.data.flatMap(item =>
                    item.Detalles.map(detalle => ({
                        idReceta: item.IdReceta,  // Ahora accede correctamente a la receta
                        idCuentaAtencion: item.IdCuenta,
                        Nombre: detalle.Nombre,
                        DosisUnitaria: detalle.DosisUnitaria,
                        IdVia: detalle.IdVia,
                        Via: detalle.Via,
                        Cantidad: detalle.Cantidad,
                        Observaciones: detalle.Observaciones,
                        Precio: detalle.Precio,
                        IdItem: detalle.IdItem
                    }))
                );

                this.pageCount = data.meta.last_page;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loading = false;
            }
        },
    }
}
</script>

<style scoped>
.select-prepend>.v-input__prepend-outer {
    margin-top: 0px !important;
}


.table-detail {
    padding: 0px !important;
}
</style>
