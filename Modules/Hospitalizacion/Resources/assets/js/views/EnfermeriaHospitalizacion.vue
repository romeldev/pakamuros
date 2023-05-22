<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>
                    <v-chip color="grey lighten-2" label><span class="text-h5">HOSPITALIZACIÓN</span></v-chip>
                    <v-chip color="blue blue-lighten-5" label><span class="text-white"><v-icon>mdi-doctor</v-icon> Enfermería</span>
                    </v-chip>
                    <v-btn
                        depressed
                        color="primary"
                        :loading="busy"
                        v-if="can('EnfermeriaHospitalizacion', 'Agregar')"
                        class="float-right text-xs mr-2"
                        @click="create()"
                    >
                        <i class="fa fa-plus"></i> &nbsp; NUEVO INGRESO
                    </v-btn>
                </h4>
                <hr>
            </v-col>
        </v-row>

        <v-row>
            <v-col cols="5" col-md="12" class="pt-0">
                <div class="input-group">
                    <div style="width: 200px !important">
                        <v-select

                            dense
                            hide-details
                            label="Tipo de búsqueda"
                            v-model="searchProperties.type"
                            :items="searchList.types"
                            item-value="id"
                            item-text="value"
                            persistent-hint
                        ></v-select>
                    </div>
                    <v-text-field
                        dense
                        type="text"
                        v-model="searchProperties.input"
                        label="Buscar (N° Cuenta / DNI / Apellidos y nombres)"
                        autocomplete="false"
                        v-on:keyup.enter="search"
                    ></v-text-field>
                </div>
            </v-col>

            <v-col cols="5" cold-md="12" class="pt-0">
                <v-autocomplete
                    dense
                    v-model="searchProperties.service"
                    :items="searchList.services"
                    label="Servicio"
                    item-value="IdServicio"
                    item-text="Nombre"
                >
                    <template v-slot:item="{ active, item, attrs, on }">
                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                            <v-list-item-content>
                                <v-list-item-title>
                                    <v-row no-gutters align="center">
                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3"
                                                small
                                                :title="getTipoAmbiente(item.Codigo)"
                                        >{{ item.Codigo }}
                                        </v-chip>
                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4"
                                                small
                                        >{{ item.NombreEspecialidad }}
                                        </v-chip>
                                        <v-spacer></v-spacer>
                                        {{ item.Nombre }}
                                    </v-row>
                                </v-list-item-title>
                            </v-list-item-content>
                        </v-list-item>
                    </template>
                </v-autocomplete>
            </v-col>

            <v-col cols="1" class="pt-0">
                <v-btn color="info" small block @click="search(true)">
                    <v-icon>mdi-card-search-outline</v-icon>
                </v-btn>
            </v-col>
            <v-col cols="1" class="pt-0">
                <v-btn color="error" small block @click="limpiar">
                    <span>LIMPIAR</span>
                </v-btn>
            </v-col>
        </v-row>

        <v-row>
            <v-col class="pt-0">
                <v-data-table
                    dense
                    :headers="headersTable"
                    :items="dataTable"
                    :loading="busy"
                    loading-text="Cargando..."
                    disable-pagination
                    :hide-default-footer="true"
                >

                    <template v-slot:item.actions="{ item }">
<!--                        <v-btn color="primary" icon tile x-small @click="consultar(item)" title="Consultar">-->
<!--                            <v-icon>mdi-eye</v-icon>-->
<!--                        </v-btn>-->
<!--                        <v-btn color="warning" icon tile x-small @click="transferir(item)" title="Cambiar de cama / Transferir">-->
<!--                            <v-icon>mdi-rotate-3d-variant</v-icon>-->
<!--                        </v-btn>-->
<!--                        <v-btn color="success" icon tile x-small @click="liberar(item)" title="Liberar cama">-->
<!--                            <v-icon>mdi-lightbulb</v-icon>-->
<!--                        </v-btn>-->
                    </template>

                </v-data-table>
                <hr>
            </v-col>
        </v-row>

