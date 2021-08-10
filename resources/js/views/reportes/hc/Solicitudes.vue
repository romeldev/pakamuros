<template>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Reporte de citas solicitadas</h3>
                <hr/>
                <form @submit.prevent="generarReporte">
                    <v-row>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                  >Fecha inicio:
                  </span>
                                    <v-text-field
                                        class="form-control my-0 py-0"
                                        name="txtFecha"
                                        type="date"
                                        v-model="parametros.fechaMenor"
                                    ></v-text-field>
                                </div>
                            </div>
                        </v-col>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 200px !important"
                      id="input-edad"
                  >Hora inicio:
                  </span>
                                    <v-text-field
                                        type="time"
                                        class="form-control my-0 py-0"
                                        v-model="parametros.tiempoMenor"
                                    ></v-text-field>
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                    <v-divider></v-divider>
                    <v-row>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                  >Fecha fin:
                  </span>
                                    <v-text-field
                                        class="form-control my-0 py-0"
                                        name="txtFecha"
                                        type="date"
                                        v-model="parametros.fechaMayor"
                                    ></v-text-field>
                                </div>
                            </div>
                        </v-col>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 200px !important"
                      id="input-edad"
                  >Hora fin:
                  </span>
                                    <v-text-field
                                        type="time"
                                        class="form-control my-0 py-0"
                                        v-model="parametros.tiempoMayor"
                                    ></v-text-field>
                                </div>
                            </div>
                        </v-col>
                    </v-row>
                    <v-divider></v-divider>
                    <v-row>
                        <v-col cols="auto">
                            <div class="form-group">
                                <div class="input-group">
                  <span
                      class="input-group-text"
                      style="width: 150px !important"
                      id="input-date"
                  >Formato:
                  </span>
                                    <v-autocomplete
                                        dense
                                        solo
                                        single-line
                                        class="form-control"
                                        v-model="parametros.formato"
                                        :items="entriesFormatos"
                                        item-value="id"
                                        item-text="name"
                                    >
                                    </v-autocomplete>

                                    <v-btn
                                        v-if="parametros.formato === 'excel_call_center'"
                                        color="info"
                                        class="ml-2"
                                        title="Información respecto a formato"
                                        @click.stop="dialogInformationCallCenter = true">
                                        <v-icon>mdi-information</v-icon>
                                    </v-btn>

                                </div>
                            </div>
                        </v-col>
                    </v-row>
                    <button type="submit" class="btn btn-block btn-primary text-white">
                        Generar reporte
                    </button>
                </form>
            </div>

            <v-dialog
                v-model="dialogInformationCallCenter"
                max-width="500"
            >
                <v-card>
                    <v-card-title class="text-h5">
                        Reporte: Excel (Call Center)
                    </v-card-title>

                    <v-card-text>
                        Este reporte muestra la información en un orden específico acorde requerimientos de Call Center.
                        Así mismo, no muestra información de los siguientes servicios:

                        <v-data-table
                            dense
                            :headers="informationCallCenterHeaders"
                            :items="informationCallCenterData"
                            :items-per-page="5"
                        ></v-data-table>

                    </v-card-text>

                    <v-card-actions>
                        <v-btn
                            color="primary"
                            text
                            @click="dialogInformationCallCenter = false"
                        >
                            Cerrar
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>

        </div>
    </div>
</template>

