<template>
  <v-dialog v-model="dialog" width="1250" scrollable persistent :fullscreen="$vuetify.breakpoint.mdAndDown">
    <v-card :loading="loading">
        <v-card-title>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn dark fab x-small color="error" @click="close()">
                <v-icon >mdi-close</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text class="pt-3">
            <v-row>
                <v-col cols="12" sm="12" md="4">
                    <v-row>
                        <v-col cols="12" sm="6" md="12">
                            <v-autocomplete :loading="loadingMeta" :items="meta.periodoOptions" label="Periodo Programación" clearable
                            hide-details="auto" v-model="form.IdPeriodoProgramacion" :disabled="habilitaSelectores" dense
                            outlined @change="cambiaPeriodo()">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="6" md="12">
                            <v-autocomplete :loading="loadingMeta" :items="meta.departamentoOptions" label="Departamento" clearable
                            hide-details="auto" v-model="form.IdDepartamento" :disabled="habilitaSelectores" dense outlined
                            @change="() => {
                                    form.IdUps = null;
                                    form.IdEspecialidad = null;
                                }">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="6" md="12">
                            <v-autocomplete :loading="loadingMeta" :items="_upsDepartamentoHospitalOptions" label="UPS" clearable
                            hide-details="auto" v-model="form.IdUps" :disabled="habilitaSelectores" dense outlined @change="() => {
                                    form.IdEspecialidad = null;
                                }">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="6" md="12">
                            <v-autocomplete :loading="loadingMeta" :items="_servicioOptions" label="Servicio" hide-details="auto" clearable
                            v-model="form.IdEspecialidad" :disabled="habilitaSelectores" dense outlined @change="getData()">
                            </v-autocomplete>
                        </v-col>
                        <v-col cols="12" sm="12" md="12">
                            <v-autocomplete :loading="loadingMeta" :items="_medicoOptions" label="Profesional de la Salud" hide-details="auto"
                            v-model="form.IdMedico" dense outlined :clearable="clearable" :disabled="!habilitaSelectores" @change="getData()">
                            </v-autocomplete>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" sm="12" md="8">
                    <v-row>
                        <v-col>
                            <v-sheet height="720">
                            <v-toolbar flat>
                                <v-btn color="primary" @click="setToday">
                                    Hoy
                                </v-btn>
                                <v-btn fab text small color="grey darken-2" @click="prev">
                                    <v-icon small> mdi-chevron-left </v-icon>
                                </v-btn>
                                <v-btn fab text small color="grey darken-2" @click="next">
                                    <v-icon small> mdi-chevron-right </v-icon>
                                </v-btn>
                                <v-toolbar-title v-if="$refs.calendar">
                                    {{ $refs.calendar.title }}
                                </v-toolbar-title>
                                <v-spacer></v-spacer>
                            </v-toolbar>
                            <v-sheet>
                                <v-row>
                                    <v-col cols="12" sm="4" md="4">
                                        <v-select v-model="type" :items="types"  dense  outlined hide-details  class="mr-2" label="Vista"></v-select>

                                    </v-col>
                                    <v-col cols="12" sm="4" md="4">
                                        <v-select v-model="mode" :items="modes" dense outlined hide-details label="Presentación" class="mr-2"></v-select>

                                    </v-col>
                                    <v-col cols="12" sm="4" md="4">
                                        <v-select v-model="weekday" :items="weekdays" dense outlined hide-details label="Distribución de la semana"></v-select>
                                    </v-col>
                                </v-row>
                                <v-spacer></v-spacer>
                            </v-sheet>
                                <v-row>
                                    <v-col cols="12" sm="12" md="12">
                                      <div class="calendar-container">
                                        <v-calendar class="mi-calendario" ref="calendar" :now="today" v-model="today" :events="events"
                                            :weekdays="weekday" color="primary" :type="type" :event-overlap-mode="mode"
                                            event-overlap-threshold="5" @click:date="OnClickDate" @click:event="OnEvent"
                                            @mousemove:event="OnMoveEvent">
                                        </v-calendar>
                                      </div>  
                                    </v-col>
                                </v-row>
                            </v-sheet>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-text>
      <v-card-actions>
      </v-card-actions>
    </v-card>

    <ProgramacionForm ref="ProgramacionForm" @submited="handleProgramacionForm" />
  </v-dialog>
