<template>
    <v-card class="mx-auto" outlined>
        <v-card-title class="white--text info">
            BUSCAR FUAS
            <v-spacer></v-spacer>
            <v-btn fab
                icon
                @click="getData"
                class="white mb-n1 mt-n1"
                :loading="loading"
                small
            >
                <v-icon class="info--text">mdi-magnify</v-icon>
            </v-btn>
        </v-card-title>

        <v-card-text class="pt-3">
            <v-row>
                <!-- Fecha -->
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        outlined
                        type="date"
                        label="Desde"
                        v-model="filtro.FechaDesde"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <!-- Fecha -->
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        outlined
                        type="date"
                        label="Hasta"
                        v-model="filtro.FechaHasta"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <!-- Prestacion -->
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        outlined
                        type="number"
                        label="Código de servicio"
                        v-model="filtro.Prestacion"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <!-- Correlativo -->
                <v-col cols="12" sm="6">
                    <v-text-field
                        dense
                        outlined
                        type="Correlativo"
                        label="Correlativo"
                        v-model="filtro.Correlativo"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <!-- IdDigitador -->
                <!-- <v-col cols="12" sm="6">
                    <v-checkbox
                        dense
                        outlined
                        label="Yo digitador"
                        v-model="filtro.IdDigitador"
                        :value="$user().IdEmpleado"
                        hide-details="auto"
                    ></v-checkbox>
                </v-col> -->
            </v-row>
        </v-card-text>
        <v-divider class="my-0"></v-divider>
        <v-list class="py-0" dense>
            <v-card tile flat style="height: 50px;">
                <v-list-item style="height: 100%;">
                    <v-list-item-action>
                        <!-- btn checkbox -->
                        <span>
                            <v-btn icon color="info"
                                v-if="selectAll"
                                @click="onRemoveAll()"
                            >
                                <v-icon>mdi-checkbox-marked</v-icon>
                            </v-btn>
                            <v-btn icon
                                @click="onAddAll()"
                                v-else
                            >
                                <v-icon>mdi-checkbox-blank-outline</v-icon>
                            </v-btn>
                        </span>

                    </v-list-item-action>

                    <v-list-item-content>
                        <v-list-item-title>SELECCIONADOS ({{ selected.length }})</v-list-item-title>
                    </v-list-item-content>

                    <v-list-item-action>
                        <v-btn icon @click="onTransfer(selected)" v-if="selected.length > 0">
                            <v-icon color="info">
                                mdi-chevron-right
                            </v-icon>
                        </v-btn>
                    </v-list-item-action>
                </v-list-item>
            </v-card>
        </v-list>
        <v-divider class="my-0"></v-divider>

        <v-virtual-scroll :items="orderedItems" :item-height="50" height="364">
            <template v-slot:default="{ item }">
                <v-card tile flat style="height: 50px;">
                    <v-list-item dense style="height: 100%;">
                        <v-list-item-action>
                            <span>
                                <v-btn icon color="info"
                                    v-if="selected.some(i => i.id === item.id)"
                                    @click="onRemoveOne(item)"
                                >
                                    <v-icon>mdi-checkbox-marked</v-icon>
                                </v-btn>
                                <v-btn icon
                                    @click="onAddOne(item)"
                                    v-else
                                >
                                    <v-icon>mdi-checkbox-blank-outline</v-icon>
                                </v-btn>
                            </span>
                        </v-list-item-action>

                        <v-list-item-content>
                            <v-list-item-title>
                                <span>{{`${item.lot} - ${item.cor}`}}</span>
                                <v-chip label x-small class="ml-3">{{ item.ser }}</v-chip>
                            </v-list-item-title>
                            <v-list-item-subtitle>
                                <span class="text-truncate text-caption">{{ item.pac }}</span>
                            </v-list-item-subtitle>
                        </v-list-item-content>

                        <v-list-item-action>
                            <v-btn icon @click="onTransfer(item)">
                                <v-icon color="info">
                                    mdi-chevron-right
                                </v-icon>
                            </v-btn>
                        </v-list-item-action>
                    </v-list-item>
                </v-card>
            </template>
        </v-virtual-scroll>
        <v-divider class="my-0"></v-divider>
        <v-card-actions>
            <span class="text-caption">Resultados: {{ items.length }}</span>
        </v-card-actions>
    </v-card>
