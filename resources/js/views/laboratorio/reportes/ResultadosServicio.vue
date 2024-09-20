<template>
    <div>
        <v-card elevation="0">
            <v-card-title>
                <h3>REPORTE RESULTADOS DE LABORATORIO </h3>
            </v-card-title>
            <v-card-subtitle>
                <v-row dense>
                    <v-col cols="12" md="2">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Apellidos y Nombres" v-model="form.ApellidosNombres" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-select label="Área" :items="meta['areas']" v-model="form.IdArea" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-select label="Estados" :items="estados" v-model="form.Estado" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Final" type="date" v-model="form.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N°Orden Med." v-model="form.IdReceta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="N°Cuenta" v-model="form.Cuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Referencia" v-model="form.CodigoReferencia" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete label="Servicio" :items="meta['servicios']" v-model="form.IdServicio"
                            hide-details dense outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-autocomplete label="Examen" :items="meta['examenes']" v-model="form.IdExamenPlantilla"
                            hide-details dense outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" class="d-flex justify-space-between" align-self="end">
                        <v-alert type="info" elevation="0" border="left" outlined>
                            LOS EXAMENES CONFIDENCIALES SOLO SE MOSTRARÁN SI EL USUARIO TIENE PERMISOS PARA VERLOS
                        </v-alert>
                    </v-col>
                    <v-col cols="6" class="d-flex justify-space-between" align-self="end">
                        <v-btn depressed class="btn btn-outline-secondary mb-2" block color="secundary"
                            :loading="form.busy" @click="limpiar()">
                            Limpiar
                        </v-btn>
                    </v-col>
                    <v-col cols="6" class="d-flex justify-space-between" align-self="end">
                        <v-btn depressed class="btn btn-outline-secondary mb-2" block color="primary" type="submit"
                            :loading="form.busy" @click="generarReporte()">
                            Generar reporte
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-subtitle>
        </v-card>
        <!-- <div class="container">
            <div class="row">
                <div class="col-12">
                    <h3>Reportes de Examenes de Inmunologia</h3>
                    <hr />
                    <form @submit.prevent="generarReporte">
                        <fieldset class="mb-1">
                            <legend style="font-size: 11px !important">FILTRAR POR ÁREA</legend>
                            <v-row>
                                <v-col cols="auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-text" id="inputGroup-sizing-default"
                                                style="width: 180px !important">Área:</span>
                                            <div>
                                                <v-select dense solo hide-details single-line class="form-control"
                                                    auto-select-first label="Seleccione el area"
                                                    v-model="parametros.IdAreaLaboratorio" :items="meta.areas">
                                                </v-select>
                                            </div>
                                        </div>
                                    </div>
                                </v-col>
                            </v-row>
                        </fieldset>
                        <fieldset class="mb-1">
                            <legend style="font-size: 11px !important">
                                FILTRAR POR SERVICIOS
                            </legend>
                            <v-row>
                                <v-col cols="auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-text" id="inputGroup-sizing-default"
                                                style="width: 180px !important">Servicio:</span>
                                            <div>
                                                <v-autocomplete dense solo hide-details single-line class="form-control"
                                                    auto-select-first label="Seleccione el servicio"
                                                    v-model="parametros.servicioId" :items="meta.servicios" clearable>
                                                </v-autocomplete>
                                            </div>
                                        </div>
                                    </div>
                                </v-col>
                            </v-row>
                        </fieldset>
                        <fieldset class="mb-1">
                            <legend style="font-size: 11px !important">
                                <input type="checkbox" id="cbox_cpt" v-model="parametros.filtrarPaciente"
                                    value="first_checkbox" class="blue--color" />
                                FILTRAR POR PACIENTE Y ESTADO DE LA ORDEN
                            </legend>
                            <v-row>
                                <v-col cols="9">
                                    <div class="input-group">
                                        <span class="input-group-text" id="inputGroup-sizing-default"
                                            style="width: 220px !important">Tipo búsqueda de paciente:</span>
                                        <div style="width: 200px !important">
                                            <v-select dense solo hide-details single-line
                                                :disabled="!parametros.filtrarPaciente" class="form-control"
                                                label="Tip. Busq. Paciente" v-model="parametros.tipBusSelecOrd"
                                                :items="tiposBusquedasOrd" item-value="id" item-text="value"
                                                persistent-hint></v-select>
                                        </div>
                                        <v-text-field class="form-control my-0 py-0" style="width: 170px !important"
                                            :disabled="!parametros.filtrarPaciente" v-model="parametros.searchValue"
                                            label="Parámetro búsqueda de paciente" single-line hide-details
                                            v-on:keyup.enter="generarReporte"></v-text-field>
                                        <div style="width: 200px !important">
                                            <v-select dense solo :dark="parametros.estadoBusSelecOrd === 'Incompleto'"
                                                hide-details single-line :class="parametros.estadoBusSelecOrd === 'Incompleto'
                                                    ? 'form-control error'
                                                    : 'form-control'
                                                    " label="Estados" v-model="parametros.estadoBusSelecOrd"
                                                :items="estadosBusquedasOrd" :disabled="!parametros.filtrarPaciente"
                                                item-value="id" item-text="value" persistent-hint></v-select>
                                        </div>
                                    </div>
                                </v-col>
                            </v-row>
                        </fieldset>
                        <v-divider></v-divider>
                        <fieldset class="mb-1">
                            <legend style="font-size: 11px !important">
                                FILTRAR POR FECHAS
                            </legend>
                            <v-row>
                                <v-col cols="auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-text" style="width: 150px !important"
                                                id="input-date">Fecha inicio:
                                            </span>
                                            <v-text-field class="form-control my-0 py-0" name="txtFecha" type="date"
                                                :disabled="!parametros.filtrarFechas"
                                                v-model="parametros.fechaMenor"></v-text-field>
                                        </div>
                                    </div>
                                </v-col>
                                <v-col cols="auto">
                                    <div class="form-group">
                                        <div class="input-group">
                                            <span class="input-group-text" style="width: 150px !important"
                                                id="input-date">Fecha fin:
                                            </span>
                                            <v-text-field class="form-control my-0 py-0" name="txtFecha" type="date"
                                                :disabled="!parametros.filtrarFechas"
                                                v-model="parametros.fechaMayor"></v-text-field>
                                        </div>
                                    </div>
                                </v-col>
                            </v-row>
                        </fieldset>


                        <v-row>
                            <v-col cols="6" class="d-flex justify-space-between" align-self="end">
                                <v-btn depressed class="btn btn-outline-secondary mb-2" block color="secundary"
                                    :loading="loading" @click="limpiar()">
                                    Limpiar
                                </v-btn>
                            </v-col>
                            <v-col cols="6" class="d-flex justify-space-between" align-self="end">
                                <v-btn depressed class="btn btn-outline-secondary mb-2" block color="primary"
                                    type="submit" :loading="loading" @click="generarReporte()">
                                    Generar reporte
                                </v-btn>
                            </v-col>
                        </v-row>
                    </form>
                </div>
            </div>
        </div> -->
    </div>
