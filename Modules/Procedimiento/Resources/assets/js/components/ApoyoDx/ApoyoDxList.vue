<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-menu offset-y v-if="!readonly">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn small color="primary"
                        v-bind="attrs"
                        v-on="on"
                        icon
                        class="ml-1"
                    >
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
                </template>

                <v-list dense>
                    <v-list-item
                        v-for="(puntoCarga, key) in puntosOrdenesMedicas"
                        :key="key"
                        link
                        @click="clickCrud('create', null, null, puntoCarga)"
                    >
                        <v-list-item-title>{{ puntoCarga.text }}</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>

        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                show-expand
                item-key="IdReceta"
                class="custom-table"
            >
                <template v-slot:expanded-item="{ headers, item }" >
                    <td :colspan="headers.length" class="px-0">
                        <v-list dense>
                            <template v-for="(detalle) in item.Detalles">
                                <v-list-item :key="detalle.IdItem">
                                    <v-list-item-content>
                                        <v-list-item-title>
                                            {{ detalle.Nombre }}
                                        </v-list-item-title>
                                    </v-list-item-content>

                                    <v-list-item-action>
                                        <v-chip outlined x-small> DX: {{ diagnostico(detalle.IdDiagnostico).Codigo }}</v-chip>
                                    </v-list-item-action>
                                </v-list-item>
                            </template>
                        </v-list>
                    </td>
                </template>

                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small outlined
                        :color="item.EstadoColor">
                        {{item.Estado}}
                    </v-chip>
                </template>
                <template v-slot:[`item.Seguimiento`]="{ item }" >
                    <v-chip x-small outlined v-if="item.Seguimiento"
                        :color="item.SeguimientoColor">
                        {{ item.Seguimiento }}
                    </v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y tabindex="-1">
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                tabindex="-1"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readonly" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaTicket(item)">
                                <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-ticket-account</v-icon>
                                            Ticket
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readonly" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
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
        readonly: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdMedico: { type: Number, default: null },

        SecuenciaEstancia: { type: Number, default: null },
        IdEvolucion: { type: Number, default: null },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-ab-testing',
            title: 'SOLICITUDES - APOYO DX Y PROCEDIMIENTOS ',
            apiResource: '/common/receta-servs',

            form: new Form({

            }),

            itemsMenu: [
                { title: 'Click Me' },
                { title: 'Click Me' },
                { title: 'Click Me' },
                { title: 'Click Me 2' },
            ],

            headers: [
                { text: 'Código', value: 'IdReceta', align: 'center' },
                { text: 'Fecha Registro', value: 'Fecha', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Seguimiento', value: 'Seguimiento', align: 'center' },
                { text: 'Punto Carga', value: 'PuntoCarga' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),
    },

    methods: {
        diagnostico(id) {
            return this.diagnosticos.find(x => x.IdDiagnostico == id) || {}
        },

        clickCrud(action='create', item=null, index=null, puntoCarga) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: puntoCarga.value,
                    PuntoCarga: puntoCarga.text,
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    Detalles: [],
                    IdCuenta: this.atencion.IdCuenta,
                    IdAtencion: this.atencion.IdAtencion,
                    SecuenciaEstancia: this.SecuenciaEstancia,
                    IdEvolucion: this.IdEvolucion,
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            this.$emit('click:crud', { action, item, index })
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.atencion.IdAtencion,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.loading = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            }
        },

        generaTicket(item) {
            window.open(`/common/receta-servs/${item.IdReceta}/ticket`,'_blank');
        },

    }
}
</script>

<style scoped>
    .custom-table >>> .v-data-table__expanded__content {
        box-shadow: none !important;
    }
</style>
