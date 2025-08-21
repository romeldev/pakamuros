<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud('create', null, null)"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>
            <v-btn color="indigo" fab x-small title="Ir a Hoja His" dark @click="goHojaHis">
              <v-icon>mdi-file-document-arrow-right-outline</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="5">
                    <v-text-field dense outlined clearable type="search" label="Buscar filtro" v-model="form.BuscarTexto"
                        hide-details="auto" :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')" @search="getData()" class="input-prepend">
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined :items="filtros" label="Filtro" v-model="form.BuscarPor"
                                    hide-details="auto" :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')" @search="getData()"></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <!-- Tipo Servicio -->
                <!-- <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="_tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')"
                        @change="() => {
                            form.IdServicio = null
                            getData()
                        }"
                    ></v-autocomplete>
                </v-col> -->

                <!-- IdServicio -->
                <v-col cols="6" sm="6" md="4">
                    <v-autocomplete dense outlined clearable :items="_servicios" label="Consultorio"
                        v-model="form.IdServicio" hide-details="auto" :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')" @change="getData()"></v-autocomplete>
                </v-col>

                   <!-- Fecha -->
                   <v-col cols="6" sm="6" md="3">
                    <v-text-field dense clearable outlined type="date" label="Fecha" v-model="form.Fecha"
                        hide-details="auto" :error="form.errors.has('Fecha')" :error-messages="form.errors.get('Fecha')"
                        @change="getData()"></v-text-field>
                </v-col>

                <v-col cols="6" sm="6" md="3" lg="2">
                    <v-text-field dense outlined hide-details clearable
                        v-model="correlativo"
                        label="Correlativo"
                        @keyup.enter="buscarSolicitud"
                    ></v-text-field><!-- style="display: none;" -->
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined hide-details clearable
                        ref="barcodeInput" v-model="codigoBarras"
                        label="Código de barras"
                        @keyup.enter="buscarSolicitud"
                    ></v-text-field><!-- style="display: none;" -->
                </v-col>
                <v-col cols="auto">
                    <v-checkbox dense
                        class="custom-checkbox mr-1"
                        true-value="1"
                        false-value="0"
                        label="SIN ALTA"
                        v-model="form.SoloSinEgreso"
                        hide-details="auto"
                        :error="form.errors.has('SoloSinEgreso')"
                        :error-messages="form.errors.get('SoloSinEgreso')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="auto">
                    <v-btn class="primary right" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-spacer></v-spacer>
                
                <!-- <v-col>
                <v-img
                    src="/img/BARRAS.png"
                    alt="Imagen de ejemplo"
                    contain
                    height="100"
                ></v-img>

                </v-col> -->
                <v-col cols="12" sm="12" md="12" class="mt-2 mb-2">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        disable-pagination hide-default-footer class="elevation-2 rounded">
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }">
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }">
                            <v-chip x-small dark :color="item.EstadoCuentaColor">{{ item.EstadoCuenta }}</v-chip>
                        </template>

                        <template v-slot:[`item.LlegoAlServicio`]="{ item }">
                            <v-icon color="green" v-if="item.LlegoAlServicio" size="20" title="Llegó al Servicio">mdi-check-bold</v-icon>
                            <v-icon color="error" v-else size="20" title="Pendiente">mdi-clock-outline</v-icon>
                        </template>
                        <template v-slot:[`item.TipoPaciente`]="{ item }">
                            <v-chip x-small dark v-if="item.TipoPaciente === 'Adulto'" color="primary">Adulto</v-chip>
                            <v-chip x-small dark v-else color="warning">Pediátrico</v-chip>
                        </template>
                        <template v-slot:[`item.EstadoHis`]="{ item }" >
                            <v-chip x-small dark v-if="item.EstadoHis?.Descripcion"
                                :color="item.EstadoHis?.Color"
                            >{{item.EstadoHis?.Descripcion}}</v-chip>

                            <v-chip x-small outlined v-if="!item.EstadoHis?.Descripcion"
                                color="#A1887F"
                            >Sin His</v-chip>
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
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                        hide-details="auto" @change="getData()"></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination v-model="form.page" :length="pageCount" total-visible="7"
                        @input="getData(false)"></v-pagination>
                </v-col>
            </v-row>

            <!-- <BrazaleteDoc ref="don_mdl_rep_vw" @selected="cargarPaciente($event)"></BrazaleteDoc>
            <Nacimientos ref="Nacimientos" /> -->
        </v-card-text>
        <RecibirReferenciaPaciente ref="RecibirReferenciaPaciente" @submited="submited" />
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
import RecibirReferenciaPaciente from  '@moduleRefcon/components/RecibirReferenciaPaciente/RecibirReferenciaPaciente.vue'

