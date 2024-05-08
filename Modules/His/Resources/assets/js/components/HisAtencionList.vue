<template>
    <v-card elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                
                <v-icon left>{{ icon }}</v-icon>Atenciones Hiseadas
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
        <br>
        <v-data-table v-if="items.length > 0" :headers="headers" :items="items" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact">

                <template v-slot:[`item.FechaIngreso`]="{ item }">
                  {{ $moment(item.FechaIngreso).format('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaCrea`]="{ item }">
                  {{ $moment(item.FechaCrea).format('DD/MM/YYYY HH:mm') }}
                </template>


                <template v-slot:[`item.actions`]="{ item }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <!--v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item-->
                            <v-list-item @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>

            </v-data-table>
      </v-card-text>
      <v-card-actions v-if="items.length > 0">
        <div style="width: 180px">
            <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                hide-details="auto" @change="getData()"></v-select>
        </div>
        <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
            @input="getData(false)">
        </v-pagination>
      </v-card-actions>
    </v-card>
</template>

<script>
//import { mapState } from "vuex";
export default {
  data() {
    return {
      icon: "mdi-clipboard-account",

      turnos: [
        { text: "Mañana", value: "M" },
        { text: "Tarde", value: "T" },
      ],

      headers: [
        { text: "Atencion", value: "IdAtencion" },
        { text: "Paciente", value: "Paciente" },
        { text: "Nro Historia", value: "NroDocumento" },
        { text: "Edad", value: "Edad" },
        { text: "Fecha Ingreso", value: "FechaIngreso" },
        { text: "Usuario", value: "UsuarioCrea" },
        { text: "Fecha Registro", value: "FechaCrea" },
        { text: "Operaciones", value: "actions", width: 100, align: "center" },
      ],

      items: [],
      page: 1,
      pageCount: 0,
      itemsPerPage: 10,
      pageOptions: [10, 25, 50, 100],

      form: new Form({
        IdMedico: null,
        IdServicio: null,
        Turno: null,
        FechaInicio: this.$moment().format("YYYY-MM-DD 07:30"),
        FechaFin: this.$moment().format("YYYY-MM-DD 13:59"),
      }),

      meta: {
        medicos: [],
        servicios: [],
      },
      loadingMeta: false,
      loadedMeta: false,
    };
  },

  async mounted() {
    await this.getMeta();
    this.autoSelectMedico();
    this.autoSelectTurno();
  },

  methods: {

    clickCrud(action='create', item=null) {
      this.$emit('click:crud', {action, item})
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

    /*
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
    },*/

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
        const { data } = await this.form.get("/his/atenciones",{ params });
        this.items = data.data
        if(data.data.length == 0) this.$toast('info', 'Sin resultados')
      }catch (error) {
        if (error.response && error.response.status != 422) {
          this.$toast("error", error.message);
        }
      } finally {
        this.loadingMeta = false;
      }
    },

    updateItem({action, item}){
      if(action=='edit'){
          /*const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
          this.items.splice(index, 1, item)*/                                
      } else if(action=='delete'){
          const index = this.items.findIndex(x => x.IdAtencion==item.IdAtencion)
          this.items.splice(index, 1)
      }else{
          this.getData()
      }
    },

  },
};
</script>

<style>
</style>
