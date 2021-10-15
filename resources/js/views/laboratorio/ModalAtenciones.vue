<template>
  <v-row justify="center">
    <v-dialog v-model="showModal" persistent width="100%">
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
            <template v-slot:item.FechaIngreso="{ item }">
              <span style="font-size: 0.7rem">
                <b>{{ `${item.FechaIngreso} ${item.HoraIngreso}` }}</b>
              </span>
            </template>
            <template v-slot:item.medico="{ item }">
              <div v-if="item.medico">
                {{
                  `${item.medico.empleado.ApellidoPaterno} ${item.medico.empleado.ApellidoMaterno} ${item.medico.empleado.Nombres}`
                }}
              </div>
            </template>
            <template v-slot:item.tipo_servicio="{ item }">
              <v-chip label x-small :color="item.tipo_servicio_color">
                <b>{{ item.tipo_servicio }}</b>
              </v-chip>
            </template>
            <template v-slot:item.estado_cuenta="{ item }">
              <v-chip
                label
                x-small
                :color="item.id_estado_cuenta == 1 ? 'success' : 'error'"
                v-text="item.estado_cuenta"
              >
              </v-chip>
            </template>
            <template v-slot:item.actions="{ item }">
              <v-btn
                color="primary"
                fab
                x-small
                :disabled="item.id_estado_cuenta != 1"
                @click="addAtencion(item)"
              >
                <v-icon>mdi-plus</v-icon>
              </v-btn>
            </template>
          </v-data-table>
        </v-card-text>
        <v-card-actions>
          <v-alert prominent text type="warning" class="py-0 my-0">
            Seleccionar la atencion es un requisito obligatorio en el
            formulario,Si la atención en cuestion no se encuentra aperturada, identificar el servicio origen
            <b>(EMERGENCIA, HOSPITLIZACIÓN, CONSULTA EXTERNA)</b> del paciente
            y comunicarse con el admisionista de dicha area para la regularización
            correspondiente, brindandole a este el DNI o N° Historia y la
            procedencia del paciente a regularizar.
          </v-alert>
        </v-card-actions>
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
  props: ["showModal", "searchParam", "return", "contador"],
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
        text: "N° Cuenta",
        align: "start",
        sortable: false,
        value: "IdCuentaAtencion",
        width: "5%",
      },
      { text: "Edad", sortable: false, value: "Edad", width: "3%" },
      {
        text: "*Fecha Ingreso",
        sortable: false,
        value: "FechaIngreso",
        width: "9%",
      },
      {
        text: "Fecha Egreso",
        sortable: false,
        value: "FechaEgreso",
        width: "7%",
      },
      {
        text: "Especialidad",
        sortable: false,
        value: "IdTipoServicio",
        width: "15%",
      },
      {
        text: "Servicio",
        sortable: false,
        value: "IdServicioIngreso",
        width: "15%",
      },
      {
        text: "Procedencia",
        sortable: false,
        value: "tipo_servicio",
        width: "15%",
      },
      { text: "Medico", sortable: false, value: "medico", width: "26%" },
      { text: "Estado", sortable: false, value: "estado_cuenta", width: "5%" },
      { text: "", value: "actions", sortable: false, width: "5%" },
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
            let lenght = data.atenciones.length;
            this.$emit("update:contador", lenght > 0 ? lenght : null);
            /*if (lenght === 1) {
              if (data.atenciones[0].id_estado_cuenta == 1) {
                this.$emit("update:return", data.atenciones[0]);
                this.close();
              }
            }*/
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

<style scoped>
td.text-start {
  padding: 0 16px !important;
}
</style>
