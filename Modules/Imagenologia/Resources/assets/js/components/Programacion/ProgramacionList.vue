<template>
  <v-card outlined>
    <v-card-title class="d-flex py-2">
      <VueIcon :icon="icon" class="mr-2" />
      <!-- <v-icon left>{{ icon }}</v-icon> -->
      <b class="mt-1">{{ title }}</b>
      <v-spacer></v-spacer>
      <v-btn
        color="#107D42"
        dark
        small
        @click="generarReporte()"
        :loading="form.busy"
      >
        <v-icon left>mdi-microsoft-excel</v-icon>
        Reporte
      </v-btn>
    </v-card-title>
    <v-divider class="ma-0"></v-divider>
    <v-card-text class="pa-0">
      <v-row class="pa-3" dense>
        <v-col cols="12" sm="6" md="4" lg="4">
          <v-text-field
            dense
            outlined
            type="search"
            clearable
            label="Buscar Filtro"
            v-model="form.BuscarTexto"
            hide-details="auto"
            :error="form.errors.has('BuscarTexto')"
            :error-messages="form.errors.get('BuscarTexto')"
            @keyup.enter="getData()"
            class="input-prepend"
          >
            <template #prepend>
              <div style="width: 150px">
                <v-select
                  dense
                  outlined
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
        <!-- IdServicio
        <v-col cols="12" sm="6" md="4" lg="3">
          <v-autocomplete
            dense
            outlined
            clearable
            :items="serviciosCE"
            label="Consultorio"
            v-model="form.IdServicio"
            hide-details="auto"
            :error="form.errors.has('IdServicio')"
            :error-messages="form.errors.get('IdServicio')"
            @change="getData()"
          ></v-autocomplete>
        </v-col> -->
        <!-- Fecha -->
        <v-col cols="6" sm="4" md="4" lg="3" class="custom-fecha">
          <v-text-field
            dense
            clearable
            outlined
            type="date"
            label="Fecha"
            v-model="form.Fecha"
            hide-details="auto"
            :error="form.errors.has('Fecha')"
            :error-messages="form.errors.get('Fecha')"
            @keyup.enter="getData()"
          ></v-text-field>
        </v-col>

        <v-col cols="2" sm="1" md="1" lg="1">
          <v-btn class="primary right" fab small @click="getData()">
            <v-icon>mdi-magnify</v-icon>
          </v-btn>
        </v-col>
      </v-row>
      <v-data-table
        dense
        :headers="headers"
        :items="items"
        disable-sort
        disable-filtering
        disable-pagination
        hide-default-footer
        :loading="form.busy"
      >
        <template v-slot:[`item.FechaHoraIngreso`]="{ item }">
          {{ item.FechaHoraIngreso | moment("DD/MM/YYYY HH:mm") }}
        </template>
        <template v-slot:[`item.Paciente`]="{ item }">
          {{ item.Paciente | capitalize }}
        </template>
        <template v-slot:[`item.ServicioIngreso`]="{ item }">
          {{ item.ServicioIngreso | capitalize }}
        </template>
        <template v-slot:[`item.MedicoIngreso`]="{ item }">
          {{ item.MedicoIngreso | capitalize }}
        </template>
        <template v-slot:[`item.EstadoCuenta`]="{ item }">
          <v-chip x-small dark :color="item.EstadoCuentaColor">{{
            item.EstadoCuenta
          }}</v-chip>
        </template>
        <template v-slot:[`item.Estado`]="{ item }">
          <v-chip x-small dark :color="item.EstadoColor">{{
            item.Estado
          }}</v-chip>
        </template>
        <template v-slot:[`item.TieneAlta`]="{ item }">
          <!-- Contenedor grid con 5 columnas fijas -->
          <div class="status-grid">
            <!-- Columna 1: Atendido -->
            <div class="status-cell">
              <v-icon
                v-if="item.TieneAlta && !item.Firma.IsSigned"
                color="success"
                size="18"
                title="Atendido"
                >mdi-check-bold</v-icon
              >
              <v-icon
                v-else-if="item.Firma.IsSigned && item.TieneAlta"
                color="firma"
                size="18"
                title="Firmado"
                >mdi-check-bold</v-icon
              >
              <v-icon
                v-else-if="!item.TieneAlta"
                color="white"
                size="18"
                title="No atendido"
                >mdi-check-bold</v-icon
              >
            </div>
          </div>
        </template>
        <template v-slot:[`item.actions`]="{ item }">
          <v-btn icon @click="goToConsulta(item)" v-if="item.IdEstado !== 0">
            <!-- 1. Si tiene alta y está observado (FUA o HIS) -->
            <v-icon
              v-if="
                item.TieneAlta &&
                (item.IdEstadoFua == 5 || item.EstadoHis?.Id == 4)
              "
              :title="getObservacionTitle(item)"
              color="warning"
              size="20"
              >mdi-alert</v-icon
            >

            <!-- 2. Si tiene alta y no está observado -->
            <v-icon v-else-if="item.TieneAlta" title="Visualizar" size="20"
              >mdi-eye</v-icon
            >

            <!-- 3. Si no tiene alta -->
            <v-icon v-else title="Atender" color="info" size="20"
              >mdi-arrow-right-drop-circle</v-icon
            >
          </v-btn>
        </template>
      </v-data-table>
    </v-card-text>
    <v-card-actions>
      <div style="width: 120px">
        <v-select
          dense
          outlined
          v-model="itemsPerPage"
          :items="[10, 15, 25, 50, 100]"
          label="Item por pagina"
          hide-details="auto"
          @change="getData()"
        ></v-select>
      </div>
      <v-pagination
        class="mx-auto"
        v-model="page"
        :length="pageCount"
        total-visible="7"
        @input="getData(false)"
      ></v-pagination>
    </v-card-actions>
  </v-card>
