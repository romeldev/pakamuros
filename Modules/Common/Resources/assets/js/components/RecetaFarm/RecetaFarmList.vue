<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            {{ title }}
            <!-- Evo: {{IdEvolucion}} -->

            <!--v-btn x-small color="primary"
                rounded
                @click="clickCrud('create', null, null)"
                v-if="!readMode"
            >
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn-->
            <BtnNew :byTypeReceta="byTypeReceta"
                    :tiposReceta="_tiposReceta"
                    :readMode="readMode"
                    :IdTipoRecetaAtencion="IdTipoRecetaAtencion"
                    @click:crud="clickCrud($event)" />
            <v-spacer></v-spacer>
            <v-btn class="error" x-small
                @click="$refs.recetaHistory.open()"
                v-if="existeHistorial"
            >
                <v-icon small left>mdi-timeline</v-icon>Historial
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length">
            <v-data-table dense
                :headers="headers"
                :items="_items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                show-expand 
                item-key="IdReceta" 
            >   
                <!--template v-slot:[`item.IdReceta`]="{ item}">
                    {{ item.IdReceta }}
                    <v-chip
                        v-if="item.IdTipoRecetaAtencion"
                        x-small
                        class="m-0 ml-3"
                        color="orange"
                        outlined
                        >
                        {{ item.TipoRecetaAtencion }}
                    </v-chip>
                </template-->
                <template v-slot:expanded-item="{ headers, item }">
                    <td :colspan="headers.length" class="px-0">
                        <v-list dense>
                            <template v-for="(detalle, index) in item.Detalles">
                                <v-list-item :key="detalle.IdItem">
                                    <v-list-item-content>
                                        <v-list-item-title>
                                            {{ detalle.Nombre }} ({{ detalle.Cantidad }} {{ detalle.UnidadMedida }})
                                        </v-list-item-title>
                                        <!-- <v-list-item-subtitle>
                                            {{ detalle.Indicacion }}
                                        </v-list-item-subtitle> -->
                                    </v-list-item-content>
                                    <v-list-item-action>
                                        <v-chip x-small outlined>
                                            DX: {{ diagnostico(detalle.IdDiagnostico)?.Codigo || 'N/A' }}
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

                <template v-slot:[`item.TipoRecetaAtencion`]="{ item }" >
                    {{ item.TipoRecetaAtencion }}
                    <v-chip v-if="item.EsRecetaEspecial" x-small
                        color="orange"
                        text-color="white"
                    >
                        {{ item.RecetaEspecialCorrelativo }}
                    </v-chip>
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small outlined
                        :color="item.EstadoColor"
                    >{{ item.Estado }}</v-chip>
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
                            <v-list-item @click="clickCrud({action:'show', item, index })">
                                <v-icon small left>mdi-eye</v-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <!-- Solo se puede modificar si el estado esta en Registrado = 1 -->
                            <v-list-item @click="clickCrud({action:'edit', item, index })" v-if="!readMode" :disabled="item.IdEstado!=1">
                                <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                <v-list-item-title class="success--text">Editar</v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item @click="generaTicket(item)">
                                <v-list-item-title>
                                    <v-icon left>mdi-receipt</v-icon>
                                    Ticket
                                </v-list-item-title>
                            </v-list-item> -->
                            <v-list-item @click="generaPrescripcion(item)">
                                <v-icon class="primary--text" small left>mdi-book-open-outline</v-icon>
                                <v-list-item-title class="primary--text">Prescripción</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud({action:'delete', item, index })" v-if="!readMode /*&& !item.EsRecetaEspecial*/" :disabled="item.IdEstado!=1">
                                <v-icon class="error--text" small left>mdi-delete</v-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud({action:'anular', item, index })" v-if="!readMode && item.EsRecetaEspecial" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="error--text">
                                    <v-icon small class="error--text" left>mdi-arrow-left-top-bold</v-icon>
                                    Anular
                                </v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
        <RecetaHistory :IdEvolucion="IdEvolucion" :evoluciones="evoluciones" ref="recetaHistory"/>
    </v-card>
