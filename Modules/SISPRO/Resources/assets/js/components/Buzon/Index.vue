<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>

            <v-chip color="red" label text-color="white" v-if="!$user().IdMedico">
                <v-icon left>mdi-alert</v-icon>
                Debe ser un profesional de la salud para generar FUA
            </v-chip>

            <v-btn small class="info" title="Generar FUAS"
                v-if="formFua.Atenciones.length && $user().IdMedico"
            >
                <v-icon left>mdi-auto-fix</v-icon>
                Generar
                <span class="ml-2">({{ formFua.Atenciones.length }})</span>
            </v-btn>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- Desde -->
                <v-col cols="12" sm="3" md="2">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Desde"
                        v-model="form.Desde"
                        hide-details="auto"
                        :error="form.errors.has('Desde')"
                        :error-messages="form.errors.get('Desde')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- Hasta -->
                <v-col cols="12" sm="3" md="2">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Hasta"
                        v-model="form.Hasta"
                        hide-details="auto"
                        :error="form.errors.has('Hasta')"
                        :error-messages="form.errors.get('Hasta')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

        
                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="4">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosCE"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar Filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
            </v-row>

            <v-data-table
                :headers="headers"
                :items="items"
                :loading="loading"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                mobile-breakpoint="0"
                item-key="IdAtencion"
                show-select
                v-model="formFua.Atenciones"
            >
                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.Paciente`]="{ item }" >
                    {{ item.Paciente | capitalize }}
                </template>

                <template v-slot:[`item.Servicio`]="{ item }" >
                    {{ item.Servicio | capitalize }}
                </template>

                <template v-slot:[`item.Medico`]="{ item }" >
                    {{ item.Medico | capitalize }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small dark
                        :color="item.Estado.Color"
                    >{{item.Estado.Descripcion}}</v-chip>
                </template>

        
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn icon color="info"
                        @click="openFuaForm('create', item.IdAtencion)"
                        :disabled="!$user().IdMedico"
                    >
                        <v-icon>mdi-table</v-icon>
                    </v-btn>
                    
                </template>
            </v-data-table>
        </v-card-text>

        <v-card-actions>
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
        </v-card-actions>

        <FuaForm ref="FuaForm" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import FuaForm from './../Fua/FuaForm.vue'


export default {
    components: {
        FuaForm,
    },

    data() {
        return {
            icon: 'mdi-inbox',
            title: 'BUZÓN (FUA MASIVO)',
            loading: false,

            apiResource: '/sis/buzon',

            form: new Form({
                Desde: null,
                Hasta: this.$moment().format('YYYY-MM-DD'),
                IdServicio: 160,
                BuscarPor: null,
                BuscarTexto: null,
            }),

            formFua: new Form({
                Atenciones: [],
            }),

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NroHistoria' },
                { text: 'N° Archivo', value: 'NroArchivo' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                { text: 'Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Archivo', value: 'NroArchivo' },
                { text: 'Historia', value: 'NroHistoria' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Responsable', value: 'Medico' },
                { text: 'FUA', value: 'IdFua' },
                { text: '', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: { servicios: [] },

            itemPlaying: null,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosCE() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1)
        },

    },

    mounted() {
        this.loadFiltro()
        // this.getData()
    },


    methods: {

        openFuaForm(action, id) {

            if(action=='create') {

                const item = {
                    IdAtencion: id,
                    RespUser: true,
                }

                this.$refs.FuaForm.open({
                    action: 'create',
                    item: {
                        IdAtenciones: [id]
                    },
                    payload: {
                        IdResponsableFinal: this.$user().IdEmpleado,
                    }
                })
            }
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            this.saveFiltro()

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        loadFiltro(){
            this.itemsPerPage = this.$route.query.ItemsPerPage? parseInt(this.$route.query.ItemsPerPage): 10
            this.page = this.$route.query.Page? parseInt(this.$route.query.Page): 1
            this.form.BuscarPor = this.$route.query.BuscarPor || 'NroCuenta'
            this.form.BuscarTexto = this.$route.query.BuscarTexto || null
            this.form.IdServicio = this.$route.query.IdServicio? parseInt(this.$route.query.IdServicio): null

            this.form.Orden = this.$route.query.Orden?? 'DESC'
            if(this.$route.query.Fecha===undefined){
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            }else{
                this.form.Fecha = this.$route.query.Fecha || null
            }

            this.getData(false)
        },

        saveFiltro(){
            const beforeQuery = {...this.$route.query}
            const newQuery = {}

            newQuery.Fecha = this.form.Fecha
            if(this.form.Orden) newQuery.Orden = this.form.Orden
            if(this.form.IdServicio) newQuery.IdServicio = this.form.IdServicio+''
            if(this.form.BuscarPor) newQuery.BuscarPor = this.form.BuscarPor
            if(this.form.BuscarTexto) newQuery.BuscarTexto = this.form.BuscarTexto
            if(this.page) newQuery.Page = this.page+''
            if(this.itemsPerPage) newQuery.ItemsPerPage = this.itemsPerPage+''

            if( JSON.stringify(beforeQuery) !== JSON.stringify(newQuery) ){
                // this.$router.push({
                this.$router.replace({
                    name: this.$route.name,
                    query: newQuery
                })
            }
        },

        updateItem({action, item, index}){
            console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
