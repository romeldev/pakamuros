<template>
  <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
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
          <v-col class="d-flex" cols="12" md="12">
            <v-autocomplete :loading="loadingMeta" :items="_medicos" label="Profesional de la Salud" hide-details="auto"
              v-model="form.IdMedico" dense outlined :clearable="clearable" :readonly="readonly" :error="form.errors.has('IdMedico')"
              :error-messages="form.errors.get('IdMedico')">
            </v-autocomplete>
          </v-col>
          <v-col class="d-flex" cols="6" md="6">
            <v-autocomplete :loading="loading" :items="_turnoOptions" label="Turnos" hide-details="auto"
              v-model="form.IdTurno" dense outlined :clearable="clearable" :readonly="readonly" :error="form.errors.has('IdTurno')"
              :error-messages="form.errors.get('IdTurno')" @change="AsignaHoras()">
            </v-autocomplete>
          </v-col>
          <v-col class="d-flex" cols="6" md="6">
            <v-autocomplete :loading="loadingMeta" :items="_consultorioOptions" label="Consultorio" hide-details="auto"
              v-model="form.IdServicio" dense outlined :clearable="clearable" :readonly="readonly" :error="form.errors.has('IdServicio')"
              :error-messages="form.errors.get('IdServicio')" @change="AsignaTiempoPromedio">
            </v-autocomplete>
          </v-col>
          <!-- <v-col cols="12" sm="6" md="6">
            <v-row class="mx-auto"> -->
              <v-col cols="12" sm="6" md="6" class="d-flex justify-center">
                <v-date-picker v-model="dates" :readonly="isReadonly" multiple v-show="isMultiple" class="mx-auto">
                </v-date-picker>
                <v-date-picker v-model="date" :readonly="isReadonly" v-show="!isMultiple" class="mx-auto">
                </v-date-picker>
              </v-col>
            <!-- </v-row>
          </v-col> -->
          <v-col cols="12" sm="6" md="6">
            <v-row>
                <v-col cols="6" sm="12" md="6">
                  <v-text-field dense outlined type="text" :label="'Hora Inicio'" v-model="form.HoraInicio" :readonly="readonly"
                    hide-details="auto" :error-messages="form.errors.get('HoraInicio')" :error="form.errors.has('HoraInicio')"></v-text-field>
                </v-col>
                <v-col class="d-flex" cols="6" sm="12" md="6">
                  <v-text-field dense outlined type="text" :label="'Hora Fin'" v-model="form.HoraFin" hide-details="auto" :readonly="readonly"
                  :error-messages="form.errors.get('HoraFin')" :error="form.errors.has('HoraFin')" ></v-text-field>
                </v-col>
                <!-- campo actividades -->
                <v-col cols="12" sm="6" md="12">
                  <v-autocomplete dense outlined
                    :items="meta.actividadesOptions"
                    label="Actividades"
                    v-model="form.IdActividad"
                    hide-details="auto"
                    :loading="loadingMeta"
                    :error="form.errors.has('IdActividad')"
                    :error-messages="form.errors.get('IdActividad')"
                    :readonly="readonly"
                    :clearable="clearable"
                    >
                  </v-autocomplete>
                </v-col>
            </v-row>

          </v-col>
        </v-row>
      </v-card-text>
      <v-card-actions>
        <v-spacer></v-spacer>
        <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving"
          :disabled="loadingForm">Guardar</v-btn>
        <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving"
          :disabled="loadingForm">Actualizar</v-btn>
        <v-btn color="warning" @click="onReprogramar()" v-if="action == 'reprogramar'" :loading="saving"
          :disabled="loadingForm">Reprogramar</v-btn>
        <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
          :disabled="loadingForm">Eliminar</v-btn>
      </v-card-actions>
    </v-card>
  </v-dialog>
</template>
<script>
import { readonly } from 'vue';

