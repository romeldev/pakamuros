<template>
    <div>
        <v-card elevation="0">
            <v-card-subtitle>
                <!-- class="pa-3 ml-2 mr-2 mt-1" -->
                <fieldset>
                    <legend class="full-width">
                    <v-row dense no-gutters justify="space-between">
                        <v-col cols="auto">
                            <v-chip small label outlined>
                                <v-icon small left>{{ icon }}</v-icon>
                                {{ title }}
                            </v-chip>
                            <!-- <v-btn text class="font-weight-bold font-custom control-label"
                                :color="isVisible ? 'error' : 'primary'"
                                @click="toggleVisibility"
                                dark>
                                <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                            </v-btn> -->
                            <!-- <v-spacer></v-spacer> -->

                        </v-col>
                        <v-col cols="auto" class="text-right">
                            <v-btn depressed class="btn btn-outline-secondary ml-2" small color="secundary" :loading="form.busy"
                                @click="limpiar()">
                                <v-icon left>mdi-broom</v-icon>
                                LIMPIAR
                            </v-btn>
                            <v-btn depressed small class="ml-2" color="error" :loading="form.busy" @click="generarReporte()">
                                <v-icon left>mdi-file-pdf-box</v-icon>
                                GENERAR PDF CONSOLIDADO
                                <!-- PDF CONSOLIDADO -->
                            </v-btn>
                        </v-col>
                    </v-row>
                </legend>
                <v-row dense v-if="isVisible">
                    <v-col cols="12" sm="6" md="5" lg="4">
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
                    <!-- <v-col cols="6" sm="4" md="3">
                        <PacienteField v-model="form.hc" @keydown:enter="getData()" @change="getData()" clearable>
                        </PacienteField>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-text-field label="Apellidos y Nombres" v-model="form.ApellidosNombres" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-text-field label="N° Documento" v-model="form.NroDocumento" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field> 
                    </v-col>-->
                    <v-col cols="6" sm="6" md="4" lg="2">
                        <v-select label="Estados" :items="estados" v-model="form.Estado" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="3">
                        <v-text-field label="Fecha Final" type="date" v-model="form.fechaFin" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="3" lg="3">
                        <v-text-field label="N° Orden Médica" v-model="form.IdReceta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="6" sm="4" md="3">
                        <v-text-field label="N° Cuenta" v-model="form.Cuenta" hide-details dense outlined clearable
                            v-mask="'################'" @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col> -->
                    <v-col cols="6" sm="4" md="3" lg="3">
                        <v-text-field label="Referencia" v-model="form.CodigoReferencia" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="6" sm="4" md="3" lg="3">
                        <v-select label="Área" :items="meta['areas']" v-model="form.IdArea" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="4" md="3" lg="3">
                        <v-autocomplete label="Consultorio" :items="meta['servicios']" v-model="form.IdServicio"
                            hide-details dense outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="10" sm="6" md="3" lg="3">
                        <v-autocomplete label="Examen" :items="meta['examenes']" v-model="form.IdExamenPlantilla"
                            hide-details dense outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="auto" small class="text-left">
                        <v-btn class="primary" small fab @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                </v-row>
                </fieldset>
            </v-card-subtitle>
            <v-card-text>
                <v-data-table :headers="headers" :items="items" :loading="form.busy" disable-sort
                    :items-per-page="pagination.per_page" class="elevation-2 rounded" @update:page="handlePageChange"
                    @update:items-per-page="handlePageSizeChange" :server-items-length="pagination.total"
                    :loading-text="'Consultando items...'">
                    <template slot="item.IdOrdenLaboratorio" slot-scope="{ item }">
                        <v-chip label x-small outlined>{{ item.IdOrdenLaboratorio }}</v-chip>
                        <v-chip label x-small outlined
                            :color="item.GeneraPago && isNull(item.CodigoReferencia) ? 'error' : ''">
                            <v-icon left v-if="item.GeneraPago && isNull(item.CodigoReferencia)"
                                title="NO TIENE PAGO EN CAJA">mdi-alert</v-icon>
                            {{ item.CodigoReferencia }}
                        </v-chip>
                    </template>
                    <template slot="item.ApellidosNombres" slot-scope="{ item }">
                        {{ item.ApellidosNombres | capitalize }}
                    </template>
                    <template #item.FechaCreacion="{ item }">
                        {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD-MM-YYYY HH:mm") }}
                    </template>
                    <template #item.Estado="{ item }">
                        <v-chip :color="item.EstadoColor" label x-small>{{ item.Estado }}</v-chip>
                        <v-chip v-if='item.NumeroImpresion' :color="item.EstadoColorImpresion" label x-small outlined>
                            {{ item.NumeroImpresion }}
                        </v-chip>
                    </template>
                    <template #item.Areas="{ item }">
                        <ul class="p-0 m-0">
                            <li v-for="(area, i) in item.Areas" :key="i" class="p-0 m-0 font-weight-bold">
                                <span style="font-size: 0.6rem" class="py-0 my-0">{{ area.Nombre }}</span>
                            </li>
                        </ul>
                    </template>
                    <template #item.DescripcionServicio="{ item }">
                        <v-chip class="ma-2 py-0 my-0 font-weight-bold" label outlined x-small
                            v-text="item.DescripcionServicio">
                        </v-chip><br />
                        <v-chip class="ma-2 py-0 my-0" v-if="item.TipoServicio != null" label x-small
                            :color="item.TipoServicio.Color">
                            <b>{{ item.TipoServicio?.Descripcion }}</b>
                        </v-chip>
                    </template>
                    <template #item.Sexo="{ item }">
                        <v-chip class="ma-2 py-0 my-0" label small outlined :set="isMen = (item.Sexo != 'Femenino')"
                            :color="isMen ? 'primary' : 'error'">
                            <v-icon left>
                                {{ isMen ? 'mdi-face-man' : 'mdi-face-woman' }}
                            </v-icon>
                            <b>{{ item.Edad }}</b>
                        </v-chip>
                    </template>
                    <template #item.actions="{ item }">
                        <v-btn icon @click="verReporte(item)"><v-icon color="error"> mdi-file-pdf-box
                            </v-icon></v-btn>
                    </template>
                </v-data-table>
                <PDFDialog ref="pdfDialog"></PDFDialog>
            </v-card-text>
        </v-card>
    </div>
</template>

<script>
import queryString from "query-string";
import moment from 'moment';
export default {
    name: "ReportTestGroup",
    data: () => ({
        icon: 'mdi-file',
        title: 'RESULTADOS DE LABORATORIO POR CONSULTORIO',
        api: "/lab/common",
        isVisible: true,  //Controla la visibilidad
        meta: new Object(),
        estados: [
            { text: "Ingresado", value: "Ingresados" },
            { text: "Procesando", value: "Procesando" },
            { text: "Completado", value: "Completados" },
            { text: "Incompleto", value: "Incompletos" },
        ],
        items: [],
        form: new Form({
            // hc: null,
            // ApellidosNombres: null,
            // NroDocumento: null,
            Estado: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            IdReceta: null,
            IdServicio: null,
            IdExamenPlantilla: null,
            // Cuenta: null,
            CodigoReferencia: null,
            BuscarPor: 'hc',
            BuscarTexto: null,
        }),
        pagination: new Form({
            per_page: 10,
            current_page: 1,
            page: 1,
            total: 0,
        }),
        filtros: [
            { text: 'N° Cuenta', value: 'Cuenta' },
            { text: 'N° Historia Clínica', value: 'hc' },
            // { text: 'N° Documento', value: 'NroDocumento' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
        ],
        headers: [
            { text: "N° Orden/Código", value: "IdOrdenLaboratorio", width: "4rem", align: 'center' },
            { text: "N° Orden Médica", value: "IdReceta", width: "6rem", align: 'center' },
            { text: "Estado", value: "Estado", width: "5rem", sortable: false, align: 'center' },
            { text: "N° Cuenta", value: "IdCuenta", width: "4rem", align: 'center' },
            { text: "N° Historia Clínica", value: "NroDocumento", sortable: false, align: 'center' },
            { text: "N° Archivo", value: "NroHistoriaClinica", sortable: false, align: 'center' },
            { text: "Paciente", value: "ApellidosNombres", sortable: false, align: 'center' },
            { text: "Sexo/Edad", value: "Sexo", sortable: false, align: 'center' },
            { text: "Servicio", value: "DescripcionServicio", sortable: false, align: 'center' },
            { text: "Áreas", value: "Areas", sortable: false, align: 'center' },
            //{ text: "Medic. Tratan.", value: "DescripcionMedicoTratante", sortable: false },
            { text: "Fecha", value: "FechaCreacion", sortable: false, align: 'center' },
            { text: "Acciones", value: "actions", sortable: false, align: 'center' },
        ],
    }),
    async mounted() {
        this.getData()
        await this.getMeta();
    },
    methods: {
        async handlePageChange(page) {
            this.pagination.page = page;
            this.pagination.current_page = page;
            await this.getData(false);
        },
        toggleVisibility() {
            this.isVisible = !this.isVisible; // Cambia la visibilidad
        },
        async handlePageSizeChange(size) {
            this.pagination.per_page = size;
            this.pagination.current_page = 1;
            await this.getData();
        },
        async getData(reset = true) {
            if (reset) this.pagination.current_page = 1;
            try {
                this.items = [];
                let { data } = await this.form.get(`/lab/orden?${this.getParams()}`);
                this.items = data.data;
                this.pagination.total = data.meta.total;
                this.pagination.per_page = parseInt(data.meta.per_page);
                this.pagination.current_page = data.meta.current_page;
                console.log(data);
            } catch (error) {
                this.$toast2('error', 'Error al obtener los datos');
            }
        },
        verReporte(item) {
            let url = `/lab/orden/export/${item.IdOrdenLaboratorio}?onlyview=1`;
            this.$refs.pdfDialog.openForm(url);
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
                ...this.pagination.data(),
                ...this.form.data(),
            });
        },
        generarReporte() {
            window.open(`/lab/reporte/resultados?${queryString.stringify(this.form.data())}`, "_blank");
        },
        limpiar() {
            this.form.reset();
            this.form.clear();
            this.pagination.reset();
            this.pagination.clear();
            this.items = [];
        },

    },
};
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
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
