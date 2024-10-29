<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-btn small icon color="primary" class="ml-1"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <v-row>
                <v-col cols="12" sm="12" md="12">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.Apertura`]="{ item }" >
                            <template v-if="item.FechaApertura">
                                <span>
                                    {{ $moment(item.FechaAtencion).format('DD/MM/YYYY HH:mm') }}
                                </span>
                                <br>
                                <span>
                                    {{ item.UsuarioApertura }}
                                </span>
                            </template>
                        </template>
                        <template v-slot:[`item.Cierre`]="{ item }" >
                            <template v-if="item.FechaCierre">
                                <span>
                                    {{ $moment(item.FechaCierre).format('DD/MM/YYYY HH:mm') }}
                                </span>
                                <br>
                                <span>
                                    {{ item.UsuarioCierre }}
                                </span>
                            </template>
                        </template>
                        <template v-slot:[`item.opciones`]="{ item }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        :loading="opening==item.IdPeriodo|| closing==item.IdPeriodo"
                                        :disabled="opening!=-1 || closing!=-1"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>

                                    <v-list-item @click="abrir(item)" v-if="item.FechaApertura==null">
                                        <v-list-item-title class="cyan--text">
                                            <v-icon small class="cyan--text" left>mdi-door-open</v-icon>
                                            Abrir
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="cerrar(item)" v-if="item.FechaCierre==null">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-door-closed-lock</v-icon>
                                            Cerrar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="reapertura(item)" v-if="item.FechaApertura!=null && item.FechaCierre!=null">
                                        <v-list-item-title class="purple--text">
                                            <v-icon small class="purple--text" left>mdi-lock-percent-open-variant-outline</v-icon>
                                            Re-Apertura
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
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
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calendar',
            title: 'PERIODOS',
            loading: false,
            apiResource: '/sis/periodos',

            form: new Form({

            }),

            headers: [
                { text: 'ID', value: 'IdPeriodo', align: 'center' },
                { text: 'Año', value: 'Anio', align: 'center' },
                { text: 'Mes', value: 'DescripcionMes', align: 'center' },
                { text: 'Correlativo', value: 'Correlativo', align: 'center' },
                { text: 'Apertura', value: 'Apertura', align: 'center' },
                { text: 'Cierre', value: 'Cierre', align: 'center' },
                { text: 'Acciones', value: 'opciones', width: 80, align: 'center' },
            ],

            items: [],

            opening: -1,
            closing: -1,

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', { action, item })
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdPeriodo == item.IdPeriodo)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdPeriodo == item.IdPeriodo)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    page: this.page,
                    itemsPerPage: this.itemsPerPage
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async abrir(periodo) {
            if( !confirm(`¿Desea abrir el periodo de ${periodo.DescripcionMes} del ${periodo.Anio}?`) ) return
            try {
                this.opening = periodo.IdPeriodo
                const {data} = await axios.put(`${this.apiResource}/${periodo.IdPeriodo}/abrir`)
                this.$toast('success', 'Periodo aperturado!' )
                const foundIndex = this.items.findIndex(x => x.IdPeriodo == periodo.IdPeriodo)
                this.items.splice(foundIndex, 1, data.data)
            } catch (error) {
                if(error.response?.status==422){
                    const errors = error.response.data.errors
                    if(errors.OtroPeriodoAbierto) this.$toast('error', errors.OtroPeriodoAbierto.join("\n"))
                }else {
                    this.$toast('error', 'Ocurrion un error al aperturar el periodo')
                }
            } finally {
                this.opening = -1
            }
        },

        async cerrar(periodo) {
            if( !confirm(`¿Desea cerrar el periodo de ${periodo.DescripcionMes} del ${periodo.Anio}?`) ) return
            try {
                this.closing = periodo.IdPeriodo
                const {data} = await axios.put(`${this.apiResource}/${periodo.IdPeriodo}/cerrar`)
                this.$toast('success', 'Periodo cerrado!' )
                const foundIndex = this.items.findIndex(x => x.IdPeriodo == periodo.IdPeriodo)
                this.items.splice(foundIndex, 1, data.data)
            } catch (error) {
                if(error.response?.status==422){
                    const errors = error.response.data.errors
                    if(errors.PeriodoSinApertura) this.$toast('error', errors.PeriodoSinApertura.join("\n"))
                }else {
                    this.$toast('error', 'Ocurrion un error al cerrar el periodo')
                }
            } finally {
                this.closing = -1
            }
        },

        async reapertura(periodo) {
            if( !confirm(`¿Desea volver a aperturar el periodo de ${periodo.DescripcionMes} del ${periodo.Anio}?`) ) return
            try {
                this.closing = periodo.IdPeriodo
                const {data} = await axios.put(`${this.apiResource}/${periodo.IdPeriodo}/reapertura`)
                this.$toast('success', 'Periodo aperturado!' )
                const foundIndex = this.items.findIndex(x => x.IdPeriodo == periodo.IdPeriodo)
                this.items.splice(foundIndex, 1, data.data)
            } catch (error) {
                if(error.response?.status==422){
                    const errors = error.response.data.errors
                    if(errors.OtroPeriodoAbierto) this.$toast('error', errors.OtroPeriodoAbierto.join("\n"))
                }else {
                    this.$toast('error', 'Ocurrion un error al cerrar el periodo')
                }
            } finally {
                this.closing = -1
            }
        },
    }
}
</script>

<style>

</style>