</template>

<script>
import RecetaHistory from './RecetaHistory.vue'
import BtnNew from './BtnNew.vue';

export default {
    props: {
        readMode: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },

        SecuenciaEstancia: { type:  Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },

        evoluciones: { type: Array, default: () => [] },

        tiposReceta: { type: Array, default: () => [] },
        byTypeReceta: { type: Boolean, default: false },
        title: { type:String, default: 'RECETAS - MEDICAMENTOS' },
        IdTipoRecetaAtencion: { type: Number},
        
    },

    components:{
        RecetaHistory,
        BtnNew,
    },

    data() {
        return {
            icon: 'mdi-pill',
            //title: 'RECETAS - MEDICAMENTOS',
            // loading: false,
            apiResource: '/common/receta-farms',

            form: new Form({

            }),

            headers: [
                { text: '', value: 'data-table-expand', align: 'center' },
                { text: 'Código', value: 'IdReceta', align: 'center' },
                { text: 'Tipo', value: 'TipoRecetaAtencion', align: 'center' },
                { text: 'Fecha Registro', value: 'Fecha', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Punto Carga', value: 'PuntoCarga', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            DISPOSITIVOSMEDICOS : 4,

            // items: [],
        }
    },

    mounted() {        
    },

    computed:{

        existeHistorial(){
            return this.evoluciones.some(item => item.RecetasFarm.length > 0);
        },

        _items(){
            if(this.IdTipoRecetaAtencion == this.DISPOSITIVOSMEDICOS)
                this.items.filter( item => item.IdTipoRecetaAtencion == this.DISPOSITIVOSMEDICOS)
            else
                this.items.filter( item => item.IdTipoRecetaAtencion != this.DISPOSITIVOSMEDICOS)

            return this.items.sort((a,b) => a.IdReceta - b.IdReceta)
        },

        _tiposReceta(){
            return this.tiposReceta?.filter( item => !['DM','E'].includes(item.Codigo))
        }
    },

    methods: {
            diagnostico(id) {
        return this.diagnosticos.find(x => x.IdDiagnostico == id) || {};
    },
        clickCrud({action='create', item=null, index=null, idTipoRecetaAtencion=null}) {
            if(action=='create'){
                item = {
                    IdReceta: null,
                    Fecha: null,
                    IdPuntoCarga: 5,
                    PuntoCarga: 'Farmacia',
                    IdServicio: this.IdServicio,
                    IdMedico: this.IdMedico,
                    IdEstado: 1,
                    IdCuenta: this.atencion.IdCuenta,
                    IdAtencion: this.atencion.IdAtencion,
                    SecuenciaEstancia: this.SecuenciaEstancia,
                    IdEvolucion: this.IdEvolucion,
                    Detalles: [],
                    IdTipoRecetaAtencion: !this.byTypeReceta ? this.IdTipoRecetaAtencion : idTipoRecetaAtencion,
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }            
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(...item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if(action=='anular'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            } else if(action=='edit'){

                if(item.length == 1){
                    this.items.splice(index, 1, item[0])
                }else{
                    const itemEdit = this.items[index]
                    const indexNew = item.findIndex(item => item.IdReceta == itemEdit.IdReceta)
                    this.items.splice(index, 1, item[indexNew])
                    item.splice(indexNew , 1)
                    this.items.unshift(...item)
                }
                //const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                //this.items.splice(foundIndex, 1, item)
            }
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

        generaTicket(item) {
            window.open(`/common/receta-farms/${item.IdReceta}/ticket`,'_blank');
        },

        generaPrescripcion(item) {
            window.open(`/common/receta-farms/${item.IdReceta}/prescripcion`,'_blank');
        },
    }
}
</script>

<style>

</style>
