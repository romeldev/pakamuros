<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>

            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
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
                            <v-icon color="firma" v-if="item.Firma.EstaFirmado">mdi-seal-variant</v-icon>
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
                        <!-- <template v-slot:[`item.TieneAlta`]="{ item }" >
                            <v-icon v-if="item.TieneAlta" color="success" small>mdi-check-bold</v-icon>
                        </template> -->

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
                                                v-if="item.TieneAlta && !item.Firma.IsSigned" 
                                                color="success" 
                                                size="18" title="Atendido"
                                            >mdi-check-bold</v-icon>
                                            <v-icon 
                                                v-else-if="(item.Firma.IsSigned && item.TieneAlta)" 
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
                                    <v-btn icon v-if="item.IdFuenteFinanciamiento == 1 && !item.TieneAlta && item.FechaTriaje == null && isToday(item.FechaHoraIngreso)"
                                        @click="abrirModalProcedimientos(item)"
                                        title="Ver procedimientos"
                                    >
                                        <v-icon size="20">mdi-clipboard-list</v-icon>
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
        <!-- Modal de Procedimientos -->
        <v-dialog v-model="modalProcedimientos" max-width="800px">
            <v-card>
                <v-card-title >
                    Procedimientos de atención: {{ atencionSeleccionada }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="modalProcedimientos = false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-data-table dense
                        :headers="headersProcedimientos"
                        :items="procedimientos"
                        :loading="loadingProcedimientos"
                        hide-default-footer disable-sort
                        class="elevation-2"
                    >
                        <template v-slot:[`item.Descripcion`]="{ item }">
                            {{ item.Descripcion || 'Sin descripción' }}
                        </template>
                        <template v-slot:[`item.Delete`]="{ item }" >
                            <v-btn text small @click="removeDetalle(item)"><v-icon small color="error">mdi-delete</v-icon></v-btn>        
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-dialog>

        <!-- Diálogo de confirmación personalizado -->
        <v-dialog v-model="confirmDialog" persistent max-width="500">
            <v-card>
                <v-card-title class="grey lighten-2 d-flex text-center justify-center">
                    <div class="d-flex text-center justify-center">
                        {{ confirmMessage }}
                    </div>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-0"></v-card-text>
                <v-card-actions>
                    <v-btn color="warning" @click="confirmResponse(false)">
                        No
                    </v-btn>
                    <v-spacer></v-spacer>
                    <v-btn color="success" @click="confirmResponse(true)">
                        Sí
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

        <!-- Diálogo de alerta personalizado -->
        <v-dialog v-model="alertDialog" persistent max-width="500">
            <v-card>
                <v-card-title class="lighten-2" :class="alertType">
                    <v-icon left>{{ alertIcon }}</v-icon>
                    {{ alertTitle }}
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <div class="d-flex text-center justify-center">
                        <b>{{ alertMessage }}</b>
                    </div>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="primary" @click="alertDialog = false">
                        Aceptar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-card>
</template>

<script>
import {mapState} from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - TERAPIA FÍSICA',
            loading: false,

            apiResource: '/rehabilitacion/atenciones',

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: this.$moment().format('YYYY-MM-DD'),
                BuscarPor: 'NroDocumento',
                BuscarTexto: null,
                IdServicio: null,
                Orden: 'ASC',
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
                { text: 'Consultorio', value: 'ServicioIngreso', align: 'center' },
                { text: 'Profesional de la Salud', value: 'MedicoIngreso' },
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

            // Nuevas variables para el modal de procedimientos
            modalProcedimientos: false,
            loadingProcedimientos: false,
            atencionSeleccionada: null,
            procedimientos: [],
            headersProcedimientos: [
                // { text: 'ID', value: 'IdAtencionProcedimiento', align: 'center', width: 100 },
                { text: 'ID Producto', value: 'IdProducto', align: 'center', width: 120 },
                { text: 'Código', value: 'Codigo', align: 'center', width: 80 },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Acciones', value: 'Delete', align: 'center' },
            ],

            // Variables para los diálogos modales
            confirmDialog: false,
            confirmMessage: '',
            alertDialog: false,
            alertTitle: '',
            alertMessage: '',
            alertType: '',
            alertIcon: '',
            resolveConfirm: null,
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosCE() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 1 && servicio.EsTerapia == 1)
        },

    },

    mounted() {
        // this.loadFiltro()
        this.getData()
    },


    methods: {
        showConfirm(title, message) {
            this.confirmMessage = message;
            this.confirmDialog = true;
            
            return new Promise((resolve) => {
                this.resolveConfirm = resolve;
            });
        },
        
        confirmResponse(response) {
            this.confirmDialog = false;
            if (this.resolveConfirm) {
                this.resolveConfirm(response);
                this.resolveConfirm = null;
            }
        },
        
        showAlert(type, title, message) {
            this.alertTitle = title;
            this.alertMessage = message;
            this.alertType = type;
            
            switch(type) {
                case 'success':
                    this.alertIcon = 'mdi-check-circle';
                    break;
                case 'error':
                    this.alertIcon = 'mdi-alert-circle';
                    break;
                case 'warning':
                    this.alertIcon = 'mdi-alert';
                    break;
                case 'info':
                    this.alertIcon = 'mdi-information';
                    break;
                default:
                    this.alertIcon = 'mdi-information';
            }
            
            this.alertDialog = true;
        },
        isToday(date) {
            if (!date) return false;
            // Compara la fecha del item con la fecha actual (mismo día)
            return this.$moment(date).isSame(this.$moment(), 'day');
        },
        abrirModalProcedimientos(item) {
            this.atencionSeleccionada = item.IdAtencion
            this.procedimientos = item.Procedimientos
            this.modalProcedimientos = true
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
        goHojaHis(){
            //this.$router.push({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } });
            const ruta = this.$router.resolve({ name: 'his.reportes.atenciones', query: { Fecha: this.form.Fecha } }).href;
            window.open(ruta, '_blank');
        },
        servicioRequiereTriaje(IdServicio) {
            return this.serviciosCE.find(x => x.IdServicio == IdServicio)?.Triaje || false
        },

        // Modificación de la función goToConsulta
        async goToConsulta(item) {
            this.itemPlaying = item.IdAtencion;
            
            try {
                // Validar si el servicio requiere triaje
                if (this.servicioRequiereTriaje(item.IdServicioIngreso)) {
                    // Si ya pasó triaje, redirigir directamente
                    if (item.FechaTriaje) {
                        this.$router.push({
                            name: 'rehabilitacion.atencion.index',
                            params: { id: item.IdAtencion }
                        });
                        return;
                    }
                    
                    // Si no tiene fecha de ingreso, no puede continuar
                    if (!item.FechaHoraIngreso) {
                        this.showAlert('error', 'Error', 'No hay fecha de ingreso registrada. Este consultorio requiere Triaje.');
                        return;
                    }
                    
                    const ingreso = this.$moment(item.FechaHoraIngreso);
                    const ahora = this.$moment();
                    
                    // Verificar si la fecha de ingreso es de hoy
                    if (ingreso.isSame(ahora, 'day')) {
                        // Para fechas de hoy, preguntar si llegó a la atención
                        const llego = await this.showConfirm('Confirmación', '¿LLEGÓ A LA ATENCIÓN?');
                        
                        if (llego) {
                            this.showAlert('warning', 'Triaje requerido', 'El paciente requiere Triaje antes de poder ser atendido.');
                        } else {
                            this.$router.push({
                                name: 'rehabilitacion.atencion.terapias',
                                params: { id: item.IdAtencion }
                            });
                        }
                    } else {
                        // Para fechas que no son de hoy, redirigir directamente
                        this.$router.push({
                            name: 'rehabilitacion.atencion.index',
                            params: { id: item.IdAtencion }
                        });
                    }
                } else {
                    // Si no requiere triaje, redirigir a la atención
                    this.$router.push({
                        name: 'rehabilitacion.atencion.index',
                        params: { id: item.IdAtencion }
                    });
                }
            } catch (error) {
                console.error('Error en goToConsulta:', error);
                this.showAlert('error', 'Error', 'Ha ocurrido un error inesperado.');
            } finally {
                this.itemPlaying = null;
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

            // this.saveFiltro()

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

        updateItem({action, item, index}){
            console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },
        async removeDetalle(item) {
            if (!confirm('¿Está seguro de eliminar este procedimiento?')) {
                return;
            }

            try {
                this.loadingProcedimientos = true;
                const response = await axios.delete(`/rehabilitacion/atencion-procedimientos/${item.IdAtencionProcedimiento}`);

                if (response.data && response.data.success) {
                    // Eliminar el procedimiento de la lista local
                    const index = this.procedimientos.findIndex(p => 
                        p.IdAtencionProcedimiento == item.IdAtencionProcedimiento
                    );
                    
                    if (index !== -1) {
                        this.procedimientos.splice(index, 1);
                    }
                    
                    this.$toast('success', 'Procedimiento eliminado correctamente');
                }
            } catch (error) {
                let message = 'Error al eliminar el procedimiento';
                if (error.response && error.response.data) {
                    message = error.response.data.message || message;
                }
                this.$toast('error', message);
            } finally {
                this.loadingProcedimientos = false;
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
