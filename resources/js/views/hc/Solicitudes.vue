<template>
    <v-card elevation="0">
        <v-card-title>
            <CDataFilter iconTag="gif-cita" textTag="CITAS SOLICITADAS" @click:search="getData()" filter enableDownload>
                <template #body.append>
                    <!-- <v-col md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="CUENTA" v-model="form.idCuenta" hide-details dense outlined clearable
                            @change="getData()" @keydown.enter="getData()"></v-text-field>
                    </v-col> -->

                    <!-- <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.medicoId" label="MEDICO" outlined :items="medicos"
                            item-value="IdMedico" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete dense hide-details v-model="form.especialidadId" label="ESPECIALIDAD" outlined
                            :items="especialidades" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col> -->
                    <!-- <v-col cols="12" md="2">
                        <v-autocomplete :items="_servicios" outlined multiple chips dense hide-details clearable
                            label="SERVICIOS" v-model="serviciosSelected" @change="getData()" @keydown.enter="getData()">
                            <template v-slot:selection="{ item, index }">
                                <v-chip v-if="index === 0">
                                    <span>{{ item.text }}</span>
                                </v-chip>
                                <span v-if="index === 1" class="grey--text text-caption">
                                    (+{{ serviciosSelected.length - 1 }} otros)
                                </span>
                            </template>