export default {
  data() {
    return {
      icon: "mdi-clipboard-check",
      title: "GESTIÓN - PROGRAMACIÓN",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        IdProgramacion: null,
        IdMedico: null,
        IdDepartamento: null,
        Fecha: null,
        HoraInicio: null,
        HoraFin: null,
        IdTipoProgramacion: 1,
        IdPeriodoProgramacion: null,
        Descripcion: null,
        IdTurno: null,
        IdEspecialidad: null,
        FechaReg: null,
        TiempoPromedioAtencion: null,
        IdServicio: null,
        HoraFinProgramacion: null,
        Color: null,
        IdEstadoRegistroProgramacion: null,
        IdUps: null,
        IdTipoServicio: null,

        Fechas: [],
        IdActividad: null, // id para actividades
      }),
      meta: {
        medicoOptions: [],
        consultorioOptions: [],
        turnoOptions: [],
        actividadesOptions: [],
      },
      loadingMeta: false,
      loadedMeta: false,
      isReadonlyTime: false,
      isReadonly: false,
      isReprog: false,
      isMultiple: true,
      action: null,
      apiTurnos: "/programacion/turnos",
      apiServicios: "/programacion/servicios",
      apiMedicos: "/programacion/medico",
      apiCommon: "/programacion/common",
      turnos: [],
      servicios: [],
      medicos: [],
      dates: [],
      date: null,
      menu: true,
      tiempo: null,
      fecha: null,
    };
  },
  computed: {

    _medicos() {
      if (this.action == 'create') {
        this.medicos = this.medicos.filter(x => x.Estado == 1);
      }
      return this.medicos.filter(
        (medico) => {
          return medico.MedicoEspecialidad.some((especialidad) => {
            return especialidad.IdEspecialidad === this.form.IdEspecialidad;
          }
          )
        }
      ).map((medico) => {
        // Modifica el formato del médico para incluir DatoMedico
        return {
          value: medico.IdMedico,
          text: medico.DatoMedico // Asegúrate de que la propiedad DatoMedico sea correcta
        };
      });
    },
    _turnoOptions() {
      return this.meta.turnoOptions;
    },
    _consultorioOptions() {
      return this.meta.consultorioOptions.filter(x => x.IdEspecialidad == this.form.IdEspecialidad);
    },
    readonly() {
                return ['delete', 'show'].includes(this.action)
            },
            clearable() {
                return ['create', 'edit', 'reprogramar'].includes(this.action)
            },
  },

  methods: {
    async open({ action = "create", item = null }) {
      this.dates = [];
      this.isReadonly = false;
      this.isReprog = false;
      this.isMultiple = true;
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      if (!this.loadedMeta) this.getMeta();
      const itemTemp = JSON.parse(JSON.stringify(item));
      this.form.fill(itemTemp);
      this.tiempo = this.form.TiempoPromedioAtencion;

      this.dates[0] = this.form.Fecha;
      this.getDataTurnos();
      this.getDataServicios();
      this.getDataMedicos();
      if (action != "create") {
        if (action == 'reprogramar') {
          //this.isReadonly = false;
          this.date = this.form.Fecha;
          this.isMultiple = false;
          this.isReprog = true;
        } else {
          this.isMultiple = true;
          this.isReadonly = true;
          this.isReprog = false;
        }
      }
    },
    close() {
      this.form.clear();
      this.form.reset();
      this.action = null;
      this.item = null;
      this.dialog = false;
    },

    async onSubmit() {

      let fechaActual = this.$moment().format('YYYY-MM-DD');
      this.form.FechaReg = fechaActual;
      this.form.Color = -2147483643;
      fechaActual = this.$moment(fechaActual, 'YYYY-MM-DD');
      let fechaEvento = this.$moment(this.dates[0], 'YYYY-MM-DD');

      if(!this.validateHours()) return
      const esmultipo = this.ValidaMultipoHora();

      if (this.form.TiempoPromedioAtencion == null || esmultipo) {
        if (fechaEvento.isSameOrAfter(fechaActual)) {
          this.form.Fechas = this.dates;
          this.form.HoraFinProgramacion = this.form.HoraFin;
          this.form.IdTipoProgramacion = 1;
          switch (this.form.IdUps) {
            case 3: this.form.IdTipoServicio = 1; break;
            case 21: this.form.IdTipoServicio = 2; break;
            case 22: this.form.IdTipoServicio = 3; break;
          }

          try {

            this.saving = true;
            this.form.clear();
            const method =
              this.action == "edit"
                ? "PUT"
                : this.action == "delete"
                  ? "DELETE"
                  : "POST";
            const url =
              method == "POST"
                ? `/programacion/programacionMedica`
                : `/programacion/programacionMedica/${this.form.IdProgramacion}`;
            const { data } = await this.form.submit(method, url);

            // return

            if (this.action == "create") {
              this.$toast("success", "Programación Registrado!");
              this.$emit("submited", {
                action: this.action,
                item: data.data,
                index: this.index,
              });
            } else if (this.action == "edit") {
              this.$toast("success", "Programación Actualizado!");
              this.$emit("submited", {
                action: this.action,
                item: data.data,
                index: this.index,
              });
            } else if (this.action == "delete") {
              this.$toast("info", "Programación Eliminado!");
              this.$emit("submited", {
                action: this.action,
                item: this.form.data(),
                index: this.index,
              });
            } else if (this.action == "reprogramar") {
              this.$toast("info", "Reprogramación Realizada!");
              this.$emit("submited", {
                action: this.action,
                item: this.form.data(),
                index: this.index,
              });
            }
            this.closeForm();
          } catch (error) {
            if (error.response) {
              switch (error.response.status) {
                case 422:
                  const firstErrorKey = Object.keys(error.response.data.errors)[0];
                  const errorMessage = error.response.data.errors[firstErrorKey][0];
                  this.$toast("error", errorMessage); break;
                default: this.$toast("error", error.message); break;
              }
            }
          } finally {
            this.saving = false;
          }

        } else {
          this.$store.dispatch("SWAL_MESSAGE", {
            title: "PROGRAMACIÓN",
            message: "Ya no es posible realizar acciones con la fecha elegida",
            icon: "warning",
          });
        }
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          title: "PROGRAMACIÓN",
          //message: "Los tiempos asignados no son multiplos o divisores de 60",
          message: "Los tiempos asignados no son multiplos de "+this.form.TiempoPromedioAtencion,
          icon: "warning",
        });

      }



    },

    async onReprogramar() {
      let fechaActual = this.$moment().format('YYYY-MM-DD');
      this.form.FechaReg = fechaActual;
      fechaActual = this.$moment(fechaActual, 'YYYY-MM-DD');
      let fechaProg = this.$moment(this.form.Fecha, 'YYYY-MM-DD');
      let fechaEvento = this.$moment(this.date, 'YYYY-MM-DD');
      const esmultipo = this.ValidaMultipoHora();

      if (this.tiempo == this.form.TiempoPromedioAtencion) { // Valida que los tiempos promedio de atención sean iguales
        if (fechaProg.isSameOrAfter(fechaActual)) {        //validaa no es posible reprogramar fechas pasadas
          if (this.form.TiempoPromedioAtencion == null || esmultipo) { //valida que el tiempo promedio de atención se multiplo de 60
            if (fechaEvento.isSameOrAfter(fechaActual)) {
              this.form.Fechas = [this.date];
              this.form.HoraFinProgramacion = this.form.HoraFin;
              this.form.IdTipoProgramacion = 1;
              this.form.Color = -2147483643;
              switch (this.form.IdUps) {
                case 3: this.form.IdTipoServicio = 1; break;
                case 21: this.form.IdTipoServicio = 2; break;
                case 22: this.form.IdTipoServicio = 3; break;
              }
              try {
                this.saving = true;
                this.form.clear();
                const method = "PUT"
                const url = `/programacion/programacionMedica/${this.form.IdProgramacion}/reprogramar`;
                const { data } = await this.form.submit(method, url);
                // return
                if (this.action == "reprogramar") {
                  this.$toast("success", "Programación Actualizado!");
                  this.$emit("submited", {
                    action: this.action,
                    item: data.data,
                    index: this.index,
                  });
                }
                this.closeForm();
              } catch (error) {
                if (error.response) {
                  switch (error.response.status) {
                    case 422:
                      const firstErrorKey = Object.keys(error.response.data.errors)[0];
                      const errorMessage = error.response.data.errors[firstErrorKey][0];
                      this.$toast("error", errorMessage); break;
                    default: this.$toast("error", error.message); break;
                  }
                }
              } finally {
                this.saving = false;
              }

            } else {
              this.$store.dispatch("SWAL_MESSAGE", {
                title: "REPROGRAMACIÓN",
                message: "Ya no es posible realizar acciones con la fecha elegida",
                icon: "warning",
              });
            }
          } else {
            this.$store.dispatch("SWAL_MESSAGE", {
              title: "REPROGRAMACIÓN",
              //message: "Los tiempos asignados no son multiplos o divisores de 60",
              message: "Los tiempos asignados no son multiplos de "+this.form.TiempoPromedioAtencion,
              icon: "warning",
            });

          }

        } else {
          this.$store.dispatch("SWAL_MESSAGE", {
            title: "REPROGRAMACIÓN",
            message: "Ya no es posible realizar una reprogramación con fecha pasada",
            icon: "warning",
          });

        }
      } else {
        this.$store.dispatch("SWAL_MESSAGE", {
          title: "REPROGRAMACIÓN",
          message: "Los consultorios tienen diferentes tiempos de atención",
          icon: "warning",
        });
      }







    },

    AsignaHoras() {
      // Busca el turno seleccionado
      const turnoSeleccionado = this.turnos.find(
        (turno) => turno.IdTurno === this.form.IdTurno
      );
      // Asigna las propiedades HoraInicio y HoraFin
      if (turnoSeleccionado) {
        this.form.HoraInicio = turnoSeleccionado.HoraInicio;
        this.form.HoraFin = turnoSeleccionado.HoraFin;
      } else {
        // Si no se encuentra el turno, reinicia las propiedades
        this.form.HoraInicio = null;
        this.form.HoraFin = null;
      }
    },
    AsignaTiempoPromedio() {
      // const consultorioSeleccionado = this.servicios.find((consultorio) => consultorio.IdServicio == this.form.IdServicio);
      const consultorioSeleccionado = this.meta.consultorioOptions.find((consultorio) => consultorio.value == this.form.IdServicio);
      if (consultorioSeleccionado) {
        this.form.TiempoPromedioAtencion = consultorioSeleccionado.TiempoPromedioAtencion;
        this.form.IdTipoServicio=consultorioSeleccionado.IdTipoServicio;
      } else {
        this.form.TiempoPromedioAtencion = null;
        this.form.IdTipoServicio=consultorioSeleccionado.IdTipoServicio;
      }
    },

    ValidaMultipoHora() {
      // Parsear las cadenas de hora a objetos de fecha
      const fechaInicio = new Date(`01/01/2000 ${this.form.HoraInicio}`);
      const fechaFin = new Date(`01/01/2000 ${this.form.HoraFin}`);
      var multiplo = false;
      // Obtener la diferencia en minutos
      const minutosDiferencia = Math.abs((fechaFin - fechaInicio) / (60 * 1000));
      /*if (this.form.TiempoPromedioAtencion <= 60) {
        if (60 % this.form.TiempoPromedioAtencion == 0) {
          multiplo = minutosDiferencia % this.form.TiempoPromedioAtencion === 0;
        }
      } else {
        if (this.form.TiempoPromedioAtencion % 60 == 0) {
          multiplo = minutosDiferencia % 60 === 0;
        }
      }
      if(this.form.TiempoPromedioAtencion == 45){
        multiplo =true;
      }*/
      multiplo = minutosDiferencia % this.form.TiempoPromedioAtencion === 0

      // Verificar si la diferencia es un múltiplo de 60
      return multiplo;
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
        const params = { service: "getMetaSelectProgramacionForm" };
        const { data } = await this.form.get(this.apiCommon, {
          params,
        });
        this.meta = data;
        this.loadedMeta = true;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loadingMeta = false;
      }
    },
    async getDataTurnos() {
      try {
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: 1,
          itemsPerPage: 1000,
        };
        const { data } = await this.form.get(this.apiTurnos, {
          params,
        });
        this.turnos = data.data;
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loading = false;
      }
    },
    async getDataServicios() {
      try {
        const params = {
          ...this.form.data(),
        };
        const { data } = await this.form.get(this.apiServicios, {
          params,
        });
        this.servicios = data.data;

      } catch (error) {
        this.$toast("error", error.message);
      }
    },
    async getDataMedicos() {
      try {
        const params = {
          ...this.form.data(),
        };
        const { data } = await this.form.get(this.apiMedicos, {
          params,
        });
        this.medicos = data.data;
      } catch (error) {
        this.$toast("error", error.message);
      }
    },

    validateHours(){
      this.form.clear()
      let start   = this.form.HoraInicio
      let end     = this.form.HoraFin

      const regex = /^([01]\d|2[0-3]):([0-5]\d)$/; //24h
      if (!regex.test(start)) {
        this.form.errors.set('HoraInicio','El formato debe ser HH:mm en 24h')
        return false
      }
      if (!regex.test(end)) {
        this.form.errors.set('HoraFin','El formato debe ser HH:mm en 24h')
        return  false
      }

      start   = this.$moment(start, 'HH:mm');
      end     = this.$moment(end, 'HH:mm');

      if (end <= start) {
        this.form.errors.set('HoraFin','Debe ser mayor a la hora de inicio')
        return false
      }

      return true
    }


  },
};
</script>

<style></style>
