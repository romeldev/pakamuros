<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="green"
                        small text
                        @click="goReport()"
                    >
                        <v-icon left>mdi-file-excel</v-icon>
                        Reporte
                    </v-btn>

                    <v-btn color="primary"
                        small text
                        @click="clickOpenPreAdmin()"
                        v-if="registraPreAdmision"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        P.ADMISION
                    </v-btn>

                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- IdTriaje -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="ID Triaje"
                                v-model="form.IdTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdTriaje')"
                                :error-messages="form.errors.get('IdTriaje')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- ApellidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Paciente"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombres')"
                                :error-messages="form.errors.get('ApellidosNombres')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('Fecha')"
                                @keyup.enter="onSearch()"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text class="px-0 py-0">
            <v-data-table
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                :loading="loading"
                :options.sync="options"
                :footer-props="{
                    'items-per-page-options': pageOptions
                }"
                :server-items-length="totalItems"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.IdAtencion`]="{ item }" >
                    <v-chip small color="primary" v-if="item.IdAtencion" @click="$router.push({name: 'emer.atencion', params: {id: item.IdAtencion} })">
                        {{ item.IdAtencion }}
                    </v-chip>
                </template>

                <template v-slot:[`item.created_at`]="{ item }" >
                    {{ item.created_at | moment('DD/MM/YYYY H:mm')}}
                </template>
                <template v-slot:[`item.Servicio`]="{ item }" >
                    <span v-if="item.TipoAtencion==2">
                        {{ item.Servicio }}
                    </span>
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
                            <v-list-item @click="clickOpenPreAdmin('edit', item, index )"  v-if="registraPreAdmision">
                                <v-list-item-icon>
                                    <v-icon>mdi-file-document</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Pre - Admision</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickOpenSignosVitales('edit', item, index )" v-if="tomaSignosVitales">
                                <v-list-item-icon>
                                    <v-icon>mdi-heart-pulse</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Signos Vitales</v-list-item-title>
                            </v-list-item>

                            <v-list-item @click="clickOpenTriaje('edit', item, index )" v-if="realizaTriaje">
                                <v-list-item-icon>
                                    <v-icon>mdi-stethoscope </v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Triaje</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickOpenPreAdmin('delete', item, index )" v-if="registraPreAdmision && item.IdAtencion==null">
                                <v-list-item-icon>
                                    <v-icon color="error">mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>

import { mapGetters } from 'vuex'

export default {

    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
        IdServicioIngreso: {
            type: Number,
            require: true
        },
    },

    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'TRIAJES',

            loading: false,

            form: new Form({
                IdTriaje: null,
                IdTipoServicio: this.IdTipoServicio,
                NroDocumento: null,
                ApellidosNombres: null,
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'ID', value: 'IdTriaje' },
                { text: 'S.Triaje', value: 'ServicioTriaje' },
                { text: 'Fecha', value: 'created_at' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                // { text: 'Responsable', value: 'Empleado' },
                { text: 'Atencion', value: 'IdAtencion' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            options: {
                page: 1,
                itemsPerPage: 5,
            },

            totalItems: 0,

            pageOptions: [5, 10, 25, 50, 100],

        }
    },

    watch: {
        options: {
            deep: true,
            handler (data, dataOld) {
                // console.log({
                //     'new': data.page,
                //     'old': dataOld.page,
                // })
                if( data.page != dataOld.page.page){
                    this.getData()
                }
            },
        },
    },

    mounted() {
        // console.log('items', this.barItems)
        // console.log('registraPreAdmision', this.registraPreAdmision)
        // console.log('tomaSignosVitales', this.tomaSignosVitales)
        // console.log('realizaTriaje', this.realizaTriaje)
    },

    computed: {
        ...mapGetters({
            barItems: 'GET_ITEMS'
        }),

        registraPreAdmision() {
            return true
            return this.barItems.find(x => x.ClaveItem=='Ingreso') !== undefined
        },

        tomaSignosVitales() {
            return true
            return this.barItems.find(x => x.ClaveItem=='SignosVitalesE') !== undefined
        },

        realizaTriaje() {
            return true
            return this.barItems.find(x => x.ClaveItem=='TriajeE') !== undefined
        },
    },

    methods: {

        clickOpenPreAdmin(action='create', item=null, index=null) {
            this.$emit('click:openPreAdmin', {action, item, index})
        },

        clickOpenSignosVitales(action='create', item=null, index=null) {
            this.$emit('click:openSignosVitales', {action, item, index})
        },

        clickOpenTriaje(action='create', item=null, index=null) {
            this.$emit('click:openTriaje', {action, item, index})
        },


        goReport() {
            const url = '/emergencia/triajes/reporte/general'
            window.open(url, '_blank');
        },

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        onSearch() {
            if(this.options.page==1){
                this.getData()
            }else{
                this.options.page = 1 //busca en automatico
            }
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/pre/admisiones', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            console.log({action, item, index})
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdTriaje==item.IdTriaje)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.Id==item.Id)
                // this.items.splice(index, 1)
                // this.getData()
                this.onSearch()
            }else{
                // this.items.push(item)
                // this.getData()
                this.onSearch()
            }
        },

        generateTicket(item) {
            const url = `/emergencia/triajes/${item.IdTriaje}/ticket`
            window.open(url,'_blank');
        },

        generateFicha(item, format="pdf") {
            const url = `/emergencia/triajes/${item.IdTriaje}/ficha?format=${format}`
            window.open(url,'_blank');
        }
    }
}
</script>

<style>

</style>
