<template>
    <v-card elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                
                <v-icon left>{{ icon }}</v-icon>Hisear Atenciones
                <v-spacer></v-spacer>
                <v-btn color="primary" small rounded @click="getData()">
                    <v-icon left>mdi-magnify</v-icon>
                    Listar
                </v-btn>
            </v-col>
        </v-row>
        </v-card-title>

      <v-card-text>
        <v-row class="mt-1">
          <!-- IdMedico -->
          <v-col class="col-md-3 col-lg-3">
            <v-autocomplete
              outlined
              dense
              :items="meta.medicos"
              v-model="form.IdMedico"
              label="Médico"
              hide-details="auto"
              :error="form.errors.has('IdMedico')"
              :error-messages="form.errors.get('IdMedico')"
              :loading="loadingMeta"
            ></v-autocomplete>
          </v-col>
          <!-- IdServicio -->
          <v-col class="col-md-3 col-lg-3">
            <v-autocomplete
              outlined
              dense
              :items="meta.servicios"
              v-model="form.IdServicio"
              label="Servicio CE"
              hide-details="auto"
              :error="form.errors.has('IdServicio')"
              :error-messages="form.errors.get('IdServicio')"
              :loading="loadingMeta"
            ></v-autocomplete>
          </v-col>
          <!-- Turno -->
          <v-col class="col-md-2 col-lg-2">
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
          <v-col cols="12" class="col-md-2 col-lg-2">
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
          <v-col cols="12" class="col-md-2 col-lg-2">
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
          <!--v-col class="col-md-2 col-lg-2 py-0">
            <v-checkbox label="Agregar Procedimientos"
                      hide-details="auto"
                      v-model="form.procedimientos">
            </v-checkbox>
          </v-col>
          <v-col class="col-md-2 col-lg-2 py-0">
            <v-checkbox label="Agregar Órdenes Médicas"
                        hide-details="auto"
                        v-model="form.ordenes">
            </v-checkbox>
          </v-col>
          <v-col class="col-md-2 col-lg-2 py-0">
            <v-checkbox label="Agregar Triaje"
                    hide-details="auto"
                    v-model="form.triaje">
            </v-checkbox>
          </v-col-->

        </v-row>
        <v-row>
          <!--  -->
          <v-col cols="12">
            <table style="width: 100%;margin-bottom: 10px;" border="1" v-for="(item, index) in items" :key="index">
              <thead v-if="index == 0">
                <tr>
                    <td rowspan="2" class="text-center" style="width: 1000px;">
                      DIAGNÓSTICO MOTIVO DE CONSULTA Y/O ACTIVIDAD DE SALUD
                    </td>
                    <td colspan="3" class="text-center" style="width: 60px;"> TIPO DE DX </td>
                    <td colspan="3" class="text-center" style="width: 90px;">LAB</td>
                    <td rowspan="2" class="text-center" style="width: 60px;">CODIGO CIE/CPT</td>
                    <td rowspan="2" class="text-center" style="width: 50px;"></td>
                </tr>
                <tr>
                  <td class="text-center" style="width: 20px;">P</td>
                  <td class="text-center" style="width: 20px;">D</td>
                  <td class="text-center" style="width: 20px;">R</td>
                  <td class="text-center" style="width: 30px;">1°</td>
                  <td class="text-center" style="width: 30px;">2°</td>
                  <td class="text-center" style="width: 30px;">3°</td>
                </tr>

              </thead>
              <tbody>
                <tr>
                    <td class="text-left pl-1">NOMBRE Y APELLIDOS: <strong>{{ item.Paciente.ApellidoPaterno+' '+item.Paciente.ApellidoMaterno+' '+item.Paciente.PrimerNombre }}</strong></td>
                    <td colspan="8" class="text-left">(*)FECHA DE NACIMIENTO: {{ $moment(item.Paciente.FechaNacimiento, "YYYY-MM-DD").format('DD/MM/YYYY') }} 
                      <v-btn small icon @click="updateAtencion(item.IdAtencion)">
                        <v-icon small>
                          mdi-sync
                        </v-icon>
                      </v-btn>
                    </td>
                </tr>
                <tr v-for="(det, indexDet) in item.Detalles" :key="indexDet" class="hover-row">
                  <td class="text-left pl-1" style="width: 1000px;">
                    <!--input
                        :class="{
                            'input-cell': true,
                        }"
                        :value="det.Descripcion"
                        @input="onFieldChange($event,item.IdAtencion, det)"
                      -->
                      {{ det.Descripcion }}
                  </td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoP }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoD }}</td>
                  <td class="text-center" style="width: 20px;">{{ det.TipoR }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab1 }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab2 }}</td>
                  <td class="text-center" style="width: 30px;">{{ det.Lab3 }}</td>
                  <td class="text-center" style="width: 60px;">{{ det.Codigo }}</td>
                  <td style="width: 80px;">
                      <v-btn small icon @click="handleAccion('SUBIR', item.IdAtencion, det)">
                        <v-icon small>
                          mdi mdi-chevron-up-circle
                        </v-icon>
                      </v-btn>
                      <v-btn small icon @click="handleAccion('ELIMINAR', item.IdAtencion, det)">
                        <v-icon small>
                          mdi mdi-delete
                        </v-icon>
                      </v-btn>
                  </td>
                </tr>
              </tbody> 
            </table>
            <v-btn v-if="items.length>0" color="primary" small rounded @click="registrar()">
                Registrar
            </v-btn>
          </v-col>
        </v-row>
      </v-card-text>
    </v-card>