<script>
export default {
    data: () => ({
        dialogInformationCallCenter: false,
        loading: true,
        cajas: null,
        reportes: null,
        parametros: {
            fechaMenor: new Date().toISOString().substr(0, 10),
            tiempoMenor: null,
            fechaMayor: new Date().toISOString().substr(0, 10),
            tiempoMayor: null,
            formato: 'pdf'
        },
        entriesFormatos: [
            {id: 'pdf', name: 'PDF'},
            {id: 'excel', name: 'Excel'},
            {id: 'excel_call_center', name: 'Excel (Call Center)'},
        ],
        errors: null,

        // Tabla: Servicios excluidos de Call Center
        informationCallCenterHeaders: [],
        informationCallCenterData: []
    }),
    watch: {},
    mounted() {
        this.initTableInformationCallCenter();
    },
    methods: {

        initTableInformationCallCenter() {
            this.informationCallCenterHeaders = [
                {text: "ID#", value: "IdServicio"},
                {text: "DESCRIPCIÓN", value: "Nombre"},
            ]

            this.informationCallCenterData = [
                // {"IdServicio": 25,   "Nombre":	"ECOGRAFÍA GINECO OBSTÉTRICA"},
                // {"IdServicio": 41,   "Nombre":	"ALTO RIESGO OBSTÉTRICO"},
                {"IdServicio": 60,   "Nombre":	"CRECIMIENTO Y DESARROLLO - CRED"},
                {"IdServicio": 78,   "Nombre":	"INMUNIZACIONES"},
                // {"IdServicio": 95,   "Nombre":	"ECOGRAFÍA OBSTÉTRICA"},
                {"IdServicio": 123,  "Nombre":	"CRED2"},
                {"IdServicio": 132,  "Nombre":	"MEDICINA GRAL I (PROGRAMAS)"},
                {"IdServicio": 168,  "Nombre":	"OBSTETRICIA PROCED"},
                {"IdServicio": 178,  "Nombre":	"SOP CX MAYOR GINECO OBSTETRICIA"},
                {"IdServicio": 187,  "Nombre":	"SOP CX MENOR GINECO OBSTETRICIA"},
                {"IdServicio": 194,  "Nombre":	"CRED"},
                {"IdServicio": 195,  "Nombre":	"INMUNIZACIONES"},
                {"IdServicio": 196,  "Nombre":	"TBC"},
                // {"IdServicio": 197,  "Nombre":	"VIH TARGA"},
                {"IdServicio": 199,  "Nombre":	"ZOONOSIS METAXENICA"},
                {"IdServicio": 240,  "Nombre":	"ADULTO MAYOR 1"},
                {"IdServicio": 248,  "Nombre":	"TOPICO DE GINECO-OBSTETRICO"},
                {"IdServicio": 257,  "Nombre":	"CRED2"},
                {"IdServicio": 264,  "Nombre":	"OBSTETRICIA II"},
                {"IdServicio": 265,  "Nombre":	"CONTROL CRED"},
                {"IdServicio": 274,  "Nombre":	"CONTROL CRED 1"},
                {"IdServicio": 1291, "Nombre":	"NEUMOLOGÍA - TBC"},
                {"IdServicio": 1293, "Nombre":	"MEDICINAL GENERAL 3 - CRED"},
                {"IdServicio": 1294, "Nombre":	"PSICOLOGIA (CRED) VIRT"},
                {"IdServicio": 1295, "Nombre":	"PSICOLOGIA (ADULTO MAYOR)"},
                {"IdServicio": 1296, "Nombre":	"ODONTOLOGIA 4 (CRED)"},
                {"IdServicio": 1297, "Nombre":	"ODONTOLOGIA 5 (CRED)"},
                {"IdServicio": 1298, "Nombre":	"ODONTOLOGIA 6 (CRED)"},
                {"IdServicio": 1299, "Nombre":	"ODONTOLOGIA 7 (ADULTO MAYOR)"},
                {"IdServicio": 1300, "Nombre":	"ODONTOLOGIA 8 (ADULTO MAYOR)"},
                {"IdServicio": 1301, "Nombre":	"ODONTOLOGIA 9 (ADULTO MAYOR)"},
                {"IdServicio": 1311, "Nombre":	"TAMIZAJE SALUD MENTAL 1"},
                {"IdServicio": 1312, "Nombre":	"TAMIZAJE SRQ Y VIOLENCIA (CRED) 1"},
                {"IdServicio": 1313, "Nombre":	"TAMIZAJE SRQ Y VIOLENCIA (ADULTO MAYOR) 1"},
                {"IdServicio": 1316, "Nombre":	"TAMIZAJE SALUD MENTAL 2"},
                {"IdServicio": 1317, "Nombre":	"TAMIZAJE SALUD MENTAL 3"},
                // {"IdServicio": 1326, "Nombre":	"VIH TARGA 2"},
                {"IdServicio": 1328, "Nombre":	"SALUD OCUPACIONAL 1 VIRT"},
                {"IdServicio": 1354, "Nombre":	"CRED 3 (VIRTUAL)"},
                {"IdServicio": 1355, "Nombre":	"CRED 4 (VIRTUAL)"},
                {"IdServicio": 1356, "Nombre":	"INMUNIZACIONES 2 VIRTUAL"},
                // {"IdServicio": 1361, "Nombre":	"INFECTOLOGIA - VIH"},
            ]
        },

        generarReporte() {
            let p = this.parametros;
            let query = "?";
            if (p.fechaMenor === null || p.fechaMayor === null) {
                this.toastError("Las fechas son obligatorias");
                return;
            }
            query = query + `formato=${p.formato}&`;
            query = query + `fechaMenor=${p.fechaMenor}&`;
            query = query + `fechaMayor=${p.fechaMayor}&`;
            query = query + `tiempoMenor=${p.tiempoMenor}&`;
            query = query + `tiempoMayor=${p.tiempoMayor}`;
            window.open(`/reports/hc/solicitadas/${query}`, "_blank");
        },
        swalMessage(msg, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: msg,
                icon: icon,
                confirmButtonText: "OK",
            });
        },
    },
};
</script>

<style></style>