<!--        Botones de paginado -->
        <v-row>
            <v-col class="pt-0">
                <v-pagination
                    class="mt-0"
                    circle
                    v-model="page"
                    :length="totalPages"
                    total-visible="7"
                    @input="handlePageChange"
                ></v-pagination>
            </v-col>

            <v-col class="pt-0">
                <v-select
                    class="mt-0"
                    dense
                    v-model="pageSize"
                    :items="pageSizes"
                    label="Elementos por página"
                    @change="handlePageSizeChange"
                ></v-select>
            </v-col>
        </v-row>

        <enfermeria-modal-component
        :modalShow.sync = modalShow
        :accion.sync    = accion
        :idCuenta.sync  = idCuenta
        ></enfermeria-modal-component>

    </v-container>
</template>

<script>
import EnfermeriaModalComponent from "../components/EnfermeriaModalComponent";

export default {
    components: {
        EnfermeriaModalComponent
    },
    data: () => ({
        // Base URI
        baseURI: "/api/hospitalizacion/enfermeria",

        // Padre (Propiedades)
        modalShow: false,
        accion: '',
        idCuenta: null,

        // Busqueda
        busy: false,
        searchProperties: {
            type: "IdAtencion",
            input: null,
            service: null,
        },
        searchList: {
            types: [
                { id: "IdAtencion", value: "N° Cuenta" },
                { id: "NroHistoriaClinica", value: "N° HC" },
                { id: "NroDocumento", value: "Doc. Identidad" },
                { id: "NombresCompletos", value: "Apellidos y Nombres" },
            ],
            services: []
        },

        // Paginado
        page: 1,
        pageSize: 9,
        pageSizes: [3, 6, 9],
        totalPages: 0,


        // Tabla
        headersTable: [],
        dataTable: [],

    }),

    mounted() {
        // const userEx = this.$store.getters.GET_USER;
        // this.title = `${userEx.Nombres} ${userEx.ApellidoPaterno} ${userEx.ApellidoMaterno}`;
        this.inicializar();
    },

    methods: {
        // Metodos de paginado
        handlePageChange(value) {
            this.page = value;
            this.search();
        },

        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            this.search();
        },

        // Metodos generales
        create() {
            this.accion = 'registrar';
            this.modalShow = true;
        },

        inicializar()
        {
            this.getInitialData();
            this.setHeadersTable();
        },

        setHeadersTable() {
            this.headersTable = [
                {text: "Cuenta", value: "IdCuentaAtencion"},
                {text: "N° HC", value: "NroHistoriaClinica"},
                {text: "Paciente", value: "Paciente"},
                {text: "Tipo Doc", value: "TipoDocumento"},
                {text: "DNI / CE", value: "NroDocumento"},
                {text: "Ingreso", value: "FechaIngreso"},
                {text: "Egreso", value: "FechaEgreso"},
                {text: "Cama", value: "Cama"},
                {text: "Sexo", value: "Sexo"},
                {text: "Edad", value: "Edad"},
                {text: "", value: "actions", sortable: false},
            ];

            this.dataTable = [
                {"Codigo" : "A"},
            ];
        },

        getTipoAmbiente(codigo) {
            switch (codigo.slice(0, 1)) {
                case 'T':
                    return 'Temporal';
                    break;
                case 'N':
                    return 'Nueva infraestructura';
                    break;
                case 'A':
                    return 'Infraestructura antigua';
                    break;
            }
        },

        search(reload = false) {
            axios.post(`${this.baseURI}/listado`, {
                "type": this.searchProperties.type,
                "input": this.searchProperties.input,
                "service": this.searchProperties.service,
                "page": this.page,
                "pageSize": this.pageSize,
                "reload": reload,
            })
                .then(({data}) => {
                    this.page = data.current_page;
                    this.totalPages = data.last_page;
                    this.dataTable = data.data;
                })
        },

        limpiar() {
            this.searchProperties = {
                type: 'IdAtencion',
                input: null,
                service: null
            };
            this.dataTable = [];
        },

        getInitialData() {
            axios.get(`${this.baseURI}/index`)
                .then(({data}) => {
                    this.searchList.services = data.servicios;
                })
        },

        consultar(item) {

        },

        transferir(item) {

        },

        liberar(item) {

        }


    }

}
</script>
