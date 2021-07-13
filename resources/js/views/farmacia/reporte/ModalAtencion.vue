<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent max-width="70vw">
      <v-card>
        <v-card-title>
          Atenciones <v-spacer /><span
            class="red--text"
            style="font-size: 0.7rem"
            >*Dar preferencia a la atención con fecha de ingreso más
            reciente</span
          ></v-card-title
        >
        <v-card-text class="pb-0">
          <v-data-table
            :headers="headers"
            :items="items"
            :loading="loading"
            sort-desc
            loading-text="Consultando Atenciones..."
            class="elevation-1"
          >
            <template v-slot:item.IdTipoServicio="{ item }">
              {{ item.servicio.especialidad.departamento_hospital.Nombre }}
            </template>
            <template v-slot:item.IdServicioIngreso="{ item }">
              {{ item.servicio.Nombre }}
            </template>
            <template v-slot:item.medico="{ item }">
              <div v-if="item.medico">
                {{ `${item.medico.empleado.ApellidoPaterno} ${item.medico.empleado.ApellidoMaterno} ${item.medico.empleado.Nombres}` }}
              </div>
            </template>
            <template v-slot:item.actions="{ item }">
              <v-btn
                color="primary"
                fab
                x-small
                dark
                @click="addAtencion(item)"
              >
                <v-icon>mdi-plus</v-icon>
              </v-btn>
            </template>
          </v-data-table>
        </v-card-text>
        <v-card-actions>
          <v-spacer></v-spacer>
          <v-btn color="blue darken-1" text @click="close()"> Cerrar </v-btn>
        </v-card-actions>
      </v-card>
    </v-dialog>
  </v-row>
</template>

<script>
export default {
  props: ["showModal", "searchParam", "return"],
  data: () => ({
    loading: false,
    items: [],
    headers: [],
  }),
  watch: {
    showModal(val) {
      if (val == true) {
        this.search();
      }
    },
  },
  mounted() {
    this.headers = [
      {
        text: "Id",
        align: "start",
        sortable: false,
        value: "IdCuentaAtencion",
      },
      { text: "Edad", value: "Edad" },
      { text: "*Fecha Ingreso", value: "FechaIngreso" },
      { text: "Hora Ingreso", value: "HoraIngreso" },
      { text: "Fecha Egreso", value: "FechaEgreso" },
      { text: "Especialidad", value: "IdTipoServicio" },
      { text: "Servicio", value: "IdServicioIngreso" },
      { text: "Medico", value: "medico" },
      { text: "", value: "actions", sortable: false },
    ];
  },
  methods: {
    initialForm() {
      this.items = [];
    },
    search() {
      this.loading = true;
      axios
        .post(`/api/atenciones/buscar-por-id-paciente`, {
          parametro: this.searchParam,
        })
        .then(({ data }) => {
          if (data.message == "OK") {
            if (data.atenciones.length === 1) {
              this.$emit("update:return", data.atenciones[0]);
              this.close();
            }
            this.items = data.atenciones;
          } else {
            this.swalMessage(data.message);
          }
          this.loading = false;
        })
        .catch((error) => {
          if (error.response) {
            if (error.response.status === 401) {
            }
          } else if (error.request) {
            // console.log(error.request);
          } else {
            // console.log("Error", error.message);
          }
          // console.log(error.config);
        });
    },
    addAtencion(item) {
      this.$emit("update:return", item);
      this.close();
    },
    close() {
      this.$emit("update:showModal", false);
      this.initialForm();
    },
    swalMessage(message, title = "Advertencia!", icon = "warning") {
      Swal.fire({
        title: title,
        text: message,
        icon: icon,
        confirmButtonText: "Ok",
      });
    },
  },
};
</script>

<style>
</style>