</template>

<script>
//import { mapState } from "vuex";
export default {
  data() {
    return {
      icon: "mdi-clipboard-account",
      filtros: [
        { text: "Fecha Atención", value: "FechaAtencion" },
        { text: "Fecha Cita", value: "FechaCita" },
        { text: "Mes de Atención", value: "MesAtencion" },
      ],

      turnos: [
        { text: "Mañana", value: "M" },
        { text: "Tarde", value: "T" },
      ],

      items: [],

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

      meta: {
        servicios: [],
        servicios: [],
      },
      loadingMeta: false,
      loadedMeta: false,
    };
  },

  /*computed: {
    ...mapState({
      printers: (state) => state.printer.printers,
      connections: (state) => state.printer.connections,
    }),
  },*/

  mounted() {
    this.getMeta();
    this.autoSelectMedico();
    this.autoSelectTurno();
  },

  methods: {

    async updateAtencion(idAtencion){
      await this.getDataAtencion(idAtencion);
    },

    onFieldChange(event,idAtencion, detalle){
      clearTimeout(this.timeoutId);
      this.timeoutId = setTimeout(() => {
        this.updateDescripcion(event.target.value, idAtencion, detalle)
      }, 500); 
    },

    updateDescripcion(newDescripcion,idAtencion, detalle){

      const orden = detalle.Orden
      const atencion = this.items.find(item => item.IdAtencion === idAtencion);
      if (!atencion) return;
      const index = atencion.Detalles.findIndex(detalle => detalle.Orden === orden);
      if(index !== -1){
        atencion.Detalles[index].Descripcion = newDescripcion
      }

    },

    handleAccion(accion, idAtencion, detalle){

      const orden = detalle.Orden

      if (accion == 'ELIMINAR') {
        const index = this.items.findIndex(item => item.IdAtencion == idAtencion)
        if (index !== -1) {
          const detalles = this.items[index].Detalles
          const indexDetalle = detalles.findIndex(detalle => detalle.Orden == orden)
          if (indexDetalle !== -1)detalles.splice(indexDetalle, 1)
        }
      }

      if (accion == 'SUBIR') {
        const atencion = this.items.find(item => item.IdAtencion === idAtencion);
        if (!atencion) return;
        const index = atencion.Detalles.findIndex(detalle => detalle.Orden === orden);
        if (index <= 0) return; // Si el detalle está en la primera posición o no se encuentra, salir
        [atencion.Detalles[index].Orden, atencion.Detalles[index - 1].Orden] = [atencion.Detalles[index - 1].Orden, atencion.Detalles[index].Orden];
        [atencion.Detalles[index], atencion.Detalles[index - 1]] = [atencion.Detalles[index - 1], atencion.Detalles[index]];
        this.$forceUpdate();
      }

    },

    async registrar(){
      try{this.items
        const payload  = {
         'data': this.items
        };
        const { data } = await this.form.post("/his/registrar",payload)
        this.items = []
        this.generaReporte();
      }catch (error) {
        this.$toast("error", error.message)
      } finally {
        this.loadingMeta = false
      }

    },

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

      //console.log(this.form.data())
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

    /*generateReport() {
      if(this.validateForm() == false) return;

      const params = [
        `IdMedico=${this.form.IdMedico}`,
        `IdServicio=${this.form.IdServicio}`,
        `Ordenes=${this.form.ordenes}`,
        `Procedimientos=${this.form.procedimientos}`,
        `Triaje=${this.form.triaje}`,
        `Turno=${this.form.Turno}`,
        `FechaFin=${this.form.FechaFin}`,
        `FechaInicio=${this.form.FechaInicio}`,
      ].join("&");

      window.open(`/externa/atenciones/reporte/his?${params}`, "_blank");
    },*/

    generaReporte(){
      const params = [
        `IdMedico=${this.form.IdMedico}`,
        `IdServicio=${this.form.IdServicio}`,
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

    async getMeta() {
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
    },

    async getData(){
      try{
        const params = {
          ...this.form.data()
        };
        const { data } = await this.form.get("/his/config",{ params });
        this.items = data.data
        if(data.data.length == 0) this.$toast('info', 'Sin Atenciones por Hisear')
      }catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },

    async getDataAtencion(idAtencion){
      try{
        const params = {
          'idAtencion' : idAtencion
        };
        const { data } = await this.form.get("/his/atencion",{ params })
        const index = this.items.findIndex(item => item.IdAtencion == idAtencion)
        if (index !== -1) {
          this.items.splice(index, 1, data.data)
        }
        this.$toast('info','Se revirtieron los cambios')
      }catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    }
  },
};
</script>

<style>
table, td.nb {
    border: none !important;
}
.hover-row:hover {
  background-color: #f0f0f0;
  /*cursor: pointer;*/
}
.input-cell {
  width: 100% !important;
  outline: 0 !important;
}

</style>
