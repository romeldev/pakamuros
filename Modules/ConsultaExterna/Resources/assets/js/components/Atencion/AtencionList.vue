<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
            <v-btn
              color="indigo"
              fab
              x-small
              title="Ir a Hoja His"
              dark
              @click="goHojaHis"
            >
              <v-icon>mdi-file-document-arrow-right-outline</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="4" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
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
                                    label="Filtro"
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
                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="4" lg="3">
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
                <v-col cols="6" sm="4" md="4" lg="3" class="custom-fecha">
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
                <!-- Orden -->
                <v-col cols="4" sm="3" md="3" lg="2" class="custom-width">
                    <v-select dense outlined
                        :items="['ASC', 'DESC']"
                        v-model="form.Orden"
                        hide-details="auto"
                        :error="form.errors.has('Orden')"
                        :error-messages="form.errors.get('Orden')"
                        @change="getData()"
                    ></v-select>
                </v-col>

                <v-col cols="2" sm="1" md="1" lg="1">
                    <v-btn class="primary right" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.IdCuentaAtencion`]="{ item }" >
                            {{ item.IdCuentaAtencion }}
                            <!-- <v-icon color="firma" v-if="item.Firma.EstaFirmado">mdi-seal-variant</v-icon>
                            <v-icon small color="warning" v-if="item.EsRecibidoRefcon">mdi-alpha-r-circle-outline</v-icon> -->
                        </template>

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

                        <template v-slot:[`item.FechaTriaje`]="{ item }">
                            <!-- Contenedor grid con 5 columnas fijas -->
                            <div class="status-grid">
                                <!-- Columna 1: Triaje -->
                                <div class="status-cell">
                                            <template v-if="servicioRequiereTriaje(item.IdServicioIngreso)">
                                                <v-icon 
                                                    v-if="item.FechaTriaje" 
                                                    color="pink lighten-2" 
                                                    size="18" :title="$options.filters.moment(item.FechaTriaje, 'DD/MM/YYYY HH:mm')"
                                                >mdi-stethoscope</v-icon>
                                                <v-icon 
                                                    v-else 
                                                    color="grey" 
                                                    size="18" title="Requiere triaje"
                                                >mdi-stethoscope</v-icon>
                                            </template>
                                            <v-icon 
                                                v-else 
                                                color="white" 
                                                size="18" title="No requiere triaje"
                                            >mdi-stethoscope</v-icon>
                                </div>
                            </div>
                        </template>

                        <template v-slot:[`item.TieneAlta`]="{ item }">
                            <!-- Contenedor grid con 5 columnas fijas -->
                            <div class="status-grid">
                                <!-- Columna 1: Atendido -->
                                <div class="status-cell">
                                            <v-icon 
                                                v-if="item.TieneAlta && !item.Firma.EstaFirmado" 
                                                color="success" 
                                                size="18" title="Atendido"
                                            >mdi-check-bold</v-icon>
                                            <v-icon 
                                                v-else-if="(item.Firma.EstaFirmado && item.TieneAlta)" 
                                                color="firma" 
                                                size="18" title="Firmado"
                                            >mdi-check-bold</v-icon>
                                            <v-icon 
                                                v-else-if="!item.TieneAlta" 
                                                color="white" 
                                                size="18" title="No atendido"
                                            >mdi-check-bold</v-icon>
                                </div>
                            </div>
                        </template>

                        <template v-slot:[`item.actions`]="{ item }">
                                    <v-btn icon
                                        @click="goToConsulta(item)"
                                        :loading="itemPlaying===item.IdAtencion"
                                        :disabled="itemPlaying!==null"
                                        v-if="item.IdEstado!==0"
                                    >
                                        <!-- 1. Si tiene alta y está observado (FUA o HIS) -->
                                        <v-icon v-if="item.TieneAlta && (item.IdEstadoFua == 5 || item.EstadoHis?.Id == 4)"
                                                :title="getObservacionTitle(item)"
                                                color="warning" size="20">mdi-alert</v-icon>
                                        
                                        <!-- 2. Si tiene alta y no está observado -->
                                        <v-icon v-else-if="item.TieneAlta" 
                                                title="Visualizar" size="20">mdi-eye</v-icon>
                                        
                                        <!-- 3. Si no tiene alta -->
                                        <v-icon v-else 
                                                title="Atender" 
                                                color="info" size="20">mdi-arrow-right-drop-circle</v-icon>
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
                        total-visible="5"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
        <RecibirReferenciaPaciente ref="RecibirReferenciaPaciente" @submited="submited" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

import RecibirReferenciaPaciente from  '@moduleRefcon/components/RecibirReferenciaPaciente/RecibirReferenciaPaciente.vue'

export default {

    components: {
        RecibirReferenciaPaciente
    },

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
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                // { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
                // { text: 'C.Estado', value: 'EstadoCuenta', align: 'center' },
                { text: 'Estado Atención', value: 'Estado', align: 'center' },
                { text: 'Financiamiento', value: 'Plan', align: 'center' }, 
                { text: 'Consultorio', value: 'ServicioIngreso' },
                { text: 'Profesional de la Salud', value: 'MedicoIngreso' },
                // { text: 'Atendido', value: 'TieneAlta', align: 'center' },
                { text: 'Triaje', value: 'FechaTriaje', align: 'center' },
                { text: 'Atención', value: 'TieneAlta', align: 'center' },
                // { text: 'Estado His', value: 'EstadoHis', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: { servicios: [] },

            itemPlaying: null,
            
            itemSelected: null,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosCE() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1 && !servicio.EsImagenologia)
        },

    },

    mounted() {
        this.loadFiltro()
        // this.getData()
    },


    methods: {
        getObservacionTitle(item) {
            const messages = [];
            
            if (item.IdEstadoFua === 5 && item.Fua?.Estado?.Descripcion) {
                messages.push(`FUA: ${item.Fua.Estado.Descripcion}`);
            }
            
            if (item.EstadoHis?.Id === 4 && item.EstadoHis.Descripcion) {
                messages.push(`HIS: ${item.EstadoHis.Descripcion}`);
            }
            
            return messages.join(' | ') || 'Observado';
        },
        // Método para obtener el color del estado
        getEstadoHisColor(estado) {
            if (Array.isArray(estado) && estado.length === 0) {
                return '#ffffff'; // Blanco cuando es array vacío
            }
            return estado?.Color || '#ffffff'; // Color normal o blanco si no existe
        },
        
        // Método para obtener la descripción
        getEstadoHisDescripcion(estado) {
            if (Array.isArray(estado) && estado.length === 0) {
                return 'Sin HIS'; // Descripción para array vacío
            }
            return estado?.Descripcion || 'Sin HIS'; // Descripción normal o por defecto
        },
        getFuaColor(item) {
            // Caso PARTICULAR - No genera FUA
            if (item.Plan === "PARTICULAR") return '#ffffff';
            
            // Caso sin FUA definido
            else if (item.IdFua == null) return '#ffffff';
            
            // Caso con FUA y estado definido
            else return item.Fua.Estado.Color;
        },
        
        getFuaTooltip(item) {
            // Caso PARTICULAR
            if (item.Plan === "PARTICULAR") return 'No Genera FUA';
            
            // Caso sin FUA definido
            else if (item.IdFua == null) return 'Sin FUA';
            
            // Caso con FUA y estado definido
            else return item.Fua.Estado.Descripcion;
        },
        servicioRequiereTriaje(IdServicio) {
            return this.serviciosCE.find(x => x.IdServicio == IdServicio)?.Triaje || false
        },

        async goToConsulta(item) {

            // validar triaje
            if(this.servicioRequiereTriaje(item.IdServicioIngreso) && !item.FechaTriaje) {
                alert('El paciente no pasó por Triaje. Este consultorio se configuró para que los pacientes pasen por triaje antes de ser atendidos.')
                return
            }

            if(item.GeneraCitaRefcon && item.EsOrigenReferencia && item.IdMedicoIngreso == this.$user().IdMedico && !item.EsRecibidoRefcon){
                this.itemSelected = item
                await this.$refs.RecibirReferenciaPaciente.open({ cuenta: item.IdCuentaAtencion })
                return
            }

            // this.itemPlaying = item.IdAtencion
            this.$store.commit('externa/atencion/SET_RIA', 1);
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

        async submited(action){
            
            if(action == 'send' || action == 'omitir'){
                this.itemPlaying = this.itemSelected.IdAtencion
 
                if(action == 'send')this.itemSelected.EsRecibidoRefcon = true
                this.$store.commit('externa/atencion/SET_RIA', 1);
                const x = await this.$router.push({name: 'externa.atencion.index', params: {id: this.itemSelected.IdAtencion}})
            }

        },

        goHojaHis(){
            //this.$router.push({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } });
            const ruta = this.$router.resolve({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } }).href;
            window.open(ruta, '_blank');
        }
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
    @media (min-width: 1264px) {  /* breakpoint lg de Vuetify */
        .custom-width {
            flex: 0 0 12.5%;  /* 1.5/12 = 12.5% */
            max-width: 12.5%;
        }
        .custom-fecha {
            flex: 0 0 20.80% !important;  /* 2.5/12 = 20.8333% */
            max-width: 20.80% !important;
        }
    }
    .status-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr); /* 5 columnas de igual ancho */
        gap: 4px; /* Espacio entre celdas */
        justify-items: center; /* Centra horizontalmente */
        align-items: center; /* Centra verticalmente */
        width: 100%;
    }

    .status-cell {
        display: flex;
        justify-content: center;
        align-items: center;
        width: 100%;
        min-height: 24px; /* Altura mínima para mantener espacio */
    }

</style>
