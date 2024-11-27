<template>
    <v-card :loading="loading" elevation="1">
        <v-card-subtitle>
        <fieldset>
            <legend>
                <v-row>
                    <v-col>
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            HISEAR ATENCIONES
                        </v-chip>
                        <!-- <v-btn small text class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>
                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn> -->
                    </v-col>
                </v-row>
            </legend>
            <v-row v-if="isVisible">
                <!-- IdMedico -->
                <v-col cols="12" sm="5" md="4">
                    <v-autocomplete
                    outlined
                    dense clearable
                    :items="meta.medicos"
                    v-model="form.IdMedico"
                    label="Profesional de la Salud"
                    hide-details="auto"
                    :error="form.errors.has('IdMedico')"
                    :error-messages="form.errors.get('IdMedico')"
                    :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12" sm="4" md="4">
                    <v-autocomplete
                    outlined
                    dense clearable
                    :items="meta.servicios"
                    v-model="form.IdServicio"
                    label="Consultorio CE"
                    hide-details="auto"
                    :error="form.errors.has('IdServicio')"
                    :error-messages="form.errors.get('IdServicio')"
                    :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <!-- Turno -->
                <v-col cols="12" sm="3" md="4">
                    <v-select
                    outlined
                    dense clearable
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
                <v-col cols="12" sm="5" md="4">
                    <v-text-field
                    outlined
                    dense clearable
                    type="datetime-local"
                    v-model="form.FechaInicio"
                    label="Fecha Inicio"
                    hide-details="auto"
                    :error="form.errors.has('FechaInicio')"
                    :error-messages="form.errors.get('FechaInicio')"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="5" md="4">
                    <v-text-field
                    outlined
                    dense clearable
                    type="datetime-local"
                    v-model="form.FechaFin"
                    label="Fecha Fin"
                    hide-details="auto"
                    :error="form.errors.has('FechaFin')"
                    :error-messages="form.errors.get('FechaFin')"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                        <v-btn color="primary" small fab @click="getData()">
                                <v-icon>mdi-magnify</v-icon>
                            </v-btn>
                    </v-col>
            </v-row>
        </fieldset>
    </v-card-subtitle>
    <v-card-text>
        <v-row>
          <!--  -->
          <v-col cols="12">
            <table style="width: 100%;" border="1" v-for="(item, index) in items" :key="index">
              <thead v-if="index == 0">
                <tr class="head">
                    <td rowspan="2" class="text-center" style="width: 1000px;">
                      DIAGNÓSTICO MOTIVO DE CONSULTA Y/O ACTIVIDAD DE SALUD
                    </td>
                    <td colspan="3" class="text-center" style="width: 68px;"> TIPO DE DX </td>
                    <td colspan="3" class="text-center" style="width: 90px;">LAB</td>
                    <td rowspan="2" class="text-center" style="width: 60px;">CÓDIGO CIE/CPT</td>
                    <td colspan="2" rowspan="2" class="text-center" style="width: 60px;"></td>
                </tr>
                <tr class="head">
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
                    <td class="text-left pl-1 p-color">APELLIDOS Y NOMBRE :
                      <strong>{{ item.Paciente.ApellidoPaterno+' '+item.Paciente.ApellidoMaterno+' '+item.Paciente.PrimerNombre }}</strong> |
                      <v-chip x-small color="teal" text-color="white">
                        {{ item.IdAtencion }}
                      </v-chip>
                      {{ $moment(item.FechaIngreso).format('DD/MM/YYYY') }}
                    </td>
                    <td colspan="9" class="text-left"> (*)FECHA DE NACIMIENTO: {{ $moment(item.Paciente.FechaNacimiento/*, "YYYY-MM-DD"*/).format('DD/MM/YYYY') }}
                      <v-btn small icon @click="updateAtencion(item.IdAtencion)" title="Actualizar">
                        <v-icon color="primary" small>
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
                  <td class="text-center" style="width: 30px;">
                      <v-btn v-if="indexDet != 0" small icon @click="handleAccion('SUBIR', item.IdAtencion, det)" title="Subir">
                        <v-icon small>
                          mdi mdi-chevron-up-circle
                        </v-icon>
                      </v-btn>
                  </td>
                  <td class="text-center" style="width: 30px;">
                    <v-btn small icon @click="handleAccion('ELIMINAR', item.IdAtencion, det)" title="Eliminar">
                        <v-icon color="error" small>
                          mdi mdi-delete
                        </v-icon>
                      </v-btn>
                  </td>
                </tr>
              </tbody>
            </table>
          </v-col>
          <v-col class="text-right">
            <v-btn v-if="items.length>0" color="primary" @click="confirmar()">
                Registrar
            </v-btn>
          </v-col>
        </v-row>
      </v-card-text>
      <v-overlay :value="isSending" relative>
        <div>
            <v-progress-circular indeterminate size="40" color="primary"></v-progress-circular>
            <p>Registrando datos...</p>
        </div>
      </v-overlay>
    </v-card>

</template>

<script>
//import { mapState } from "vuex";
export default {
  data() {
    return {
      icon: "mdi-clipboard-account",
      isVisible: true,  //Controla la visibilidad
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
        medicos: [],
      },
      loadingMeta: false,
      loadedMeta: false,

      loading: false,

      isSending: false

    };
  },


  async mounted() {
    await this.getMeta();
    this.autoSelectMedico();
    this.autoSelectTurno();
  },

  methods: {

    async updateAtencion(idAtencion){
      await this.getDataAtencion(idAtencion);
    },
    toggleVisibility() {
      this.isVisible = !this.isVisible; // Cambia la visibilidad
    },

    /*onFieldChange(event,idAtencion, detalle){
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

    },*/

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

    confirmar(){

      const message = `¿Desea continuar?`
      this.$store.dispatch("SHOW_CONFIRM", {
          title: "",
          message: message,
          callback: async () => {
              await this.registrar();
          },
      });

    },

    async registrar(){
      try{

        this.isSending = true
        const payload  = {
         'data': this.items
        };
        const { data } = await this.form.post("/his/registrar",payload)
        if (data.message) {
          this.items = []
          this.isSending = false
          this.generaReporte();
        } else this.$toast("info", 'Las atenciones no le pertenecen')

      }catch (error) {
        this.$toast("error", error.message)
      } finally {
        this.isSending = false
      }

    },

    autoSelectMedico() {
      const IdMedico = this.$user().medico?.IdMedico
      if(IdMedico) {
        this.meta.medicos = this.meta.medicos.filter(medico => medico.value == IdMedico)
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
        this.loading = true;
        const params = {
          ...this.form.data()
        };
        const { data } = await this.form.get("/his/config",{ params });
        this.items = data.data
        if(data.data.length == 0) this.$toast('info', 'Sin Atenciones por Hisear')
      }catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.loading = false;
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
        //this.loadingMeta = false;
      }
    }
  },
};
</script>

<style scoped>
table, td.nb {
    /*border: none !important;*/
    border-color: #c5c5c3;
}
.hover-row:hover {
  background-color: #f1f1f1;
}
.input-cell {
  width: 100% !important;
  outline: 0 !important;
}

.head{
  background-color: #124a71;
  color: white;
}
.p-color{
  background-color: #e5e5e5;
}

</style>
