<template>
        <div class="pa-4">
            <v-card outlined class="mx-auto elevation-2 justify-center" width="550">
                <v-card-title>
        <v-icon left>mdi-file</v-icon>
        IMPRIME FORMATO HIS
        <v-spacer></v-spacer>
      </v-card-title>
      <v-divider class="ma-0"></v-divider>
                <v-card-text>
                    <v-row dense>
                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-autocomplete
                        outlined
                        dense
                        :items="_medicos"
                        v-model="form.IdMedico"
                        label="Médico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- IdServicio -->
                    <v-col cols="12">
                        <v-autocomplete
                        outlined
                        dense
                        :items="_serviciosCe"
                        v-model="form.IdServicio"
                        label="Consultorio CE"
                        hide-details="auto"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        ></v-autocomplete>
                    </v-col>
                    <!-- Turno -->
                    <v-col cols="12">
                        <v-select
                        outlined
                        dense
                        :items="turnos"
                        v-model="form.Turno"
                        label="Turno"
                        hide-details="auto"
                        :error="form.errors.has('Turno')"
                        :error-messages="form.errors.get('Turno')"
                        @change="changeTurno()"
                        ></v-select>
                    </v-col>
                    <!-- Fecha -->
                    <v-col cols="12" sm="6">
                        <v-text-field
                        outlined
                        dense
                        type="datetime-local"
                        v-model="form.FechaInicio"
                        label="Fecha"
                        hide-details="auto"
                        :error="form.errors.has('FechaInicio')"
                        :error-messages="form.errors.get('FechaInicio')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                        outlined
                        dense
                        type="datetime-local"
                        v-model="form.FechaFin"
                        label="Inicio"
                        hide-details="auto"
                        :error="form.errors.has('FechaFin')"
                        :error-messages="form.errors.get('FechaFin')"
                        ></v-text-field>
                    </v-col>
                    <!--v-col cols="12" md="6" class="py-0">
                        <v-checkbox label="Agregar Procedimientos"
                                hide-details="auto"
                                v-model="form.procedimientos">
                        </v-checkbox>
                    </v-col>
                    <v-col cols="12" md="6" class="py-0">
                        <v-checkbox label="Agregar Órdenes Médicas"
                                    hide-details="auto"
                                    v-model="form.ordenes">
                        </v-checkbox>
                    </v-col-->
                    <v-col cols="12" sm="12" md="12" class="d-flex justify-start">
                        <v-checkbox label="Agregar Triaje"
                                readonly
                                hide-details="auto" class="custom-checkbox"
                                v-model="form.triaje">
                        </v-checkbox>
                    </v-col>
                    <v-col cols="12" sm="12" md="12" class="d-flex justify-end">
                        <v-spacer></v-spacer>
                        <v-btn class="primary" :block="$vuetify.breakpoint.smAndDown" @click="generateReport()"><v-icon left>mdi-file</v-icon>GENERAR</v-btn>
                    </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </div>
</template>

<script>
import { mapState } from "vuex";
export default {
  data() {
    return {
      filtros: [
        { text: "Fecha Atención", value: "FechaAtencion" },
        { text: "Fecha Cita", value: "FechaCita" },
        { text: "Mes de Atención", value: "MesAtencion" },
      ],

      turnos: [
        { text: "Mañana", value: "M" },
        { text: "Tarde", value: "T" },
      ],

      form: new Form({
        IdMedico: null,
        IdServicio: null,
        Turno: null,
        procedimientos: false,
        ordenes: false,
        triaje: true,
        FechaInicio: this.$moment().format("YYYY-MM-DD 07:30"),
        FechaFin: this.$moment().format("YYYY-MM-DD 13:59"),
      }),

      /*meta: {
        servicios: [],
        servicios: [],
      },
      loadingMeta: false,
      loadedMeta: false,*/
    };
  },

  computed: {
    ...mapState({
      medicos: state => state.repo.maestras.medicos,
      servicios: state => state.repo.maestras.servicios,
    }),

    _medicos(){
      return this.medicos.filter(item => item.esActivo)
    },

    _serviciosCe(){
      return this.servicios.filter(item => item.IdTipoServicio == 1)
    }
  },

  mounted() {
    this.autoSelectMedico();
    this.autoSelectTurno();
  },

  methods: {
    autoSelectMedico() {
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico) {
        this.form.IdMedico = IdMedico
      }
    },

    autoSelectTurno() {
      // establecer el turno en mañana o tarde dependiendo de la hora actual
      const hora = this.$moment().format("HH:mm");
      if (hora >= "07:30" && hora <= "13:59") {
        this.form.Turno = "M";
      } else {
        this.form.Turno = "T";
        this.changeTurno();
      }
    },

    changeTurno() {
      if (this.form.Turno == "M") {
        this.form.FechaInicio = this.$moment().format("YYYY-MM-DD 07:30");
        this.form.FechaFin = this.$moment().format("YYYY-MM-DD 13:59");
      } else {
        this.form.FechaInicio = this.$moment().format("YYYY-MM-DD 14:00");
        this.form.FechaFin = this.$moment().format("YYYY-MM-DD 23:59");
      }
    },

    validateForm() {

      console.log(this.form.data())
      this.form.errors.clear();
      if (this.form.IdMedico == null) {
        this.form.errors.set("IdMedico", "Seleccione un médico");
      }
      if (this.form.IdServicio == null) {
        this.form.errors.set("IdServicio", "Seleccione un servicio");
      }
      if (this.form.Turno == null) {
        this.form.errors.set("Turno", "Seleccione un turno");
      }
      if (this.form.FechaInicio == null || this.form.FechaInicio == "") {
        this.form.errors.set("FechaInicio", "Seleccione la fecha inicial");
      }
      if (this.form.FechaFin == null || this.form.FechaFin == "") {
        this.form.errors.set("FechaFin", "Seleccione la fecha final");
      }
      return this.form.errors.any()==false;
    },

    generateReport() {
      if(this.validateForm() == false) return;

      const params = [
        `IdMedico=${this.form.IdMedico}`,
        `IdServicio=${this.form.IdServicio}`,
        /*`Ordenes=${this.form.ordenes}`,
        `Procedimientos=${this.form.procedimientos}`,*/
        `Triaje=${this.form.triaje}`,
        `Turno=${this.form.Turno}`,
        `FechaFin=${this.form.FechaFin}`,
        `FechaInicio=${this.form.FechaInicio}`,
      ].join("&");

      window.open(`/his/reporte/pdf?${params}`, "_blank");
    },

    onChangeBuscarPor() {
      if (this.form.BuscarPor == "MesAtencion") {
        if (this.form.Fecha == null) {
          this.form.Fecha = this.$moment().format("YYYY-MM");
        } else {
          this.form.Fecha = this.$moment(this.form.Fecha).format("YYYY-MM");
        }
      } else {
        if (this.form.Fecha == null) {
          this.form.Fecha = this.$moment().format("YYYY-MM-DD");
        } else {
          this.form.Fecha = this.$moment(this.form.Fecha).format("YYYY-MM-DD");
        }
      }
    },

    /*async getMeta() {
      try {
        this.loadingMeta = true;
        const params = {
          service: "getMetaReporteHis",
        };
        const { data } = await this.form.get("/externa/common", { params });
        this.meta = data;
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },*/
  },
};
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
