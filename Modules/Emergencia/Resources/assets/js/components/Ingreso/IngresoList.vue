<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}

                    <v-btn icon @click="onSearch()" class="ml-3">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                    <v-spacer></v-spacer>
                    <v-btn color="info"
                        small text
                        :to="{name: 'emer.reportes.ingresos'}"
                    >
                        Reporte
                    </v-btn>

                    <v-btn color="primary"
                        small text
                        @click="clickCrud()"
                        v-if="registraPreAdmision"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                </v-col>
                <v-col cols="12">
                    <v-row>
                        <!-- IdTriaje -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                label="Código Triaje"
                                v-model="form.IdTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdTriaje')"
                                :error-messages="form.errors.get('IdTriaje')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- IdIngreso -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                label="ID Ingreso"
                                v-model="form.IdIngreso"
                                hide-details="auto"
                                :error="form.errors.has('IdIngreso')"
                                :error-messages="form.errors.get('IdIngreso')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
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
                            <v-text-field dense outlined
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
                            <v-text-field dense clearable outlined
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('Fecha')"
                                :error-messages="form.errors.get('Fecha')"
                                @change="onSearch()"
                            ></v-text-field>
                        </v-col>
                        <!-- IdServicioTriaje -->
                        <v-col cols="12" sm="6" md="4">
                            <v-select dense clearable outlined
                                :items="serviciosTriaje"
                                label="Triaje"
                                v-model="form.IdServicioTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdServicioTriaje')"
                                :error-messages="form.errors.get('IdServicioTriaje')"
                                @change="onSearch()"
                            ></v-select>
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
                <template v-slot:[`item.IdCuenta`]="{ item }" >
                    <v-chip small color="primary" v-if="item.IdCuenta" @click="$router.push({name: 'emer.atencion.filiacion', params: {id: item.IdAtencion} })">
                        {{ item.IdCuenta }}
                    </v-chip>
                </template>

                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro | moment('DD/MM/YYYY H:mm')}}
                </template>

                <template v-slot:[`item.IdTriaje`]="{ item }" >
                    <v-chip small outlined label color="info" title="copiar" @click="copyTriaje(item)">{{ item.IdTriaje }}</v-chip>
                </template>

                <template v-slot:[`item.ServicioTriaje`]="{item}">
                    {{ item.ServicioTriaje | capitalize }}
                </template>

                <template v-slot:[`item.TriajeServicio`]="{ item }" >

                    <span v-if="item.TriajeTipoAtencion==3"
                        v-html="capitalize(item.TriajeTipoAtencionText)"
                    ></span>
                    <span v-else
                        v-html="capitalize(item.TriajeServicio)"
                    ></span>
                </template>
                <template v-slot:[`item.ApellidosNombres`]="{item}">
                    {{ item.ApellidosNombres | capitalize}}
                </template>

                <template v-slot:[`item.Servicio`]="{ item }" >
                    <span v-if="item.TipoAtencion==2">
                        {{ item.Servicio }}
                    </span>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >

                    <v-btn x-small
                        @click="clickCrudSignosVitales(item, index )"
                        rounded outlined
                        :color="item.IdSigno? 'pink': 'grey'"
                    >
                        <v-icon small left>mdi-heart-pulse</v-icon>
                        Signos.V
                    </v-btn>

                    <v-btn x-small
                        @click="clickCrudTriaje(item, index )"
                        rounded outlined
                        :color="item.IdTriaje? 'primary': 'grey'"
                    >
                        <v-icon small left>mdi-stethoscope</v-icon>
                        Triaje
                    </v-btn>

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
                            <v-list-item @click="clickCrud('edit', item, index )"  v-if="registraPreAdmision">
                                <v-list-item-icon>
                                    <v-icon>mdi-file-document</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Ingreso</v-list-item-title>
                            </v-list-item>

                            <!-- <v-list-item @click="clickCrudSignosVitales(item, index )" v-if="tomaSignosVitales">
                                <v-list-item-icon>
                                    <v-icon>mdi-heart-pulse</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Signos Vitales</v-list-item-title>
                            </v-list-item> -->

                            <!-- <v-list-item @click="clickCrudTriaje(item, index )" v-if="realizaTriaje">
                                <v-list-item-icon>
                                    <v-icon>mdi-stethoscope</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Triaje</v-list-item-title>
                            </v-list-item> -->
                            <v-list-item @click="clickCrud('delete', item, index )"
                                v-if="registraPreAdmision && item.IdAtencion==null"
                                :disabled="item.IdUsuario!==$user().IdEmpleado"
                            >
                                <v-list-item-icon>
                                    <v-icon>mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title
                                >Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
        </v-card-text>


        <AlertPrint ref="AlertPrint" />
    </v-card>