</template>
<script>
import FuaItem from './FuaItem.vue';
export default {
    components: {
        FuaItem
    },

    props: {
        excludes: {
            type: Array,
            default: () => []
        }
    },

    data() {
        return {
            apiResource: "/sis/v2/packages/search-fuas",

            loading: false,
            filtro: new Form({
                // FechaDesde: this.$moment('2025-04-10').format("YYYY-MM-DD"),
                // FechaHasta: this.$moment('2025-04-10').format("YYYY-MM-DD"),
                FechaDesde: this.$moment().format("YYYY-MM-DD"),
                FechaHasta: this.$moment().format("YYYY-MM-DD"),
                Prestacion: null,
                IdDigitador: null,
                Correlativo: null,
            }),

            items: [],
            selected: [],
            selectAll: false
        };
    },

    mounted() {
        console.log(this.$user().IdEmpleado)
    },

    computed: {
        orderedItems() {
            return this.items.sort((a, b) => {
                return a.lot - b.lot;
            });
        }
    },

    methods: {
        filterReset() {
            this.filtro.reset()
            this.items = [];
            this.selected = [];
            this.selectAll = false;
        },

        // para retornar elementos al listado de items
        addItems(newItems) {
            if (newItems && typeof newItems === "object" && !Array.isArray(newItems)) {
                newItems = [newItems];
            }

            for(const newItem of newItems) {

                // verificarmos que la fecha este en el rando de fechas del filtro
                let filtroFechaDesde = this.filtro.FechaDesde? this.$moment(this.filtro.FechaDesde) : null;
                let filtroFechaHasta = this.filtro.FechaHasta? this.$moment(this.filtro.FechaHasta) : null;
                if(filtroFechaDesde && filtroFechaHasta) {
                    const itemFecha = this.$moment(newItem.fat);
                    if (!itemFecha.isBetween(filtroFechaDesde, filtroFechaHasta, 'day', '[]')) {
                        console.warn('no add: fecha fuera de rango', itemFecha.format('YYYY-MM-DD'), filtroFechaDesde.format('YYYY-MM-DD'), filtroFechaHasta.format('YYYY-MM-DD'))
                        continue;
                    }
                }

                // verificar si es el mismo codigo de servicio que el que se filtra
                let filtroPrestacion = parseInt(this.filtro.Prestacion);
                if(isNaN(filtroPrestacion)) filtroPrestacion = null;
                if(filtroPrestacion != null) {
                    const itemPrestacion = parseInt(newItem.ser);
                    if(filtroPrestacion != itemPrestacion) {
                        console.warn('no add: prestancion diferente', itemPrestacion, filtroPrestacion)
                        continue;
                    }
                }

                // verificar si es el mismo digitador que el que se filtra
                let filtroIdDigitador = parseInt(this.filtro.IdDigitador);
                if(isNaN(filtroIdDigitador)) filtroIdDigitador = null;
                if(filtroIdDigitador != null) {
                    const itemIdDigitador = parseInt(newItem.dig);
                    if(filtroIdDigitador != itemIdDigitador) {
                        console.warn('no add: prestancion diferente', filtroIdDigitador, itemIdDigitador)
                        continue;
                    }
                }

                // verificamos si es el mismo correlativo que el que se filtra
                let filtroCorrelativo = parseInt(this.filtro.Correlativo);
                if(isNaN(filtroCorrelativo)) filtroCorrelativo = null;
                if(filtroCorrelativo != null) {
                    const itemCorrelativo = parseInt(newItem.cor);
                    if(filtroCorrelativo != itemCorrelativo) {
                        console.warn('no add: correlativo diferente', filtroCorrelativo, itemCorrelativo)
                        continue;
                    }
                }

                this.items.push(newItem);
            }

        },

        onAddAll() {
            this.selected = [...this.items];
            this.updateSelectAll();
        },

        onRemoveAll() {
            this.selected = [];
            this.updateSelectAll();
        },

        onAddOne(fua) {
            this.selected.push(fua);
            this.updateSelectAll();
        },

        onRemoveOne(fua) {
            this.selected = this.selected.filter(item => item.id !== fua.id);
            this.updateSelectAll();
        },

        updateSelectAll() {
            this.selectAll =  this.items.length > 0 && this.selected.length === this.items.length;
        },

        onTransfer(fuas) {
            // si es un objeto crear un array de un solo elemento
            if (fuas && typeof fuas === "object" && !Array.isArray(fuas)) {
                fuas = [fuas];
            }

            // Quitar todos los transferidos de la lista seleccionada
            const transferIds = fuas.map(fua => fua.id);
            this.selected = this.selected.filter(item => !transferIds.includes(item.id));

            // Quitar todos los transferidos de la lista de items
            this.items = this.items.filter(item => !transferIds.includes(item.id));

            this.updateSelectAll();

            this.$emit('onTransfer', fuas)
        },

        async getData() {
            try {
                this.loading = true;
                this.selected = [];
                this.items = [];
                this.updateSelectAll();
                const params = {
                    ...this.filtro.data(),
                    exceptions: this.excludes.map(item => item.id),
                }
                const { data } = await axios.post(`${this.apiResource}`, params);
                // this.items = data.data;

                this.addItems(data.data);

            } catch (error) {
                if (error.response?.status !== 422) {
                    this.$toast(
                        "error",
                        // "Error al consultar fuas pendientes de envio"
                        error.message
                    );
                }
            } finally {
                this.loading = false;
            }
        },
    }
};
</script>

<style>
</style>
