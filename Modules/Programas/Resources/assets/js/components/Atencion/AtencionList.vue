<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-row class="pa-3 mb-3">
                <!-- Fecha -->
                <v-col cols="12" sm="6" md="4">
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
                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="4">
                    <v-autocomplete dense outlined clearable
                        :items="servicios"
                        label="Servicio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                        :loading="loadingServicios"
                    ></v-autocomplete>
                </v-col>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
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
            >
                <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                    {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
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
                    >
                        <!-- Atencion -->
                        <v-icon>mdi-arrow-right-drop-circle</v-icon>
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
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

export default {
    props: {
        IdPrograma: {
            type: Number,
            required: true
        },
    },

    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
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
                { text: 'Cuenta', value: 'NroCuenta' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

            headers: [
                // { text: 'ID', value: 'IdAtencion' },
                { text: 'Cuenta', value: 'IdCuentaAtencion' },
                { text: 'F.Ingreso', value: 'FechaHoraIngreso' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Documento', value: 'NroDocumento' },
                // { text: 'C.Estado', value: 'EstadoCuenta', align: 'center' },
                { text: 'A.Estado', value: 'Estado', align: 'center' },
                { text: 'Plan', value: 'Plan' },
                { text: 'Servicio', value: 'ServicioIngreso' },
                { text: 'Medico', value: 'MedicoIngreso' },
                { text: 'Atendido', value: 'TieneAlta', align: 'center' },
                { text: 'Triaje', value: 'FechaTriaje', align: 'center' },
                { text: '', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsPerPage: 25,
            pageCount: 0,
            page: 1,

            serviciosPrograma: [],
            loadingServicios: false,
        }
    },

    computed: {
        title() {
            switch(this.IdPrograma)
            {
                case 1: return 'ATENCIONES - GESTANTE'
                default: return 'ATENCIONES - PROGRAMAS'
            }
        },

        ...mapState({
            serviciosAll: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        servicios() {
            return this.serviciosAll.filter(x => this.serviciosPrograma.includes(x.value))
        },

    },

    mounted() {
        this.getServiciosPrograma()
    },

    methods: {

        async getServiciosPrograma(){
            try {
                this.loadingServicios = true
                const params = {
                    service: 'getServiciosPrograma',
                    IdPrograma: this.IdPrograma,
                }
                const {data} = await axios.get(`/programas/common`, {params})

                this.serviciosPrograma = data.servicios

                this.loadFiltro()
            } catch (error) {
                this.$toast('error', 'No se pudo obtener los servicios del programa.')
            } finally {
                this.loadingServicios = false
            }
        },


        servicioRequiereTriaje(IdServicio) {
            return this.servicios.find(x => x.IdServicio == IdServicio)?.Triaje || false
        },

        async goToConsulta(item) {
            // validar triaje
            if(this.servicioRequiereTriaje(item.IdServicioIngreso) && !item.FechaTriaje) {
                alert('El paciente no pasó por Triaje. Este consultorio se configuró para que los pacientes pasen por triaje antes de ser atendidos.')
                return
            }
            // this.itemPlaying = item.IdAtencion
            const x = await this.$router.push({name: 'programas.gestante.atencion.index', params: {id: item.IdAtencion}})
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
</style>
