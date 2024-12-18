<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter iconTag="gif-cita" textTag="DIABETES" @click:search="getData()" filter enableDownload>
                <template #body.append>
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined clearable type="search" placeholder="Buscar filtro"
                            v-model="form.BuscarTexto" hide-details="auto" :error="form.errors.has('BuscarTexto')"
                            :error-messages="form.errors.get('BuscarTexto')" @keyup.enter="getData()">
                            <!--  @search="getData()" -->
                            <template #prepend>

                                <v-select dense outlined
                                    style="min-width: 200px; height: 40px; margin-bottom: 16px; transform: translateY(-8px);"
                                    :items="filtros" placeholder="Filtro" v-model="form.BuscarPor" hide-details="auto"
                                    :error="form.errors.has('BuscarPor')" :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"></v-select>

                            </template>
                        </v-text-field>
                    </v-col>
                    <!-- </div> -->
                    <!-- <v-col cols="12" md="4" >
                        <v-autocomplete outlined dense :items="especialidades" label="Servicios"
                            v-model="form.especialidadId" hide-details="auto" clearable
                            :error="form.errors.has('IdEspecialidad')" @change="changeEspecialidad()"   @keydown.enter="getData()"
                            :error-message="form.errors.get('IdEspecialidad')"  @keypress="onlyLetters"></v-autocomplete>
                    </v-col> -->
                    <!-- <v-col cols="12" md="4">
                        <v-autocomplete outlined dense :items="medicosComp" item-value="IdMedico"
                            item-text="ApellidosNombres" label="Profesional de la salud" v-model="form.medicoId"
                            hide-details="auto" clearable :error="form.errors.has('IdMedico')" @keydown.enter="getData()"
                            :error-message="form.errors.get('IdMedico')" @change="changeMedico()" @keypress="onlyLetters">
                        </v-autocomplete>
                    </v-col> -->
                    <!-- <v-col cols="12" md="4">
                        <v-autocomplete outlined dense :items="consultorioComp" item-value="IdServicio"
                            item-text="Nombre" label="Consultorios" v-model="form.serviciosId" hide-details="auto"
                            :error="form.errors.has('IdServicio')" clearable  @keydown.enter="getData()"
                            :error-message="form.errors.get('IdServicio')"></v-autocomplete>
                    </v-col> -->
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="date" v-model="form.date_start"
                            label="Fecha Inicio" @change="getData()" @keydown.enter="getData()"
                            clearable></v-text-field>
                    </v-col>
                    <!-- <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="time" v-model="form.time_start"
                            label="Hora inicio" @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col> -->
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="date" v-model="form.date_end" label="Fecha Fin"
                            @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col>
                    <!-- <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="time" v-model="form.time_end" label="Hora fin"
                            @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col> -->
                    <!-- <v-spacer></v-spacer> -->
                </template>
                <template #footer.append>
                    <div class="d-flex">
                        <v-btn color="error" @click.prevent="clickDownload('pdf')"  dark small  :loading="loading_submit"
                            class="mr-2">
                            <v-icon left>
                                mdi-file-document </v-icon>Exportar PDF</v-btn>
                                <!-- <v-btn color="#107D42" dark small  @click.prevent="clickDownload('excel')"
                    :loading="loading_submit"   class="mr-2">
                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                  </v-btn> -->

                        <!-- <v-btn color="warning" @click.prevent="clickDownload('excel-tec-enfermeria')"
                            :loading="loading_submit" dark small ><v-icon left> mdi-microsoft-excel
                            </v-icon left>Exportar Excel (TEC.
                            ENFERMERIA)
                        </v-btn> -->
                    </div>

                </template>

            </CDataFilter>
        </v-card-title>
        <v-card-text class="py-1">
            <v-data-table :headers="headers" :items="records" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact">

                <template v-slot:[`item.ApellidoPaterno`]="{ item }">
                    {{ item.ApellidoPaterno + ' ' + item.ApellidoMaterno + ' ' + item.PrimerNombre }}
                </template>
                <template #EsControl="{ item }">
                    <v-chip color="primary" v-if="item.EsControl" small label>CONTROL</v-chip>
                    <v-chip color="success" v-else small label>CAPTACIÓN</v-chip>
                </template>
            
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions>
        <v-dialog v-model="dialogInformationCallCenter" max-width="500">
            <v-card>
                <v-card-title class="text-h5">
                    Reporte: Excel (Call Center)
                </v-card-title>

                <v-card-text>
                    Este reporte muestra la información en un orden específico acorde
                    requerimientos de Call Center. Así mismo, no muestra información de
                    los siguientes servicios:

                    <v-data-table dense :headers="informationCallCenterHeaders" :items="informationCallCenterData"
                        :items-per-page="5"></v-data-table>
                </v-card-text>

                <v-card-actions>
                    <v-btn color="primary" text @click="dialogInformationCallCenter = false">
                        Cerrar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-card>
