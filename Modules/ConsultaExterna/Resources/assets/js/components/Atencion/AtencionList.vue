<template>
    <v-card>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>

                <!-- Orden
                <v-col cols="12" sm="3" md="2">
                    <v-select dense outlined
                        :items="['ASC', 'DESC']"
                        v-model="form.Orden"
                        hide-details="auto"
                        :error="form.errors.has('Orden')"
                        :error-messages="form.errors.get('Orden')"
                        @change="getData()"
                    ></v-select>
                </v-col>-->


                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined clearable
                        type="search"
                        label="Buscar Filtro"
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
                <!-- IdServicio  -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosCE"
                        label="Consultorio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <!-- Fecha -->
                <v-col cols="10" sm="6" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn class="primary right" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.Paciente`]="{ item }" >
                            {{ item.Paciente | capitalize }}
                        </template>

                        <template v-slot:[`item.ServicioIngreso`]="{ item }" >
                            {{ item.ServicioIngreso | capitalize }}
                        </template>

                        <template v-slot:[`item.MedicoIngreso`]="{ item }" >
                            {{ item.MedicoIngreso | capitalize }}
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuentaColor"
                            >{{item.EstadoCuenta}}</v-chip>
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoColor"
                            >{{item.Estado}}</v-chip>
                        </template>
                        <template v-slot:[`item.TieneAlta`]="{ item }" >
                            <v-icon v-if="item.TieneAlta" color="success" small>mdi-check-bold</v-icon>
                        </template>

                        <template v-slot:[`item.FechaTriaje`]="{ item }" >
                            <div v-if="servicioRequiereTriaje(item.IdServicioIngreso)">
                                <v-icon v-if="item.FechaTriaje" color="pink lighten-2" small
                                    :title="item.FechaTriaje | moment('DD/MM/YYYY HH:mm')"
                                >mdi-stethoscope</v-icon>
                                <v-icon v-else color="grey" small
                                    title="Requiere triaje"
                                >mdi-stethoscope</v-icon>
                            </div>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon
                                color="info"
                                title="Ir a consulta"
                                @click="goToConsulta(item)"
                                :loading="itemPlaying===item.IdAtencion"
                                :disabled="itemPlaying!==null"

                                v-if="item.IdEstado!==0"
                            >
                                <!-- Atencion -->
                                <v-icon>mdi-arrow-right-bold-circle</v-icon>
                            </v-btn>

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
                        total-visible="6"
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
import {mapState} from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - CE',
            loading: false,

            apiResource: '/externa/atenciones',

            form: new Form({
                Fecha: null,
                BuscarPor: null,
                BuscarTexto: null,
                IdServicio: null,
                Orden: null,
            }),

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                // { text: 'ID', value: 'IdAtencion' },
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', sortable: false, align: 'center', width: '90'},
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center', width: '150px', sortable: true, },
                { text: 'Paciente', value: 'Paciente', sortable: false, },
                { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center', sortable: false, },
                { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center', sortable: false, },
                // { text: 'C.Estado', value: 'EstadoCuenta', align: 'center' },
                { text: 'Estado Atención', value: 'Estado', align: 'center', sortable: false, },
                { text: 'Tipo Financiamiento', value: 'Plan', align: 'center', sortable: false, },
                { text: 'Consultorio', value: 'ServicioIngreso', sortable: false, },
                { text: 'Profesional de la Salud', value: 'MedicoIngreso', sortable: false, },
                { text: 'Atendido', value: 'TieneAlta', align: 'center', sortable: false, },
                { text: 'Triaje', value: 'FechaTriaje', align: 'center', sortable: false, },
                { text: 'Acciones', value: 'actions', align: 'center', width: '20px',sortable: false, },
            ],

            items: [],
            itemsPerPage: 25,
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

        servicioRequiereTriaje(IdServicio) {
            return this.serviciosCE.find(x => x.IdServicio == IdServicio)?.Triaje || false
        },

        async goToConsulta(item) {

            // validar triaje
            if(this.servicioRequiereTriaje(item.IdServicioIngreso) && !item.FechaTriaje) {
                alert('El paciente no pasó por Triaje. Este consultorio se configuró para que los pacientes pasen por triaje antes de ser atendidos.')
                return
            }

            // this.itemPlaying = item.IdAtencion
            const x = await this.$router.push({name: 'externa.atencion.index', params: {id: item.IdAtencion}})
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
            this.itemsPerPage = this.$route.query.ItemsPerPage? parseInt(this.$route.query.ItemsPerPage): 25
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

    /* work with scoped */
    /* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
</style>