</v-autocomplete>
</v-col> -->
                    <!-- <div class="col-md-3 col-lg-3"> -->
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
                    <v-col cols="12" md="2" >
                        <v-autocomplete outlined dense :items="especialidades" label="Servicios"
                            v-model="form.especialidadId" hide-details="auto" clearable
                            :error="form.errors.has('IdEspecialidad')" @change="changeEspecialidad()"
                            :error-message="form.errors.get('IdEspecialidad')"  @keypress="onlyLetters"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete outlined dense :items="medicosComp" item-value="IdMedico"
                            item-text="ApellidosNombres" label="Profesional de la salud" v-model="form.medicoId"
                            hide-details="auto" clearable :error="form.errors.has('IdMedico')"
                            :error-message="form.errors.get('IdMedico')" @change="changeMedico()" @keypress="onlyLetters">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-autocomplete outlined dense :items="consultorioComp" item-value="IdServicio"
                            item-text="Nombre" label="Consultorios" v-model="form.serviciosId" hide-details="auto"
                            :error="form.errors.has('IdServicio')" clearable
                            :error-message="form.errors.get('IdServicio')"></v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="date" v-model="form.date_start"
                            label="Fecha Inicio" @change="getData()" @keydown.enter="getData()"
                            clearable></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="time" v-model="form.time_start"
                            label="Hora inicio" @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="date" v-model="form.date_end" label="Fecha Fin"
                            @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field hide-details dense outlined type="time" v-model="form.time_end" label="Hora fin"
                            @change="getData()" @keydown.enter="getData()" clearable></v-text-field>
                    </v-col>
                    <!-- <v-spacer></v-spacer> -->
                </template>
                <!-- <template #footer.append>
                    <v-row class="mt-2" dense>
                        <v-btn color="error" @click.prevent="clickDownload('pdf')" :loading="loading_submit">
                            <v-icon left>
                                mdi-file-document </v-icon>Exportar PDF</v-btn>
                        <v-btn color="info" @click.prevent="clickDownload('pdf-admision')" :loading="loading_submit">
                            <v-icon
                                left>
                                mdi-file-document </v-icon>Exportar PDF(ADMISIÓN)</v-btn>
                        <v-btn color="success" @click.prevent="clickDownload('excel')" :loading="loading_submit">
                            <v-icon
                                left>
                                mdi-microsoft-excel </v-icon>Exportar Excel</v-btn>
                        <v-btn color="warning" @click.prevent="clickDownload('excel-tec-enfermeria')"
                            :loading="loading_submit"><v-icon left> mdi-microsoft-excel 
                            </v-icon>Exportar Excel (TEC.
                            ENFERMERIA)
                        </v-btn>
               <v-btn color="primary" @click.prevent="clickDownload('excel-callcenter')"
                            :loading="loading_submit"><v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel (CALL
                            CENTER)</v-btn>
                        <v-btn color="primary" class="ml-2" title="Información respecto a formato CALL CENTER"
                            @click.stop="dialogInformationCallCenter = true">
                            <v-icon>mdi-information</v-icon>
                        </v-btn> 
                    </v-row>
                </template> -->
                <template #footer.append>
                    <div class="d-flex">
                        <v-btn color="error" @click.prevent="clickDownload('pdf')"  dark small  :loading="loading_submit"
                            class="mr-2">
                            <v-icon left>
                                mdi-file-document </v-icon>Exportar PDF</v-btn>
                         <!-- <v-btn color="info" @click.prevent="clickDownload('pdf-admision')" dark small  :loading="loading_submit"
                            class="mr-2">
                            <v-icon left>
                                mdi-file-document </v-icon>Exportar PDF(ADMISIÓN)</v-btn>
                    <v-btn color="success" @click.prevent="clickDownload('excel')" :loading="loading_submit"
                            class="mr-2">
                            <v-icon left>
                                mdi-microsoft-excel </v-icon>Exportar Excel</v-btn> -->


                                <v-btn color="#107D42" dark small  @click.prevent="clickDownload('excel')"
                    :loading="loading_submit"   class="mr-2">
                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                  </v-btn>

                        <v-btn color="warning" @click.prevent="clickDownload('excel-tec-enfermeria')"
                            :loading="loading_submit" dark small ><v-icon left> mdi-microsoft-excel
                            </v-icon left>Exportar Excel (TEC.
                            ENFERMERIA)
                        </v-btn>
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
        apiResource: "hc/solicitadas",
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
                text: "Fecha",
                align: "center",
                sortable: false,
                value: "Fecha",
            },
            {
                text: "Hora Inicio.",
                align: "center",
                sortable: false,
                value: "HoraInicio",
            },
            {
                text: "Fuente Financiamiento",
                align: "center",
                sortable: false,
                value: "FuenteFinanciamiento",
            },
            {
                text: "Profesional de la Salud",
                align: "center",
                sortable: false,
                value: "Doctor",
            },
            {
                text: "Servicio",
                align: "center",
                sortable: false,
                value: "Servicio",
            },
            {
                text: "Paciente",
                align: "center",
                sortable: false,
                value: "ApellidoPaterno",
            },
            {
                text: "N° Historia Clínica",
                align: "center",
                sortable: false,
                value: "NroDocumento",
            },
            {
                text: "N° Cuenta",
                align: "center",
                sortable: false,
                value: "IdCuentaAtencion",
            },
            {
                text: "N° Archivo",
                align: "center",
                sortable: false,
                value: "NroHistoriaClinica",
            },
            {
                text: "Teléfono",
                align: "center",
                sortable: false,
                value: "Telefono",
            },
            {
                text: "N° Referencia",
                align: "center",
                sortable: false,
                value: "NroReferencia",
            },
            {
                text: "Referencia",
                align: "center",
                sortable: false,
                value: "Referencia",
            },
        ];
        this.informationCallCenterHeaders = [
            { text: "ID#", value: "IdServicio" },
            { text: "DESCRIPCIÓN", value: "Nombre" },
        ];

        this.informationCallCenterData = [
            // {"IdServicio": 25,   "Nombre":	"ECOGRAFÍA GINECO OBSTÉTRICA"},
            // {"IdServicio": 41,   "Nombre":	"ALTO RIESGO OBSTÉTRICO"},
            { IdServicio: 60, Nombre: "CRECIMIENTO Y DESARROLLO - CRED" },
            { IdServicio: 78, Nombre: "INMUNIZACIONES" },
            // {"IdServicio": 95,   "Nombre":	"ECOGRAFÍA OBSTÉTRICA"},
            { IdServicio: 123, Nombre: "CRED2" },
            { IdServicio: 132, Nombre: "MEDICINA GRAL I (PROGRAMAS)" },
            { IdServicio: 168, Nombre: "OBSTETRICIA PROCED" },
            { IdServicio: 178, Nombre: "SOP CX MAYOR GINECO OBSTETRICIA" },
            { IdServicio: 187, Nombre: "SOP CX MENOR GINECO OBSTETRICIA" },
            { IdServicio: 194, Nombre: "CRED" },
            { IdServicio: 195, Nombre: "INMUNIZACIONES" },
            { IdServicio: 196, Nombre: "TBC" },
            // {"IdServicio": 197,  "Nombre":	"VIH TARGA"},
            { IdServicio: 199, Nombre: "ZOONOSIS METAXENICA" },
            { IdServicio: 240, Nombre: "ADULTO MAYOR 1" },
            { IdServicio: 248, Nombre: "TOPICO DE GINECO-OBSTETRICO" },
            { IdServicio: 257, Nombre: "CRED2" },
            { IdServicio: 264, Nombre: "OBSTETRICIA II" },
            { IdServicio: 265, Nombre: "CONTROL CRED" },
            { IdServicio: 274, Nombre: "CONTROL CRED 1" },
            { IdServicio: 1291, Nombre: "NEUMOLOGÍA - TBC" },
            { IdServicio: 1293, Nombre: "MEDICINAL GENERAL 3 - CRED" },
            { IdServicio: 1294, Nombre: "PSICOLOGIA (CRED) VIRT" },
            { IdServicio: 1295, Nombre: "PSICOLOGIA (ADULTO MAYOR)" },
            { IdServicio: 1296, Nombre: "ODONTOLOGIA 4 (CRED)" },
            { IdServicio: 1297, Nombre: "ODONTOLOGIA 5 (CRED)" },
            { IdServicio: 1298, Nombre: "ODONTOLOGIA 6 (CRED)" },
            { IdServicio: 1299, Nombre: "ODONTOLOGIA 7 (ADULTO MAYOR)" },
            { IdServicio: 1300, Nombre: "ODONTOLOGIA 8 (ADULTO MAYOR)" },
            { IdServicio: 1301, Nombre: "ODONTOLOGIA 9 (ADULTO MAYOR)" },
            { IdServicio: 1311, Nombre: "TAMIZAJE SALUD MENTAL 1" },
            { IdServicio: 1312, Nombre: "TAMIZAJE SRQ Y VIOLENCIA (CRED) 1" },
            { IdServicio: 1313, Nombre: "TAMIZAJE SRQ Y VIOLENCIA (ADULTO MAYOR) 1" },
            { IdServicio: 1316, Nombre: "TAMIZAJE SALUD MENTAL 2" },
            { IdServicio: 1317, Nombre: "TAMIZAJE SALUD MENTAL 3" },
            // {"IdServicio": 1326, "Nombre":	"VIH TARGA 2"},
            { IdServicio: 1328, Nombre: "SALUD OCUPACIONAL 1 VIRT" },
            { IdServicio: 1354, Nombre: "CRED 3 (VIRTUAL)" },
            { IdServicio: 1355, Nombre: "CRED 4 (VIRTUAL)" },
            { IdServicio: 1356, Nombre: "INMUNIZACIONES 2 VIRTUAL" },
            // {"IdServicio": 1361, "Nombre":	"INFECTOLOGIA - VIH"},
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
                // if(this.form.Fecha) {
                //     let idsFecha = this.programacionesByServicio.filter(x => x.Fecha == this.form.Fecha).map(x => x.IdMedico)
                //     idsFecha = [...new Set(idsFecha)];
                //     medicos =  medicos.filter(medico => idsFecha.includes(medico.IdMedico));
                // }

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
        // async changeEspecialidad() {
        //     this.form.IdMedico = null; // Reiniciar el médico seleccionado

        //     // Llamar a changeMedico para manejar la lógica de selección de médico
        //     await this.changeMedico();

        //     // Verificar si hay una especialidad seleccionada
        //     if (!this.form.IdEspecialidad) return;

        //     // Aquí puedes incluir cualquier lógica adicional que necesites
        //     // relacionada con la especialidad seleccionada
        // },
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
        // async getMetaCita() {
        //     try {
        //         const params = {
        //             service: 'getMetaCita',
        //             periodo: this.form.Periodo,
        //         }
        //         const { data } = await this.form.get('/externa/common', { params })
        //         this.medicos = data.data.medicos.sort((a, b) => a.ApellidosNombres.localeCompare(b.ApellidosNombres))
        //         this.servicios = data.data.servicios
        //         this.especialidades = data.data.especialidades
        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', 'No se pudo cargar meta de citas')
        //     }
        // },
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

        // getData(resetPage=true) {
        //     if(resetPage) this.page = 1
        //     this.loading = true;
        //     let url = `/${this.apiResource}/records?`;
        //     return new Form()
        //         .get(`${url}${this.getQueryParameters()}`)
        //         .then(({ data }) => {
        //             this.records = data.data;
        //             this.totalItems = data.total;        
        //             this.pageCount = data.last_page;
        //         }).catch((error) => {
        //             this.$store.dispatch('SHOW_ERROR', error)
        //         }).finally(() => {
        //             this.loading_submit = false;
        //             this.loading = false;
        //         });

        // },
        getData(resetPage = true) {
            // Reinicia la página a 1 si es necesario
            if (resetPage) this.page = 1;

            // Indica que se está cargando la información
            this.loading = true;

            // Construir la URL base con los parámetros
            let url = `/${this.apiResource}/records?${this.getQueryParameters()}`;

            // Agregar los parámetros de búsqueda
            if (this.form.BuscarPor && this.form.BuscarTexto) {
                url += `&BuscarPor=${this.form.BuscarPor}&BuscarTexto=${this.form.BuscarTexto}`;
            }

            // Hacer la solicitud al servidor
            return new Form()
                .get(url)
                .then(({ data }) => {
                    // Actualizar los registros y la paginación
                    this.records = data.data;
                    this.totalItems = data.total;
                    this.pageCount = data.last_page;
                })
                .catch((error) => {
                    // Mostrar errores usando Vuex
                    this.$store.dispatch('SHOW_ERROR', error);
                })
                .finally(() => {
                    // Finaliza la carga
                    this.loading_submit = false;
                    this.loading = false;
                });
        },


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
