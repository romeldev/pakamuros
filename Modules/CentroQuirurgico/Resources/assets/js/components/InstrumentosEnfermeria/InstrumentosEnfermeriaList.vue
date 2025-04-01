<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <!-- <v-btn @click="$refs.SignosVitalesGrafica.open()" x-small class="ml-3" color="warning" text>
                <v-icon left>mdi-chart-line</v-icon> Grafica
            </v-btn> -->
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="items" disable-filtering disable-sort :loading="loading">
                <template v-slot:[`item.FechaRegistro`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index)">
                                <v-list-item-icon>
                                    <v-icon>mdi-eye</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)">
                                <v-list-item-icon>
                                    <v-icon>mdi-pencil</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)">
                                <v-list-item-icon>
                                    <v-icon color="error">mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
    },

    data() {
        return {
            icon: '',
            title: 'LISTADO DE INSTRUMENTOS',
            loading: false,
            item: null,
            apiResource: '/cqx/instrumento-enfermeria',
            items: [],


            headers: [
                { text: 'Id', value: 'IdInstrumentoEnfermeria' },
                { text: 'IdProgramacion', value: 'IdProgramacion' },
               // { text: 'FechaRegistro', value: 'FechaRegistro' },
                { text: '', value: 'actions' },
            ],
            items: [],
            itemsLoaded: false,
            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
    },
    computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,

            //  atencion: (state) => state.cqx.atencion.atencion,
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

        clickCrud(action = 'create', item = null, index = null) {
            console.log("✅ clickCrud ejecutado. Datos enviados:", { action, item, index });
            this.$emit('click:crud', { action, item, index });
        },

        async getData() {
            try {
                this.loading = true;
                const params = {};
                console.log("Realizando petición a:", this.apiResource);
                console.log("Parámetros enviados:", params);
                const { data } = await this.form.get(this.apiResource, { params });
                console.log("Datos recibidos:", data); // Verifica la estructura de la respuesta
                this.items = data.data; // ¿La propiedad 'data' es correcta?
                this.itemsLoaded = true;
            } catch (error) {
                console.error(error.message);
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {

            }
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
                this.$emit('submited', { item: item, action: action })
                this.getData()
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdInstrumentoEnfermeria == item.IdInstrumentoEnfermeria)
                this.items.splice(foundIndex, 1)
                this.$emit('submited', { item: item, action: action })
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdInstrumentoEnfermeria == item.IdInstrumentoEnfermeria)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style></style>
