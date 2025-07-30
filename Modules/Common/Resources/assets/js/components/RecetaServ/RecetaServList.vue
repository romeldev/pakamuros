<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            

            <v-menu offset-y v-if="!readMode">
                <template v-slot:activator="{ attrs, on }">
                    <v-btn small icon class="ml-1"
                        v-bind="attrs"
                        v-on="on"
                    >
                        <v-icon color="primary">mdi-plus</v-icon>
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
            <v-spacer></v-spacer>
            <v-btn class="ml-1 mt-1 error" x-small
                @click="$refs.solicitudHistory.open()"
                v-if="existeHistorial"
            >
                <v-icon small>mdi-timeline</v-icon>&nbsp;Historial
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length">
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
            >
            <template v-slot:expanded-item="{ headers, item }">
                <td :colspan="headers.length" class="px-0">
                    <v-list dense>
                        <template v-for="(detalle, index) in item.Detalles">
                            <v-list-item :key="index">
                                <v-list-item-content dense>
                                    <v-list-item-title>
                                        {{ detalle.Nombre || `Producto #${detalle.IdProducto}` }}
                                    </v-list-item-title>
                                    <!-- <v-list-item-subtitle>
                                        Cantidad: {{ detalle.Cantidad }} | 
                                        Precio: S/{{ detalle.Precio.toFixed(2) }}
                                    </v-list-item-subtitle> -->
                                </v-list-item-content>
                                <v-list-item-action>
                                    <v-chip x-small outlined class="mr-2">
                                        DX: {{ getDiagnosticoCode(detalle.IdDiagnostico) }}
                                    </v-chip>
                                </v-list-item-action>
                            </v-list-item>
                            <v-divider class="ma-0" v-if="index < item.Detalles.length - 1"></v-divider>
                        </template>
                    </v-list>
                </td>
            </template>
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small outlined
                        :color="item.EstadoColor"
                    >{{item.Estado}}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                            >
                                 <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index )">
                                <v-icon small left>mdi-eye</v-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="!readMode" :disabled="item.IdEstado!=1">
                                <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                <v-list-item-title class="success--text">Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="generaTicket(item)">
                                <v-icon class="primary--text" small left>mdi-printer</v-icon>
                                <v-list-item-title class="primary--text">Ticket</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readMode" :disabled="item.IdEstado!=1">
                                <v-icon class="error--text" small left>mdi-delete</v-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
        <SolicitudHistory :evoluciones="evoluciones" :IdEvolucion="IdEvolucion" ref="solicitudHistory"/>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import SolicitudHistory from './SolicitudHistory.vue'

export default {
    props: {
        readMode: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdMedico: { type: Number, default: null },

        SecuenciaEstancia: { type: Number, default: null },
        IdEvolucion: { type: Number, default: null },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        evoluciones: { type: Array, default: () => [] },
    },

    components:{
        SolicitudHistory
    },

    data() {
        return {
            icon: 'mdi-ab-testing',
            title: 'SOLICITUDES MÉDICAS',
            apiResource: '/common/receta-servs',

            form: new Form({

            }),

            headers: [
                { text: '', value: 'data-table-expand', align: 'center'  },
                { text: 'Código', value: 'IdReceta', align: 'center'  },
                { text: 'Fecha Registro', value: 'Fecha', align: 'center'  },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Punto Carga', value: 'PuntoCarga' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),

        existeHistorial(){
            return this.evoluciones.some(item => item.RecetasServ.length > 0)
        }
    },

    methods: {
            getDiagnosticoCode(idDiagnostico) {
                if (!idDiagnostico) return 'N/A';
                const diagnostico = this.diagnosticos.find(d => d.IdDiagnostico === idDiagnostico);
                return diagnostico?.Codigo || idDiagnostico; // Muestra el código o el ID si no existe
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
/* .v-data-table >>> .v-data-table__expanded__content { 
    box-shadow: none !important;
    background-color: #f5f5f5;  /* Fondo gris claro 
}*/
</style>
