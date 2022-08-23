<template>
  <div>
    <v-text-field
      dense
      outlined
      shaped
      v-model="codigo"
      label="CODIGO CIE10"
      hide-details="auto"
      clearable
      append-icon="mdi-account-search-outline"
      clear-icon="mdi-close-circle"
      @click:append="buscarInterfaz"
      @click:clear="limpiarVista"
      v-on:keyup.enter="buscarInterfaz"
    ></v-text-field>
    <c-modal-diagnostico
      ref="diagnosticoRef"
      :apiResource="apiResource"
      :metaService="metaService"
      @selected="cargarDiagnostico($event)"
    ></c-modal-diagnostico>
  </div>
</template>

<script>
export default {
  components: {},
  props: {
    dialogWidth: { type: String, default: "80rem" },
    apiResource: { type: String, default: "/common" },
    metaService: { type: String, default: "getdiagnosticos" },
  },
  data: () => ({
    // Interfaz
    dialog: false,
    codigo: "",
    // diagnostico
    diagnostico: {},
    // Otros
    loading: false,
  }),
  mounted() {
    this.inicializar();
  },
  methods: {
    cargarDiagnostico(data) {
      this.diagnostico = data;
      this.sendOutputs();
    },
    inicializar() {
      this.limpiarVista();
    },
    sendOutputs() {
      this.$emit("selected", this.diagnostico);
      this.limpiarVista();
    },
    limpiarVista() {
      this.setdiagnostico();
    },
    setdiagnostico() {
      this.diagnostico = {};
    },

    buscarInterfaz() {
      if (this.codigo == null || this.codigo.length < 1) {
        this.setdiagnostico();
        this.$refs.diagnosticoRef.openModal();
      } else {
        this.buscar();
      }
    },
    buscar() {
      this.loading = true;
      axios
        .get(this.apiResource, {
          params: { service: this.metaService, valorBusqueda: this.codigo },
        })
        .then(({ data }) => {
          if (data.data.length > 0) {
            this.diagnostico = data.data[0];
            this.sendOutputs();
          } else {
            this.$store.dispatch("TOASTR_MESSAGE", {
              message: "EL DIAGNOSTICO NO EXISTE",
              icon: "error",
            });
          }
        })
        .catch((error) => {
          this.$store.dispatch("TOASTR_MESSAGE", {
            message: error.response.data || error,
            icon: "error",
          });
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
};
</script>

<style>
</style>