export default {
    components: {
        RecibirReferenciaPaciente
    },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - ANATOMÍA PATOLÓGICA',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,
            codigoBarras: null,
            correlativo: null,
            apiResource: '/anatopatologia/atenciones',

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'NroCuenta',
                SoloSinEgreso: '1',
                BuscarTexto: null,
                IdServicio: null,
                // SoloSinEgreso: '1',
                page: 1,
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
                // { text: 'Fecha Nacimiento', value: 'FechaNac', align: 'center' },
                // { text: 'Tipo Paciente', value: 'TipoPaciente', align: 'center' },
                // { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
                { text: 'Estado Atención', value: 'EstadoCuenta', align: 'center' },
                { text: 'Financiamiento', value: 'Plan', align: 'center' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                { text: 'Profesional de la Salud', value: 'MedicoIngreso' },
                { text: 'Atención', value: 'LlegoAlServicio', align: 'center' },
                // { text: 'Pago Consulta', value: 'text' },
                // { text: 'Tipo Numeracion', value: 'TipoNumeracion' },
                // { text: 'F.Egreso Adm', value: 'FechaEgresoAdministrativo' },
                // { text: 'Estado His', value: 'EstadoHis', align: 'center' },
                // { text: 'Usuario', value: 'text' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            totalItems: 0,

            meta: { servicios: [] },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
            itemPlaying: null,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            tiposServicios: state => state.repo.maestras.tiposServicios,
        }),

        serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        },

        _tiposServicios() {
            return this.tiposServicios.filter( x => [1, 2, 3].includes(x.IdTipoServicio))
        },

        _servicios() {
             return this.servicios.filter(x => x.IdTipoServicio === 1 || x.IdTipoServicio === 2 || x.IdTipoServicio === 3);
        },
    },

    mounted() {
        this.getData(),
        // Enfoca el campo de entrada cuando el componente se monta
        this.$refs.barcodeInput.focus();
    },

    methods: {
        goHojaHis(){
            //this.$router.push({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } });
            const ruta = this.$router.resolve({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } }).href;
            window.open(ruta, '_blank');
        },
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
        clickCrud(action = 'create', item = null, index = null) {
            this.$emit('click:crud', { action, item, index })
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage = true) {

            if (resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const { data } = await this.form.get(this.apiResource, { params })
                console.log("hola mundo")
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({ action, item, index }) {
            //console.log(action, item, index)
            if (action == 'edit') {
                const index = this.items.findIndex(x => x.IdPaciente == item.IdPaciente)
                this.items.splice(index, 1, item)
            } else {
                this.clearFiltro()
            }
        },

        async buscarSolicitud() {
            try {
                let params = {};
                
                // Verifica qué campo tiene valor (prioriza código de barras si ambos están llenos)
                if (this.codigoBarras) {
                    params.codigo = this.codigoBarras;
                } else if (this.correlativo) {
                    params.correlativo = this.correlativo;
                } else {
                    this.$toast('error', 'Ingrese un código de barras o correlativo');
                    return;
                }

                // Realiza la solicitud al backend
                const response = await axios.get(`/anatopatologia/solicitudes/buscar`, { params });

                const solicitud = response.data;

                if (solicitud) {
                    // Redirige a la vista de detalle
                    this.$router.push({
                        name: 'anatopatologia.atencion.solicitudes',
                        params: {
                            id: solicitud.IdAtencion,
                            solicitude: solicitud.IdSolicitud,
                        },
                        query: {
                            IdSolicitud: solicitud.IdSolicitud
                        }
                    });
                } else {
                    this.$toast('error', 'No se encontró la solicitud');
                }
            } catch (error) {
                console.error('Error al buscar la solicitud:', error);
                this.$toast('error', 'Error al buscar la solicitud');
            } finally {
                // Limpia los campos después de la búsqueda
                this.codigoBarras = '';
                this.correlativo = '';
            }
        },

        async goToConsulta(item) {
            // Validar si es anatomía patológica y el médico coincide
            if (Number(item.EsAnatomiaPatologica) === 1) {
                    
                this.itemSelected = item;
                await this.$refs.RecibirReferenciaPaciente.open({ 
                    cuenta: item.IdCuentaAtencion 
                });
                return;
            }

            // Redirección normal para otros casos
            this.redirectToAtencion(item);
        },

        async redirectToAtencion(item) {
            this.itemPlaying = item.IdAtencion;
            try {
                await this.$router.push({ 
                name: 'anatopatologia.atencion.index', 
                params: { id: item.IdAtencion } 
                });
            } catch (error) {
                console.error("Error en redirección:", error);
            } finally {
                this.itemPlaying = null;
            }
        },
        async submited(action) {
            if (action === 'send' || action === 'omitir') {
                if (action === 'send') {
                this.itemSelected.EsRecibidoRefcon = true;
                }
                this.redirectToAtencion(this.itemSelected);
            }
        }
    }
}
</script>

<style scoped>
    .input-prepend>>>.v-input__prepend-outer {
        margin-top: 0px !important;
    }
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