</template>

<script>
import queryString from "query-string";
import moment from 'moment';
export default {
    name: "ReportTestGroup",
    data: () => ({
        api: "/lab/common",
        meta: new Object(),
        estados: [
            { text: "Todos", value: "Todos" },
            { text: "Ingresado", value: "Ingresados" },
            { text: "Procesando", value: "Procesando" },
            { text: "Completado", value: "Completados" },
            { text: "Incompleto", value: "Incompletos" },
        ],
        form: new Form({
            hc: null,
            ApellidosNombres: null,
            Estado: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            IdReceta: null,
            IdServicio: null,
            IdExamenPlantilla: null,
            Cuenta: null,
            CodigoReferencia: null,
        }),
    }),
    async mounted() {
        await this.getMeta();
    },
    methods: {
        async getData() {

        },
        async getMeta() {
            try {
                let params = new Object();
                params.service = "getMetaResultadoServicio";
                const { data } = await axios.get(this.api, { params });
                this.meta = data;
            } catch (error) {
                this.$toast2('error', 'Error al obtener los datos');
            }
        },
        getParams() {
            return queryString.stringify({
                ...this.form.data(),
            });
        },
        generarReporte() {
            window.open(`/lab/reporte/resultados?${this.getParams()}`, "_blank");
        },
        limpiar() {
            this.form.reset();
            this.form.clear();
        },

    },
};
</script>

<style scoped>
fieldset {
    display: block;
    margin-inline-start: 2px !important;
    margin-inline-end: 2px !important;
    padding-block-start: 0.35em !important;
    padding-inline-start: 0.75em !important;
    padding-inline-end: 0.75em !important;
    padding-block-end: 0.625em !important;
    min-inline-size: min-content !important;
    border-width: 1px !important;
    border-style: groove !important;
    border-color: threedface !important;
    border-image: initial !important;
    width: 100%;
    height: 100%;
}

legend {
    font-size: 14px;
    display: block !important;
    padding-inline-start: 2px !important;
    padding-inline-end: 2px !important;
    border-width: initial !important;
    border-style: none !important;
    border-color: initial !important;
    border-image: initial !important;
}
</style>