</template>

<script>
import { mapState } from "vuex";
export default {
    name: "hcMovimientos",
    data: () => ({
        dialogInformationCallCenter: false,
        informationCallCenterHeaders: [],
        informationCallCenterData: [],
        donwload: false,
        loading_submit: false,
        apiResource: "epidemio/reportes",

        headers: [],

        filtros: [
            { text: 'N° Cuenta', value: 'NroCuenta' },
            { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
            { text: 'N° Archivo', value: 'NumeroArchivo' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },

        ],
        form: new Form({
            date_start: Moment().format("YYYY-MM-DD"),
            date_end: Moment().format("YYYY-MM-DD"),
            time_start: null,
            time_end: null,
            serviciosId: null,
            medicoId: null,
            nro_documento: null,
            hc: null,
            idCuenta: null,
            medicoId: null,
            especialidadId: null,
            servicioId: null,
            IdMedico: null,
            IdEspecialidad: null,
            IdServicio: null,
            BuscarTexto: null,
            BuscarPor: 'NroCuenta',
           // BuscarPor: null,
        }),
        records: [],

        especialidades: [],
        programaciones: [],
        programacionesByServicio: [],
        servicios: [],
        medicos: [],

        loadingMedicos: false,
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],
        loading: false,

    }),
    created() {
        this.getData()
    },
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            especialidades: state => state.repo.maestras.especialidades,
            servicios: state => state.repo.maestras.servicios,
        }),
        serviciosSelected: {
            get() {
                return JSON.parse(this.form.serviciosId);
            },
            set(val) {
                if (val.length > 0) {
                    this.form.serviciosId = JSON.stringify(val);
                } else {
                    this.form.serviciosId = null;
                }
            },
        },

        _servicios() {
            return this.form.especialidadId ? this.servicios.filter(item => item.IdEspecialidad == this.form.especialidadId) : this.servicios
        }
    },
    mounted() {
        this.getMetaCita()
        this.headers = [

            {
                text: "N° Cuenta",
                // align: "center",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "Tipo",
                // align: "center",
                sortable: false,
                value: "EsControl",
            },
            {
                text: "Tipo",
                // align: "center",
                sortable: false,
                value: "EESS",
            },
            {
                text: "N° Historia Clínica",
                // align: "center",
                sortable: false,
                value: "NroDocumento",
            },
            {
                text: "N° Archivo",
                // align: "center",
                sortable: false,
                value: "NroHistoriaClinica",
            },
            {
                text: "Paciente",
                // align: "center",
                sortable: false,
                value: "ApellidoPaterno",
            },
            {
                text: "Fecha Creación",
                // align: "center",
                sortable: false,
                value: "Fecha",
            },
            {
                text: "Fecha Actualización",
                // align: "center",
                sortable: false,
                value: "Fecha",
            },
           
           
        ];
     

     
    },
    // mounted() {
    //     this.getMetaCita()
    // },
    computed: {
        programacionesComp() {
            if (!this.form.Fecha) return this.programaciones;
            return this.programaciones.filter(x => x.Fecha == this.form.Fecha)
        },
        consultorioComp() {
            let consultorios = this.servicios;
            if (this.form.IdMedico) {
                consultorios = this.servicios.filter(srv => Object.values(srv.IdMedicos).includes(this.form.IdMedico));
            }
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                consultorios = consultorios.filter(srv => especialidad.value == srv.IdEspecialidad)
            }
            if (this.form.Fecha) {
                let idsFecha = this.programacionesComp.map(x => x.IdServicio);
                idsFecha = [...new Set(idsFecha)];
                consultorios = consultorios.filter(srv => idsFecha.includes(srv.IdServicio))
            }
            return consultorios;
        },
        medicosComp() {
            let medicos = this.medicos;
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico))
            }
            if ((this.form.IdServicio || this.form.Fecha) && this.programacionesByServicio.length > 0) {
                if (this.form.IdServicio) {
                    let programaciones = this.programacionesByServicio.filter(x => x.IdServicio == this.form.IdServicio)
                    const idMedicos = [...new Set(programaciones.map(item => item.IdMedico))];
                    medicos = medicos.filter(medico => idMedicos.includes(medico.IdMedico))
                }
            

            }

            return medicos
        },

        programacionesFiltradas() {
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : this.medicosComp.map(x => x.IdMedico).includes(x.IdMedico))
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            if (this.form.Fecha) {
                return temp.filter(x => x.Fecha == this.form.Fecha)
            }
            return temp;
        },

        programacionesFiltradasWithoutFecha() {
            let medicos = this.medicos;
            if (this.form.IdEspecialidad) {
                let especialidad = this.especialidades.find(x => x.value == this.form.IdEspecialidad)
                medicos = medicos.filter(medico => especialidad.IdMedicos.includes(medico.IdMedico))
            }
            let temp = this.programaciones.filter((x) => (
                (this.form.IdMedico ? x.IdMedico == this.form.IdMedico : medicos.map(x => x.IdMedico).includes(x.IdMedico))
                && (this.form.IdServicio !== null ? x.IdServicio == this.form.IdServicio : true)
            ));
            return temp;
        },

        fechasProgramadas() {
            return this.programacionesFiltradasWithoutFecha.map(x => this.$moment(x.Fecha).format('YYYY-MM-DD'))
        },

        programacion() {
            if (!this.form.IdProgramacion) return null;
            return this.programacionesFiltradas.find(x => x.IdProgramacion == this.form.IdProgramacion)
        },

    },

    methods: {
        onlyLetters(event) {
            const char = String.fromCharCode(event.keyCode);
            const pattern = /^[A-Za-z\s]+$/; // Permite solo letras y espacios
            if (!pattern.test(char)) {
            event.preventDefault(); // Evita que se ingrese cualquier otro carácter
            }
        },
        

        loadFiltro() {
            this.itemsPerPage = this.$route.query.ItemsPerPage ? parseInt(this.$route.query.ItemsPerPage) : 25
            this.page = this.$route.query.Page ? parseInt(this.$route.query.Page) : 1
            this.form.BuscarPor = this.$route.query.BuscarPor || 'NroCuenta'
            this.form.BuscarTexto = this.$route.query.BuscarTexto || null
            this.form.IdServicio = this.$route.query.IdServicio ? parseInt(this.$route.query.IdServicio) : null

            this.form.Orden = this.$route.query.Orden ?? 'DESC'
            if (this.$route.query.Fecha === undefined) {
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            } else {
                this.form.Fecha = this.$route.query.Fecha || null
            }

        },
        changePeriodo() {
            this.programaciones = []
            this.servicios = []
            this.medicos = []
            this.form.IdEspecialidad = null
            this.programacionesByServicio = []
            //this.changeEspecialidad()
            this.changeMedico()
            this.getMetaCita()
        },
        async changeEspecialidad() {
            this.form.IdMedico = null
            this.programaciones = []
            this.programacionesByServicio = []
            await this.changeMedico()
            if (!this.form.IdEspecialidad) return;
            await this.getProgramaciones()
            this.programacionesByServicio = this.programaciones
        },
   
        async changeMedico() {
            //this.form.IdServicio = null
            if (!this.form.IdMedico) {
                this.form.IdServicio = null
                // this.form.IdProgramacion = null
            }
            await this.changeConsultorio()
            if (!this.form.IdMedico && this.programacionesByServicio.length != 0) {
                this.programaciones = this.programacionesByServicio;
            }
            if (!this.form.IdMedico) return;
            if (this.programacionesByServicio.length === 0) {
                await this.getProgramaciones()
            } else {
                this.programaciones = this.programacionesByServicio.filter(x => x.IdMedico == this.form.IdMedico)
            }
        },
        async changeConsultorio() {
            this.form.IdProgramacion = null
            await this.changeProgramacion();
            if (!this.form.IdServicio) return;
        },
        async changeProgramacion() {
            this.$refs.CitaCupos.clear()
            if (!this.form.IdProgramacion) return;
            // this.$refs.CitaCupos.getCitas(this.form.IdProgramacion)
            await this.handleCita()
        },


        clickDownload(type) {
            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/${this.apiResource}/${type}/?${query}`, "_blank");
        },
        handlePaciente(data) {
            this.form.hc = data.NroHistoriaClinica;
            this.form.nro_documento = data.NroDocumento;
        },
        clearPaciente() {
            this.form.nro_documento = null;
            this.form.hc = null;
        },
  
        async getMetaCita() {
            try {
                const params = {
                    service: 'getMetaCitaReporte',
                    periodo: this.form.Periodo,
                }
                const { data } = await this.form.get('/externa/common', { params })
                this.medicos = data.data.medicos.sort((a, b) => a.ApellidosNombres.localeCompare(b.ApellidosNombres))
                this.servicios = data.data.servicios
                this.especialidades = data.data.especialidades
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo cargar meta de citas')
            }
        },
        //getMetaCitaReporte

        getData(resetPage=true) {
            if(resetPage) this.page = 1
            this.loading = true;
            let url = `/${this.apiResource}/records?`;
            return new Form()
                .get(`${url}${this.getQueryParameters()}`)
                .then(({ data }) => {
                    this.records = data.data;
                    this.totalItems = data.total;
                    this.pageCount = data.last_page;
                }).catch((error) => {
                    this.$store.dispatch('SHOW_ERROR', error)
                }).finally(() => {
                    this.loading_submit = false;
                    this.loading = false;
                });

        },
        // getData(resetPage = true) {
        //     // Reinicia la página a 1 si es necesario
        //     if (resetPage) this.page = 1;

        //     // Indica que se está cargando la información
        //     this.loading = true;

        //     // Construir la URL base con los parámetros
        //     let url = `/${this.apiResource}/records?${this.getQueryParameters()}`;

        //     // Agregar los parámetros de búsqueda
        //     if (this.form.BuscarPor && this.form.BuscarTexto) {
        //         url += `&BuscarPor=${this.form.BuscarPor}&BuscarTexto=${this.form.BuscarTexto}`;
        //     }
        //     console.log("URL solicitada:", url);

        //     // Hacer la solicitud al servidor
        //     return new Form()
        //         .get(url)
        //         .then(({ data }) => {
        //             // Actualizar los registros y la paginación
        //             this.records = data.data;
        //             this.totalItems = data.total;
        //             this.pageCount = data.last_page;
        //         })
        //         .catch((error) => {
        //             // Mostrar errores usando Vuex
        //             this.$store.dispatch('SHOW_ERROR', error);
        //         })
        //         .finally(() => {
        //             // Finaliza la carga
        //             this.loading_submit = false;
        //             this.loading = false;
        //         });
        // },


        getQueryParameters() {
            return QueryString.stringify({
                page: this.page,
                per_page: this.itemsPerPage,
                ...this.form.data(),
            });
        },
    },
};
</script>
