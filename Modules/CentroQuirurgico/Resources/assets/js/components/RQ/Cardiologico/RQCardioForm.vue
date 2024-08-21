<template>
  <v-dialog v-model="dialog" scrollable persistent max-width="90rem" :fullscreen="$vuetify.breakpoint.smAndDown">
    <v-card>
      <v-card-title>
        <span class="headline">
          <v-icon left> {{ icon }} </v-icon> {{ title }}
        </span>
        <AtencionField ref="atencionFieldRef" clearable disabledSearched v-model="form.IdCuenta"
          @handleItem="handleCuenta" :readonly="readonly || !isCreate"
          apiUrl="/cqx/common" service="getAtenciones"
          :disableSelectFunction="(x) => x.IdEstadoCuenta != 1" :loading="form.busy"
          :error="form.errors.has('IdCuenta')" :error-messages="form.errors.get('IdCuenta')"
          @keydown:enter="searchCuenta()" @click:clear="clearCuenta()">
        </AtencionField>
        <v-spacer></v-spacer>
        <v-btn elevation="0" x-small @click="close()" :disabled="form.busy" color="error" title="Cerrar" fab absolute
          right>
          <v-icon color="white">mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <hr class="my-0" />
      <v-card-text class="mt-2">
        <v-row dense>
          <v-col cols="12">
            <DatosGenerales :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" md="6">
            <Antecedentes :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" md="6" class="col-border-top">
            <ExamenFisico :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" class="col-border-top">
            <DescripcionEKG :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" class="col-border-top">
            <ExamenLaboratorio :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" md="6" class="col-border-top">
            <Riesgo :form="form" :readonly="readonly" />
          </v-col>
          <v-col cols="12" md="6" class="col-border-top">
            <Indicaciones :form="form" :readonly="readonly" />
          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn elevation="0" @click="submit" :disabled="form.busy" color="primary" text>
          Guardar
        </v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>

<script>
import Antecedentes from "../Antecedentes.vue";
import ExamenFisico from "../ExamenFisico.vue";
import DatosGenerales from "../DatosGenerales.vue";
import ExamenLaboratorio from "../ExamenLaboratorio.vue";
import DescripcionEKG from "./DescripcionEKG.vue";
import Riesgo from "../Riesgo.vue";
import Indicaciones from "../Indicaciones.vue";
import { mapActions, mapState } from "vuex";
import moment from "moment";
export default {
  components: {
    Antecedentes,
    ExamenFisico,
    DescripcionEKG,
    ExamenLaboratorio,
    DatosGenerales,
    Riesgo,
    Indicaciones,
  },
  data: () => ({
    tab: "tab-1",
    title: "FORMULARIO RIESGO CARDIOLOGICO",
    dialog: false,
    action: "create",
    apiUrl: "/cqx/rq/cardiologico",
    srv_id: null,
    meta: [],
    form: new Form({
      IdSeguimiento: null,
      IdCuenta: null,
      IdPaciente: null,
      IdEspecialidad: null,
      IdDiagnostico: null,
      IdProcedimiento: null,
      DescripcionEKG: null,
      IdTipoRiesgo: null,
      Apto: false,
      Indicaciones: null,
      Antecedentes: {
        Quirurgicos: null,
        Patologicos: null,
        Obstetricos: null,
        Alergicos: null,
        Familiares: null,
        Otros: null,
      },
      EF: {
        General: null,
        Cardiovascular: null,
        Neurologico: null,
        Locomotor: null,
        Respiratorio: null,
        Abdomen: null,
        Genitourinario: null,
        Otros: null,
      },
      Laboratorio: {
        Hemoglobina: null,
        Hematocrito: null,
        Plaquetas: null,
        GrupoSanguineo: null,
        FactorRH: null,
        TiempoProtrombina: null,
        TiempoTromboplastina: null,
        INR: null,
        Glucosa: null,
        Urea: null,
        Creatinina: null,
        Sodio: null,
        Potasio: null,
        Cloro: null,
        VIH: null,
        HepatitisB: null,
        Sifilis: null,
        Otros: null,
      },
    }),
  }),
  computed: {
    readonly() {
      return this.action === "read";
    },
    isCreate() {
      return this.action === "create";
    },
    icon() {
      return this.action === "create" ? "mdi-file-plus" : "mdi-pencil";
    },
  },
  mounted() {
    // this.getMeta();
  },
  methods: {
    clear() {
      this.form.reset();
      this.form.clear();
      this.form.errors.clear();
    },
    open(action = "create", data) {
      this.form.IdAlmacen = this.idFarmVentaDefault;
      this.action = action;
      this.dialog = true;
      if (data) {
        this.form.fillMatch(data);
        if (data.EsPreventa) {
          this.findPreventa(data.IdPreVenta);
        } else {
          this.findVenta(data.MovNumero);
        }
      }
    },
    close() {
      this.clear();
      this.dialog = false;
      this.tab = "tab-1";
    },
    async submit() {
      try {
        if (
          this.action === "delete" &&
          !confirm("¿Está seguro de eliminar este registro?")
        )
          return;
        if (this.action === "create") {
          let { data } = await this.form.post(this.apiUrl);
          this.$emit("event:success", data, this.action);
        } else if (this.action === "delete") {
          let { data } = await this.form.delete(
            `${this.apiUrl}/${this.form.IdSeguimiento}`
          );
          this.$emit("event:success", data, this.action);
        } else if (this.action === "edit") {
          let { data } = await this.form.put(
            `${this.apiUrl}/${this.form.IdSeguimiento}`
          );
          this.$emit("event:success", data, this.action);
        }
        this.$toast("success", "Operación realizada con éxito");
        this.closeForm();
      } catch (error) {
        this.$toast2("error", error);
      }
    },
    // async getMeta() {
    //   try {
    //     let params = { service: "metaRQCardio" };
    //     let { data } = await axios.get("/cqx/common", { params });
    //   } catch (error) {
    //     this.$toast2("error", error);
    //   }
    // },
    async handleCuenta(data) {
      console.log(data);
    },
    async searchCuenta() {
      if (this.isNull(this.form.IdCuenta) || this.$refs.atencionFieldRef.searched) return;
      this.clearCuenta();
      this.form.busy = true;
      await this.$refs.atencionFieldRef.search();
      this.form.busy = false;
    },
    async clearCuenta() { },
  },
};
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
  content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
  content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
  margin-top: 0px !important;
}

.fix-check-lbl {
  margin-top: 0px !important;
  padding-top: 0px !important;
}

.fix-check-lbl>>>label {
  margin-bottom: 20px !important;
  margin-top: 0px !important;
}
</style>
