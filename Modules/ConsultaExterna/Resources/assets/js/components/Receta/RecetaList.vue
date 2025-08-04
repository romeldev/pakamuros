<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-1"
                icon
                @click="clickCrud('create', null, null)"
                v-if="!readonly"
                title="Nueva Receta"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0" v-if="items.length"></v-divider>
        <v-card-text class="pa-0" v-if="items.length">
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

                                        <!-- <v-list-item-subtitle
                                        class="text--primary"
                                        v-text="item.headline"
                                        ></v-list-item-subtitle>
                                        <v-list-item-subtitle v-text="item.subtitle"></v-list-item-subtitle> -->
                                    </v-list-item-content>

                                    <v-list-item-action>
                                        <div>
                                            <v-chip outlined x-small> DX: {{ diagnostico(detalle.IdDiagnostico).Codigo }}</v-chip>
    
                                            <!-- <v-btn small icon color="warning" title="Receta especial estupefacientes y psicotropicos" @click="goRecetaPsico(item.IdReceta, detalle.IdItem)">
                                                <v-icon>mdi-file-certificate-outline</v-icon>
                                            </v-btn> -->
                                        </div>
                                    </v-list-item-action>
                                </v-list-item>

                                <!-- <v-divider
                                    v-if="index < items.length - 1"
                                    :key="index"
                                ></v-divider> -->
                            </template>
                        </v-list>
                    </td>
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

                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small outlined
                        :color="item.EstadoColor"
                    >{{ item.Estado }}</v-chip>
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
                            <v-list-item @click="generaPrescripcion(item)">
                                <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-book-open-outline</v-icon>
                                            Prescripción
                                        </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="!readonly && !item.EsRecetaEspecial" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickCrud('anular', item, index )" v-if="!readonly && item.EsRecetaEspecial" :disabled="item.IdEstado!=1">
                                <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-arrow-left-top-bold</v-icon>
                                            Anular
                                        </v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item @click="$showReport(`receta-medicamentos/${item.IdReceta}`)">
                                <v-list-item-title>
                                    <v-icon left color="red darken-3">mdi-file-pdf-box</v-icon>
                                    Receta
                                </v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="$showReport(`receta-indicaciones/${item.IdReceta}`)">
                                <v-list-item-title>
                                    <v-icon left color="red darken-3">mdi-file-pdf-box</v-icon>
                                    Indicaciones
                                </v-list-item-title>
                            </v-list-item> -->
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean, default: false },

        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },

        SecuenciaEstancia: { type:  Number },
        IdEvolucion: { type: Number },

        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'RECETAS - MEDICAMENTOS',
            // loading: false,
            apiResource: '/common/receta-farms',

            form: new Form({

            }),

            headers: [
                { text: 'Código', value: 'IdReceta' },
                { text: 'Tipo', value: 'TipoRecetaAtencion' },
                { text: 'Fecha Regsitro', value: 'Fecha' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                // { text: 'Punto', value: 'PuntoCarga' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],

            // items: [],
        }
    },

    mounted() {
        // this.getData()
    },

    computed:{
        _items(){
            return this.items.sort((a,b) => a.IdReceta - b.IdReceta)
        }
    },

    methods: {
        goRecetaPsico(IdReceta, IdItem) {
            const codigo = `${IdReceta}-${IdItem}`
            window.open(`/common/receta-psico/${codigo}`,'_blank');
        },

        diagnostico(id) {
            return this.diagnosticos.find(x => x.IdDiagnostico == id) || {}
        },

        clickCrud(action='create', item=null, index=null) {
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
                }
            }else {
                item = JSON.parse(JSON.stringify(item))
            }

            this.$emit('click:crud', { action, item, index })
        },

        updateItem({action, item , index}){

            if(action=='create'){
                this.items.unshift(...item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1)
            } else if(action=='anular'){
                const foundIndex = this.items.findIndex(x => x.IdReceta == item.IdReceta)
                this.items.splice(foundIndex, 1, item)
            }else if(action=='edit'){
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

        $showReport(resource) {
            window.open(`/reporte/${resource}`,'_blank');
        },
    }
}
</script>

<style scoped>
    .custom-table >>> .v-data-table__expanded__content {
        box-shadow: none !important;
    }
</style>