</template>



<script>
import ProgramacionForm from "./ProgramacionForm.vue";


export default {
  components: {
    ProgramacionForm,
  },

  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "VISOR - PROGRAMACIÓN",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        IdProgramacion: null,
        Fecha: null,
        HoraInicio: null,
        HoraFin: null,

        TiempoPromedioAtencion: null,
        IdServicio: null,
        IdMedico: null,
        IdTurno: null,
        IdPeriodoProgramacion: null,
        IdEspecialidad: null,
        IdUps: null,
        IdDepartamento: null,
        IdTipoServicio: null,
        Citas: [],
        Color: null,
        IdActividad: null,
      }),
      meta: {
        servicioOptions: [],
        upsDepartamentoHospitalOptions: [],
        departamentoOptions: [],
        periodoOptions: [],
        medicoOptions: [],
        periodoReprogramar: 0
      },

      loadingMeta: false,
      loadedMeta: false,
      habilitaSelectores: false,
      action: null,
      type: 'week',
      types:[
        {text:'Mensual', value:'month'},
        {text:'Semanal', value:'week'},
        {text:'Diaria', value:'day'},
      ],
      mode: 'stack',
      modes: [
        {text:'Agrupado', value:'stack'},
        {text:'Columnas', value:'column'},

      ],
      weekday: [1, 2, 3, 4, 5, 6, 0],
      weekdays: [
        { text: 'Lun - Dom', value: [1, 2, 3, 4, 5, 6, 0] },
        { text: 'Dom - Sab', value: [0, 1, 2, 3, 4, 5, 6] },
        { text: 'Lun - Vie', value: [1, 2, 3, 4, 5] },
        { text: 'Lun, Mie, Vie', value: [1, 3, 5] },
      ],
      months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
      items: [],
      events: [],
      today: null,
      menu: {
        show: false,
        x: null,
        y: null,
      },
      coloresGenerados: [],
      color: '#FFFFFF'
    };
  },
  mounted() {
    // console.log(this.$moment().format('DD/MM/YYYY'));
  },
  computed: {
    _upsDepartamentoHospitalOptions() {
      return this.meta.upsDepartamentoHospitalOptions.filter(x => x.IdDepartamentosHospital == this.form.IdDepartamento);
    },
    _servicioOptions() {
      return this.meta.servicioOptions.filter(x => x.IdUps == this.form.IdUps && x.IdDepartamento == this.form.IdDepartamento);
    },
    _medicoOptions() {
      return this.meta.medicoOptions.filter(medico => {
        return medico.MedicoEspecialidad.some(especialidad => {
          return especialidad.IdEspecialidad == this.form.IdEspecialidad;
        });
      });
    },

    clearable() {
                return ['create', 'edit', 'reprogramar'].includes(this.action)
            },
  },

  methods: {

    handleProgramacionForm({ action, item }) {
      if (item != 'Consultorio Ocupado') {
        if (item != 'Medico Ocupado') {
          if (action == 'create') {

            this.items.push(item);
          }
          if (action == 'create') {
            this.getData();
          }

          if (action == 'edit') {
            const index = this.items.findIndex(x => x.IdProgramacion == item.IdProgramacion);
            this.items.splice(index, 1, item);
          }
          if (action == 'delete') {
            const index = this.items.findIndex(x => x.IdProgramacion == item.IdProgramacion);
            this.items.splice(index, 1);
          }
          if (action == 'reprogramar') {
            const index = this.items.findIndex(x => x.IdProgramacion == item.IdProgramacion);
            this.items.splice(index, 1, item);
          }
          this.cargaEventos();
        } else {
          this.$store.dispatch("SWAL_MESSAGE", {
            title: "PROGRAMACIÓN",
            message: "El médico esta programado en otro consultorio",
            icon: "warning",
          });
        }
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          title: "PROGRAMACIÓN",
          message: "El consultorio está ocupado",
          icon: "warning",
        });
      }


    },

    async open({ action = "create", item = null }) {

      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      this.habilitaSelectores = false;
      this.events = [];
      if (!this.loadedMeta) this.getMeta();
      if (action != "create") {
        try {
          this.habilitaSelectores = true;
          this.loading = true;
          const itemTemp = JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);
        } catch (error) {
          this.toast("error", "No se pudo recuperar la información de turnos.");
        } finally {
          this.loading = false;
          if (!this.loadingMeta)
            {this.cambiaPeriodo();        }
        }
      }
      this.getData();
    },
    cambiaPeriodo(){
      let periodo= this.meta.periodoOptions.filter(x => x.value == this.form.IdPeriodoProgramacion)
      this.today= periodo[0] ? periodo[0].text+'-1' : null;
    },
    OnEvent(e) {
      if (this.action != 'create') {
        if (e.event.Citas.length == 0 || this.action == 'show' || this.action == 'reprogramar') {
          const eventTmp = JSON.parse(JSON.stringify(e.event));
          this.form.fill(eventTmp);
          if (this.action != 'create') {
            this.$refs.ProgramacionForm.open({
              action: this.action,
              item: { ...this.form },
            });
          }
        } else {

          this.$store.dispatch("SWAL_MESSAGE", {
            title: "PROGRAMACIÓN",
            message: "Ya hay citas otorgadas a esta programación",
            icon: "warning",
          });
        }
      }

    },
    OnMoveEvent(e) {
      if (e.event.Citas.length > 0) {
        this.$toast("success", "Ya hay citas otorgadas!");
      }
    },
    //Método para registrar nuevas programaciones
    OnClickDate(e) {
      
      let fechaActual = this.$moment().format('YYYY-MM-DD');
      fechaActual = this.$moment(fechaActual, 'YYYY-MM-DD');
      let fechaEvento = this.$moment(e.date, 'YYYY-MM-DD');

      if (fechaEvento.isSameOrAfter(fechaActual)) {
        if (this.form.IdPeriodoProgramacion == null) {
          this.$store.dispatch("SWAL_MESSAGE", {
            title: "PROGRAMACIÓN",
            message: "Elija un periodo primero",
            icon: "warning",
          });
        } else {
          if (this.form.IdDepartamento == null) {
            this.$store.dispatch("SWAL_MESSAGE", {
              title: "PROGRAMACIÓN",
              message: "Elija un Departamento",
              icon: "warning",
            });
          } else {
            if (this.form.IdUps == null) {
              this.$store.dispatch("SWAL_MESSAGE", {
                title: "PROGRAMACIÓN",
                message: "Seleccione una UPS",
                icon: "warning",
              });
            } else {
              if (this.form.IdEspecialidad == null) {
                this.$store.dispatch("SWAL_MESSAGE", {
                  title: "PROGRAMACIÓN",
                  message: "Seleccione un Servicio",
                  icon: "warning",
                });

              } else {
                if (this.action == 'create') {
                  this.form.Fecha = e.date;
                  this.$refs.ProgramacionForm.open({
                    action: "create",
                    item: { ...this.form },
                  });
                }
              }
            }
          }
        }
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          title: "PROGRAMACIÓN",
          message: "Ya no es posible realizar programaciones con la fecha seleccionada",
          icon: "warning",
        });
      }




    },
    prev() {
      this.$refs.calendar.prev();
    },
    next() {
      this.$refs.calendar.next();
    },
    setToday() {
      this.today = new Date().toISOString().substr(0, 10);
    },
    close() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;
      this.events = [];
      this.$emit("submited", {
        action: this.action,
        item: [],
        index: this.index,
      });
    },

    closeForm() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.index = null;
      this.dialog = false;
    },

    async getMeta() {
      try {
        this.loadingMeta = true;
        const params = { service: "getMetaSelectVisorForm" };
        const { data } = await this.form.get("/programacion/common", {
          params,
        });
        this.meta = data;
        this.loadedMeta = true;

      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
        this.cambiaPeriodo();
      }

    },
    async getData() {
      try {
        this.loading = true;
        const params = { ...this.form };
        if (this.form.IdPeriodoProgramacion) {
          const { data } = await this.form.get("/programacion/programacionMedica", {
            params,
          });
          this.items = data.data;
          this.cargaEventos();
        }

      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loading = false;
      }
    },

    cargaEventos() {
      this.events = [];
      const data = this.items.filter(x => x.IdPeriodoProgramacion == this.form.IdPeriodoProgramacion && x.IdUps == this.form.IdUps && x.IdEspecialidad == this.form.IdEspecialidad);
      //console.log(data[0]);
      for (let i = 0; i < data.length; i++) {
        if (
          data[i].Fecha != null &&
          data[i].HoraInicio != null &&
          data[i].HoraFin != null
        ) {
          let fechaInicio = this.$moment(data[i].Fecha + ' ' + data[i].HoraInicio)
          let fechaFin = this.$moment(data[i].Fecha + ' ' + data[i].HoraFin)
          if (data[i].HoraInicio > data[i].HoraFin) {
            fechaFin.add(1, 'days');
          }
          //this.generarColor();

          this.events.push({
            name: data[i].NombreMedico,
            start: fechaInicio.format('YYYY-MM-DD HH:mm'),
            end: fechaFin.format('YYYY-MM-DD HH:mm'),
            color: data[i].Color,
            timed: true,
            category: data[i].NombreServicio,
            overlapsNoon: true,
            IdProgramacion: data[i].IdProgramacion,
            Fecha: data[i].Fecha,
            HoraInicio: data[i].HoraInicio,
            HoraFin: data[i].HoraFin,
            TiempoPromedioAtencion: data[i].TiempoPromedioAtencion,
            IdServicio: data[i].IdServicio,

            IdMedico: data[i].IdMedico,
            IdTurno: data[i].IdTurno,
            IdPeriodoProgramacion: data[i].IdPeriodoProgramacion,
            IdTurno: data[i].IdTurno,
            IdUps: data[i].IdUps,
            IdDepartamento: data[i].IdDepartamento,
            IdEspecialidad: this.form.IdEspecialidad,
            IdTipoServicio: this.form.IdTipoServicio,
            Citas: data[i].Citas,
            IdActividad: data[i].IdActividad,
          });
        }
      }
    },
    generarColor() {
      let nuevoColor = this.obtenerColorAleatorio();
      while (this.coloresGenerados.includes(nuevoColor)) {
        nuevoColor = this.obtenerColorAleatorio();
      }
      this.coloresGenerados.push(nuevoColor);
      this.color = nuevoColor;
    },
    obtenerColorAleatorio() {
      const color = '#' + Math.floor(Math.random() * 16777215).toString(16);
      return color;
    },
  },
};
</script>

<style scoped>
.mi-calendario>>>.v-calendar-daily__day-interval {
  height: 48px !important;
}

.mi-calendario>>>.v-calendar-daily__intervals-body {
  width: 60px !important;
}

.mi-calendario>>>.v-calendar-daily__intervals-body .v-calendar-daily__interval {
  height: 48px !important;
}

.mi-calendario>>>.v-calendar-daily__intervals-body .v-calendar-daily__interval-text {
  color: darkslategray;
}

.custom-event {
  border: 1px solid #ccc;
  padding: 5px;
  margin: 2px;
  background-color: #f0f0f0;
}
.calendar-container {
  min-width: 500px;       /* Ancho mínimo requerido */
  overflow: auto;         /* Habilita scroll en ambos ejes */
  max-height: 80vh;       /* Altura máxima para scroll vertical */
}

.mi-calendario {
  min-width: 600px;       /* Ancho mínimo del calendario (mayor que el contenedor) */
  min-height: 600px;      /* Altura mínima del calendario */
}
</style>
