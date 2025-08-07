<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left :size="20">{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <!-- <v-spacer></v-spacer> -->
            <v-btn rounded class="ml-1" small icon color="primary"
                @click="clickCrud('create')"
                v-if="(!readMode && !$route.query.IdSolicitud)"
                :disabled="!itemsLoaded">
            <!--  && !tieneAlta -->
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-btn
                rounded
                class="ml-3"
                x-small
                color="success"
                :disabled="!itemsLoaded"
                v-if="$route.query.IdSolicitud && !formularioAbierto"
                @click="resetFiltro"
            >
                <v-icon small>mdi-filter-remove</v-icon>&nbsp;VER TODO
            </v-btn>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-data-table dense v-if="items.length > 0"
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        :loading="loading"
                    >
                        <template v-slot:[`item.CodigoMuestra`]="{ item }">
                            <v-chip x-small dark :color="chipColor(item.Estado)" @click="abrirModal(item)">{{ item.CodigoMuestra }}</v-chip>
                            <div>{{ item.nombreSolicitud }}</div>
                            <!-- <v-icon color="firma" v-if="item.Firma.EstaFirmado" >mdi-seal-variant</v-icon> -->
                                       
                        </template>
                        <template v-slot:[`item.Firma`]="{ item }">
                            <v-icon color="firma" v-if="item.Estado == 2 && item.Firma.EstaFirmado">mdi-seal-variant</v-icon>
                            <BtnFormato 
                                title="Firmar Solicitud"
                                :item="item"
                                tipoReporte="SOLICITUD_ANATO"
                                pageSize="A4"
                                url="#"
                                
                            />   <!-- @submited="submited"   -->
                        </template>
                        <template v-slot:[`item.Estado`]="{ item }">
                            <v-chip x-small outlined :color="chipColor(item.Estado)">
                                {{ chipLabel(item.Estado) }}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.nombreUsuario`]="{ item }">
                            <div class="d-flex justify-center align-center">
                                <v-tooltip bottom>
                                    <template v-slot:activator="{ on, attrs }">
                                    <div v-bind="attrs" v-on="on" class="d-flex align-center">
                                        <v-avatar size="24" tile class="rounded">
                                        <img src="/anato/medico.png" alt="Avatar usuario">
                                        </v-avatar>
                                    </div>
                                    </template>
                                    <span>{{ item.nombreUsuario }}</span>
                                </v-tooltip>
                            </div>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="(!readMode && item.EsAnatomiaPatologica != 1 && (item.Estado == 0 || (item.Estado != 0 && $canItem('ProcesarSolicitud', 'Consultar') && (item.Correlativo == null || (item.IdBiopsiaPieza == null && item.IdTipoSolicitud == 1) || item.IdDiagnostico == null))))" @click="clickCrud('edit', item, index )">
                                         <!-- && String(item.IdUsuario) apra verificar estas dos condiciones een EMER === String($user().IdEmpleado) -->
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="item.Estado == 0 && $canItem('ProcesarSolicitud', 'Consultar')" @click="procesarSolicitud(item.IdSolicitud)">
                                        <v-list-item-title class="warning--text">
                                            <v-icon small class="warning--text" left>mdi-arrow-right-top-bold</v-icon>
                                            Procesar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="[1, 2, 3, 4, 5, 6].includes(item.IdTipoSolicitud)" @click="generateSolicitud(item)">
                                        <v-list-item-title class="primary--text">
                                            <v-icon small class="primary--text" left>mdi-printer</v-icon>
                                            Imprimir
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item v-if="!readMode && item.Estado == 0 && item.IdInforme == null && String(item.IdUsuario) === String($user().IdEmpleado)" @click="clickCrud('delete', item, index )">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                        </template>
                    </v-data-table>
                    <!-- Modal para mostrar detalles -->
                    <v-dialog v-model="modalActivo" max-width="600">
                        <v-card>
                            <v-card-title>
                                <v-icon left>mdi-barcode</v-icon>
                                CÓDIGO DE BARRAS
                                <v-spacer></v-spacer>
                                <v-btn dark fab x-small color="error" @click="cerrarModal">
                                    <v-icon >mdi-close</v-icon>
                                </v-btn>
                            </v-card-title>
                            <v-divider class="ma-0 mb-2"></v-divider>
                            <v-card-text class="pt-3">
                                <v-row>
                                    <v-col cols="12" sm="12" md="12" class="mb-0 justify-center">
                                        <div class="alert alert-info text-center">
                                            <h5 class="mb-0">{{ itemSeleccionado.CodigoMuestra }}</h5>
                                        </div>
                                    </v-col>
                                    <v-col cols="12">
                                        <!-- Aquí se renderiza el código de barras -->
                                        <div class="text-center">
                                            <svg ref="barcode"></svg>
                                        </div>
                                    </v-col>
                                </v-row>
                                <v-card-actions class="mt-2 mb-n2">
                                    <v-spacer></v-spacer>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn 
                                            @click="imprimirCodigoTicket" 
                                            text 
                                            class="mr-2" 
                                            v-bind="attrs"
                                            v-on="on"
                                            >
                                            <v-avatar size="60" tile>
                                                <img src="/anato/ticket2.png" alt="Imprimir ticket">
                                            </v-avatar>
                                            </v-btn>
                                        </template>
                                        <span>Imprimir en ticketera</span>
                                    </v-tooltip>
                                    <v-tooltip bottom>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn 
                                            @click="imprimirCodigo" 
                                            class="primary" 
                                            v-bind="attrs"
                                            v-on="on"
                                            >
                                            <v-icon>mdi-printer</v-icon>IMPRIMIR
                                            </v-btn>
                                        </template>
                                        <span>Imprimir en A4</span>
                                    </v-tooltip>
                                </v-card-actions>
                            </v-card-text>
                        </v-card>
                    </v-dialog>
            </v-card-text>
            <!-- <ProcesamientosList ref="procesamientosList" /> -->
    </v-card>
</template>

<script>
import JsBarcode from "jsbarcode"; // Importa JsBarcode
import { EventBus } from '../../Eventos/eventBus.js';
import BtnFormato from '../Atencion/BtnFormato.vue';

export default {
    components: {
        BtnFormato
    //     ProcesamientosList,
    },
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        IdEvolucion: { type: Number, default: null },
        IdOrdenProcedimiento: { type: Number, default: null },
        evoluciones: { type: Array, default: () => [] },
    },
    data() {
        return {
            icon: 'mdi-file-document-arrow-right',
            title: 'SOLICITUDES - ANATOMÍA PATOLÓGICA',
            apiResource: '/anatopatologia/solicitudes',
            loading: false,
            formularioAbierto: false,

            headers: [
                // { text: 'ID', value: 'IdSolicitud', align: 'center' },
                // { text: 'Tipo Solicitud', value: 'nombreSolicitud' },
                { text: 'Código Muestra/Tipo Solicitud', value: 'CodigoMuestra', align: 'center', width: '280px' },
                { text: 'Firma', value: 'Firma', align: 'center', width: '60px' },
                // { text: 'N° Cuenta', value: 'IdAtencion', align: 'center' },
                { text: 'Fecha Registro', value: 'FechaRegistro', align: 'center', width: '110px' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Usuario Solicitud', value: 'nombreUsuario', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
            }),

            items: [],
            itemsLoaded: false,

            // Controla si el modal está activo
            modalActivo: false,
            // Almacena el item seleccionado para mostrar en el modal
            itemSeleccionado: {},
        }
    },
    mounted() {
        this.getData()
    },
    watch: {
        IdEvolucion(newVal, oldVal) {
            this.getData();
        },
        IdAtencion(newVal, oldVal) {
            this.getData();
        }
    },
    created() {
        // Escuchar el evento 'informe-revertido' de Procesamientos a Solicitudes
        EventBus.$on('informe-revertido', this.actualizarVista);
        // Escuchar el evento 'detalle-macro-eliminado' de Resultados a Procesamientos
        // EventBus.$on('detalle-macro-eliminado', this.actualizarVista);


        
        // Escuchar el evento 'informe-finalizado' de Procesamientos a Resultados
        EventBus.$on('informe-finalizado', this.actualizarVista);
        // Escuchar el evento 'revertir-resultado' de Resultados a Procesamientos
        EventBus.$on('revertir-resultado', this.actualizarVista);
    },
    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
    },
    methods: {

        abrirModal(item) {
            this.itemSeleccionado = item; // Asigna el item seleccionado
            this.modalActivo = true; // Abre el modal

            this.$nextTick(() => {
                this.generarCodigoDeBarras();
            });
        },
        // Método para cerrar el modal
        cerrarModal() {
            this.modalActivo = false; // Cierra el modal
            this.itemSeleccionado = {}; // Limpia el item seleccionado
        },
        actualizarVista() {
            // Lógica para actualizar la vista
            this.getData(); // O cualquier otra función que necesites para actualizar la lista
        },
        chipColor(estado) {
            const colores = {
                0: "primary",  // Pendiente → Azul
                1: "orange",   // En Proceso → Naranja
                2: "green"     // Finalizado → Verde
            };
            return colores[estado] ?? "cyan"; // Si es null u otro valor, color warning
        },
        chipLabel(estado) {
            const etiquetas = {
                0: "Solicitado",
                1: "En Proceso",
                2: "Finalizado"
            };
            return etiquetas[estado] ?? "Sin estado"; // Si es null, mostrar "Sin estado"
        },
        imprimirCodigo() {
            // Obtén el contenido del modal
            const printContent = this.$refs.barcode.outerHTML;
            const CodigoMuestra = this.itemSeleccionado.CodigoMuestra;
            const Correlativo = this.itemSeleccionado.Correlativo;
            const Paciente = this.itemSeleccionado.nombrePaciente;
            // Crea una nueva ventana
            const printWindow = window.open('', '_blank');

            // Escribe el contenido en la nueva ventana
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Imprimir Código de Barras</title>
                        <style>
                            body { text-align: center; }
                            svg { max-width 30%; width: 30%; height: auto; }
                            .footer-text {
                                font-size: 12px; /* Tamaño de letra */
                                font-family: 'Courier New', Courier, monospace; /* Tipo de letra */
                                color: #333; /* Color de texto */
                                font-weight: bold; /* Negrita */
                            }
                        </style>
                    </head>
                    <body>
                        <div class="footer-text">${CodigoMuestra} - ${Correlativo}</div><br>
                        <div style="margin-top: -20px;">${printContent}</div><br>
                        <div style="margin-top: -20px;" class="footer-text">${Paciente}</div>
                    </body>
                </html>
            `);

            // Cierra el documento para finalizar la carga &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            printWindow.document.close();

            // Envía a imprimir
            printWindow.print();
        },
        imprimirCodigoTicket() {
            // Obtén el contenido del modal
            const printContent = this.$refs.barcode.outerHTML;
            const CodigoMuestra = this.itemSeleccionado.CodigoMuestra;
            const Correlativo = this.itemSeleccionado.Correlativo;
            const Paciente = this.itemSeleccionado.nombrePaciente;
            // Crea una nueva ventana
            const printWindow = window.open('', '_blank');

            // Escribe el contenido en la nueva ventana
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Imprimir Código de Barras</title>
                        <style>
                            body { text-align: center; }
                            svg { max-width 100%; width: 100%; height: auto; }
                            .footer-text {
                                font-size: 30px; /* Tamaño de letra */
                                font-family: 'Courier New', Courier, monospace; /* Tipo de letra */
                                color: #333; /* Color de texto */
                                font-weight: bold; /* Negrita */
                            }
                        </style>
                    </head>
                    <body>
                        <div class="footer-text">${CodigoMuestra} - ${Correlativo}</div><br>
                        <div style="margin-top: -25px;">${printContent}</div><br>
                        <div style="margin-top: -25px;" class="footer-text">${Paciente}</div>
                    </body>
                </html>
            `);

            // Cierra el documento para finalizar la carga &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
            printWindow.document.close();

            // Envía a imprimir
            printWindow.print();
        },
        // Método para generar el código de barras
        generarCodigoDeBarras() {
        // Usa JsBarcode para generar el código de barras en el elemento SVG
            JsBarcode(this.$refs.barcode, this.itemSeleccionado.CodigoMuestra, {
                format: "CODE128", // Formato del código de barras
                displayValue: false, // Oculta el texto debajo del código de barras
                width: 2, // Ancho de las barras
                height: 60, // Altura de las barras
            });
        },
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    // itemsPerPage: this.itemsPerPage,
                    // page: this.page,
                    IdAtencion: this.IdAtencion,
                    IdEvolucion: this.IdEvolucion !== null ? this.IdEvolucion : null,
                    IdSolicitud: this.$route.query.IdSolicitud ?? null,
                    IdOrdenProcedimiento: this.IdOrdenProcedimiento,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.itemsLoaded = true

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        async procesarSolicitud(id) {
            try {
                this.loading = true; // Activar el estado de carga

                // Usar this.apiResource para construir la URL
                const response = await axios.post(`${this.apiResource}/${id}/procesar`);

                if (response.data.message) {
                    // Mostrar mensaje de éxito
                    this.$toast('warning', response.data.message);

                    // Actualizar la lista de solicitudes
                    EventBus.$emit('solicitud-procesada'); // Emitir el evento
                }
                this.getData()
                // if (this.$refs.procesamientosList) {
                //         this.$refs.procesamientosList.getData();
                //     }
            } catch (error) {
                // Mostrar mensaje de error
                console.error(error.message);
                this.$toast('error', error.response?.data?.message || 'Error al procesar la solicitud');
            } finally {
                this.loading = false; // Desactivar el estado de carga
            }
        },
        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdSolicitud==item.IdSolicitud)
                // this.items.splice(index, 1, item)
                this.getData()
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdSolicitud==item.IdSolicitud)
                // this.items.splice(index, 1)
                this.getData()
            }else{
                //this.items.unshift(item)
                //this.items.push(item)
                this.getData()
            }
        },
        resetFiltro() {
            this.$router.push({
                name: this.$route.name, // Mantiene la misma ruta sin los query params
                params: this.$route.params, // Mantiene los mismos parámetros
                query: {} // Limpia los query params
            }, () => {
                this.getData(); // Vuelve a cargar los datos sin filtro
            });
        },
        generateSolicitud(item) {
            const url = `/anatopatologia/solicitudes/${item.IdSolicitud}/solicitud`
            window.open(url, '_blank');
        },

    },
    beforeDestroy() {
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('informe-revertido', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye
        // EventBus.$off('detalle-macro-eliminado', this.actualizarVista);

        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('informe-finalizado', this.actualizarVista);
        // Limpiar el listener cuando el componente se destruye
        EventBus.$off('revertir-resultado', this.actualizarVista);
    }
}
</script>

<style scoped>

</style>