</template>

<script>
import moment from "moment";
export default {
  data: () => ({
    icon: "gif-calendario",
    title: "PROGRAMACIÓN DE ESTUDIOS",
    permiso: "ImagProgramacion",
    apiUrl: "/imagenologia/programacion",
    busy: false,

    form: new Form({
      Fecha: moment().format("YYYY-MM-DD"),
      BuscarPor: null,
      BuscarTexto: null,
      IdServicio: null,
    }),

    filtros: [
      { text: "N° Cuenta", value: "NroCuenta" },
      { text: "N° Historia", value: "NumeroHistoria" },
      { text: "N° Archivo", value: "NumeroArchivo" },
      { text: "Apellidos", value: "ApellidosNombres" },
    ],

    items: [],
    itemsPerPage: 15,
    pageCount: 0,
    page: 1,

    headers: [
      { text: "N° Cuenta", value: "IdCuentaAtencion", align: "center" },
      { text: "Fecha Ingreso", value: "FechaHoraIngreso", align: "center" },
      { text: "Paciente", value: "Paciente" },
      { text: "N° Historia Clínica", value: "NroDocumento", align: "center" },
      { text: "Estado Atención", value: "Estado", align: "center" },
      { text: "Financiamiento", value: "Plan", align: "center" },
      { text: "Consultorio", value: "ServicioIngreso" },
      { text: "Profesional de la Salud", value: "MedicoIngreso" },
      //   { text: "Triaje", value: "FechaTriaje", align: "center" },
      { text: "Atención", value: "TieneAlta", align: "center" },
      { text: "Acciones", value: "actions", align: "center" },
    ],
  }),

  mounted() {
    this.getData();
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

      return messages.join(" | ") || "Observado";
    },

    generarReporte() {
      this.form.busy = true;
      // Lógica para generar el reporte
      this.form.busy = false;
    },

    async getData(resetPage = true) {
      if (resetPage) this.page = 1;
      try {
        this.form.busy = true;
        const params = {
          ...this.form.data(),
          itemsPerPage: this.itemsPerPage,
          page: this.page,
        };
        const { data } = await axios.get(`${this.apiUrl}`, { params });
        this.items = data.data;
        this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.form.busy = false;
      }
    },

    async goToConsulta(item) {
      await this.$router.push({
        name: "imagenologia.programacion.consulta",
        params: { id: item.IdAtencion },
      });
    },
  },
};
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
  margin-top: 0px !important;
}

/* work with scoped */
/* /deep/ .v-input__prepend-outer {
        margin-top: 0px !important;
    } */
@media (min-width: 1264px) {
  /* breakpoint lg de Vuetify */
  .custom-width {
    flex: 0 0 12.5%; /* 1.5/12 = 12.5% */
    max-width: 12.5%;
  }
  .custom-fecha {
    flex: 0 0 20.8% !important; /* 2.5/12 = 20.8333% */
    max-width: 20.8% !important;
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