</template>

<script>

import { mapGetters, mapState } from 'vuex'

export default {

    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
    },

    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'INGRESOS',

            loading: false,

            form: new Form({
                IdIngreso: null,
                IdTriaje: null,
                NroDocumento: null,
                ApellidosNombres: null,
                IdServicioTriaje: null,
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'ID', value: 'IdIngreso' },
                { text: 'Fecha', value: 'FechaRegistro' },
                { text: 'Servicio Triaje', value: 'ServicioTriaje' },
                { text: 'Servicio Atención', value: 'TriajeServicio' },
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Código Triaje', value: 'IdTriaje' },
                { text: 'N° Cuenta', value: 'IdCuenta' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            options: {
                page: 1,
                itemsPerPage: 10,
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
        this.startSocket()
    },

    beforeDestroy() {
        this.finishSocket()
    },
    
    computed: {
        ...mapGetters({
            barItems: 'GET_ITEMS'
        }),

        ...mapState({
            serviciosTriaje: (state) => state.repo.maestras.servicios.filter(x => x.EsTriaje==true)
        }),

        registraPreAdmision() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='Ingreso') !== undefined
        },

        tomaSignosVitales() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='SignosVitalesE') !== undefined
        },

        realizaTriaje() {
            // return true
            return this.barItems.find(x => x.ClaveItem=='TriajeE') !== undefined
        },
    },

    methods: {
        capitalize(content) {
            if (!content) return '';
            return this.$options.filters.capitalize(content);
        },
        copyTriaje(data) {
            const textToCopy = data.IdTriaje;
            const textarea = document.createElement('textarea');
            textarea.value = textToCopy;
            document.body.appendChild(textarea);

            // Selecciona el texto en el área de texto recién creado
            textarea.select();
            textarea.setSelectionRange(0, textarea.value.length);

            // Intenta copiar el texto al portapapeles
            try {
                document.execCommand('copy');
                this.$toast('info', `Texto copiado al portapapeles: ${textToCopy}`);
            } catch (err) {
                this.$toast('error', 'Error al copiar al portapapeles:', err);
            }

            // Elimina el área de texto temporal del DOM
            document.body.removeChild(textarea);
        },

        startSocket() {
            Echo.private('auth').listen('.emergencia-nueva-admision', (e) => {
                const data = e.payload
                this.$play();
                this.$toast('info', data.Mensaje, {
                    timeout: 5000,
                })

                let ingreso = this.items.find(x => x.IdTriaje == data.IdTriaje)
                if(ingreso){
                    ingreso.IdAtencion = data.IdAtencion
                    ingreso.IdCuenta = data.IdCuenta
                }
            })
        },

        finishSocket() {
            Echo.leave("auth");
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clickCrudSignosVitales(ingreso, index=null) {
            if(ingreso.IdSigno==null){
                this.$emit('click:crud-sv', {action: 'create', item: {IdIngreso: ingreso.IdIngreso}, index, ingreso})
            }else {
                this.$emit('click:crud-sv', {action: 'edit', item: {IdSigno: ingreso.IdSigno}, index, ingreso})
            }
        },

        clickCrudTriaje(ingreso, index=null) {
            if(ingreso.IdTriaje){
                this.$emit('click:crud-triaje', {action: 'edit', item: null, index, ingreso})
            }else{
                this.$emit('click:crud-triaje', {action: 'create', item: null, index, ingreso})
            }
        },


        goReport() {
            const url = '/emergencia/triajes/reporte/general'
            window.open(url, '_blank');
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
                const {data} = await this.form.get('/emergencia/ingresos', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            // console.log({action, item, index})
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdIngreso==item.IdIngreso)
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

        updateItemSV(data) {
            const signo = data.item
            let ingreso = this.items.find(x => x.IdIngreso == signo.IdIngreso)
            ingreso.IdSigno = signo.IdSigno
        },

        updateItemTriaje(data) {
            const triaje = data.item
            let ingreso = this.items.find(x => x.IdIngreso == triaje.IdIngreso)
            ingreso.IdTriaje = triaje.IdTriaje
        },

        generateTicket(item) {
            const url = `/emergencia/triajes/${item.IdIngreso}/ticket`
            window.open(url,'_blank');
        },

        generateFicha(item, format="pdf") {
            const url = `/emergencia/triajes/${item.IdIngreso}/ficha?format=${format}`
            window.open(url,'_blank');
        }
    }
}
</script>

