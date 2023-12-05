<template>
  <v-dialog v-model="dialog" width="1080" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
    <v-card :loading="loading">
      <v-card-title>
        <v-icon left v-if="icon">{{ icon }}</v-icon>
        {{ title }}
        <v-spacer></v-spacer>
        <v-btn icon @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-card-text class="pt-3">
        <v-row>
          <v-col class="flex" md="3">
            <v-row>
              <v-col>
                <v-select :loading="loadingMeta" :items="meta.periodoOptions" label="Periodo Programación"
                  hide-details="auto" v-model="form.IdPeriodoProgramacion" :disabled="habilitaSelectores" dense outlined >
                </v-select>
              </v-col>
            </v-row>
            <v-row>
              <v-col>
                <v-select :loading="loadingMeta" :items="meta.departamentoOptions" label="Departamento"
                  hide-details="auto" v-model="form.IdDepartamento" :disabled="habilitaSelectores" dense outlined
                  @change="()=>{
                    form.IdUps=null;
                    form.IdServicio=null;
                  }"
                >
                </v-select>
              </v-col>
            </v-row>
            <v-row>
              <v-col>
                <v-select :loading="loadingMeta" :items="_upsOptions" label="Ups" hide-details="auto"
                  v-model="form.IdUps" :disabled="habilitaSelectores" dense outlined
                  @change="()=>{                    
                    form.IdServicio=null;
                  }">
                </v-select>
              </v-col>
            </v-row>
            <v-row>
              <v-col>
                <v-select  :loading="loadingMeta" :items="_servicioOptions"  label="Servicio" hide-details="auto"
                  v-model="form.IdServicio" :disabled="habilitaSelectores" dense outlined 
                  @change="seleccionaTipoServicio()"                 
                  >
                </v-select>
              </v-col>
            </v-row>
          </v-col>
          <v-col class="flex" md="9">
            <v-row>
              <v-col>
                <v-sheet height="720">
                  <v-toolbar flat>
                    <v-btn outlined class="mr-4" color="grey darken-2" @click="setToday">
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
                  <v-calendar class="mi-calendario" ref="calendar" :now="today" v-model="today" :events="events"
                    :weekdays="weekday" color="primary" type="week" event-overlap-mode="stack" event-overlap-threshold="5"
                    @click:date="OnClickDate" @click:event="OnEvent">                   
                  </v-calendar>
                </v-sheet>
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
        <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving"
          :disabled="loadingForm">Eliminar</v-btn>
      </v-card-actions>
    </v-card>

    <ProgramacionForm ref="ProgramacionForm" />

    <!-- <v-menu v-model="menu.show" :position-x="menu.x" :position-y="menu.y" absolute offset-y transition="slide-x-transition">
      <v-list >     
      
        <v-list-item link dense v-if="action == 'edit'" :loading="saving"
          :disabled="loadingForm">
          <v-list-item-title @click="editarEvento" >editar
            </v-list-item-title>
        </v-list-item>
        <v-list-item link dense v-if="action == 'delete'" :loading="saving"
          :disabled="loadingForm">
          <v-list-item-title  class="error--text" @click="eliminarEvento" >eliminar
            </v-list-item-title>
        </v-list-item>
      </v-list>
    </v-menu> -->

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
      title: "Visor - Programación",
      dialog: false,
      saving: false,
      loading: false,
      loadingForm: false,
      form: new Form({
        IdProgramacionAsistencial: null,
        Fecha: null,
        HoraInicio: null,
        HoraFin: null,

        TiempoPromedioAtencion: null,
        IdConsultorio: null,
        IdMedico: null,  
        IdTurno:null,     
        IdPeriodoProgramacion: null, 
        IdEstadoRegistroProgramacion: null,

        IdServicio: null,        
        IdUps: null,
        IdDepartamento: null,
        IdTipoServicio:null,

      }),
      meta: {
        servicioOptions: [],
        upsOptions: [],
        departamentoOptions: [],
        periodoOptions: [],
      },

      loadingMeta: false,
      loadedMeta: false,
      habilitaSelectores:false,
      action: null,
      events: [],
      weekday: [0, 1, 2, 3, 4, 5, 6],
      today: null,
      menu: {
        show: false,
        x: null,
        y: null,
      },
      coloresGenerados: [],
      color:'#FFFFFF'
    };
  },
  computed:{
      _upsOptions(){
        return this.meta.upsOptions.filter(x=>x.IdDepartamento==this.form.IdDepartamento);
      },
      _servicioOptions(){        
        return this.meta.servicioOptions.filter(x=>x.IdUps==this.form.IdUps);
      }
  },  

  methods: {
    async open({ action = "create", item = null }) {
      this.form.clear();
      this.form.reset();
      this.dialog = true;
      this.action = action;
      this.habilitaSelectores=false;
      this.events = [];
      if (!this.loadedMeta) this.getMeta();
      //this.getMeta();
      if (action != "create") {
        try {
          this.habilitaSelectores=true;
          this.loading = true;
          const itemTemp = JSON.parse(JSON.stringify(item));
          this.form.fill(itemTemp);         
        } catch (error) {
          this.toast("error", "No se pudo recuperar la informacion de turnos.");
        } finally {
          this.loading = false;

        }
      }
      this.getData();
    },  

    OnEvent(e) {      
      /*this.menu.show = true;
      this.menu.x = e.nativeEvent.pageX;
      this.menu.y = e.nativeEvent.pageY;  */

      const eventTmp = JSON.parse(JSON.stringify(e.event));
      this.form.fill(eventTmp);
      if (this.action!='create'){
        this.$refs.ProgramacionForm.open({
        action: this.action,
        item: { ...this.form },
      });
      }
    },   
    OnClickDate(e) {    
      if(this.action=='create'){
        this.form.Fecha=e.date;    
      this.$refs.ProgramacionForm.open({
        action: "create",
        item: { ...this.form },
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
    },

    async onSubmit() {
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
            ? `/programacion/turnos`
            : `/programacion/turnos/${this.form.IdTurno}`;
        const { data } = await this.form.submit(method, url);

        // return

        if (this.action == "create") {
          this.$toast("success", "Turno Registrado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "edit") {
          this.$toast("success", "Turno Actualizado!");
          this.$emit("submited", {
            action: this.action,
            item: data.data,
            index: this.index,
          });
        } else if (this.action == "delete") {
          this.$toast("info", "Turno Eliminado!");
          this.$emit("submited", {
            action: this.action,
            item: this.form.data(),
            index: this.index,
          });
        }
        this.closeForm();
      } catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.saving = false;
      }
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
      }     
    
    },
    async getData() {
      try {
        const params = { ...this.form };
        const { data } = await this.form.get("/programacion/calendarizacion", {
          params,
        });
        this.cargaEventos(data.data);
      } catch (error) {
        this.$toast("error", error.message);
      }
    },
    cargaEventos(data) {
      for (let i = 0; i < data.length; i++) {
        if (
          data[i].Fecha != null &&
          data[i].HoraInicio != null &&
          data[i].HoraFin != null
        ) {
          let  fechaInicio = this.$moment(data[i].Fecha + ' ' + data[i].HoraInicio)
          let fechaFin = this.$moment(data[i].Fecha + ' ' + data[i].HoraFin)
          if(data[i].HoraInicio>data[i].HoraFin){
            fechaFin.add(1, 'days');
          }          
          this.generarColor(); 
                  
          this.events.push({
            name: data[i].NombreMedico,
            start: fechaInicio.format('YYYY-MM-DD HH:mm'),
            end: fechaFin.format('YYYY-MM-DD HH:mm'),
            color: this.color,
            timed: true,
            category: data[i].NombreServicio,
            overlapsNoon: true,
            IdProgramacionAsistencial: data[i].IdProgramacionAsistencial,
            Fecha: data[i].Fecha,
            HoraInicio: data[i].HoraInicio,
            HoraFin: data[i].HoraFin,
            TiempoPromedioAtencion: data[i].TiempoPromedioAtencion,
            IdConsultorio: data[i].IdConsultorio,
            IdMedico: data[i].IdMedico,
            IdTurno: data[i].IdTurno,
            IdPeriodoProgramacion: data[i].IdPeriodoProgramacion,
            IdEstadoRegistroProgramacion: data[i].IdEstadoRegistroProgramacion,
            IdDepartamento:data[i].IdDepartamento,
            IdTurno:data[i].IdTurno,
            IdUps:data[i].IdUps,
            IdServicio:data[i].IdServicio,
            IdTipoServicio:this.form.IdTipoServicio,
          });
        
        }
      }
    },   
    generarColor() {
      // Generar un nuevo color aleatorio
      let nuevoColor = this.obtenerColorAleatorio();

      // Asegurarse de que el nuevo color no esté en el array de colores generados
      while (this.coloresGenerados.includes(nuevoColor)) {
        nuevoColor = this.obtenerColorAleatorio();
      }

      // Almacenar el nuevo color en el array
      this.coloresGenerados.push(nuevoColor);     

      // Actualizar el color en la interfaz de usuario
      this.color = nuevoColor;
    },
    obtenerColorAleatorio() {
      // Generar un color aleatorio hexadecimal
      const color = '#' + Math.floor(Math.random() * 16777215).toString(16);
      return color;
    },
    seleccionaTipoServicio(){      
       for(let i=0; i< this.meta.servicioOptions.length;i++){
        if(this.meta.servicioOptions[i].value==this.form.IdServicio){
          this.form.IdTipoServicio=this.meta.servicioOptions[i].IdTipoServicio;          
        }            
       }
    },
    
  },
};
</script>

<style scoped >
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
</style>
