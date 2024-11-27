<template>
    <v-card :loading="loadingMeta" class="elevation-0">
        <v-card-subtitle >
                <!-- class="pa-3 ml-2 mr-2 mt-1" -->
            <fieldset>
                <legend>
                    <v-row dense>
                        <v-col>
                            <v-chip small label outlined>
                                <v-icon left small>{{ icon }}</v-icon>
                                ATENCIONES HISEADAS
                            </v-chip>
                            <!-- <v-btn text small class="font-weight-bold font-custom control-label"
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
                        label="Decha Fin"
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
            </fieldset>
        </v-card-subtitle>
            <v-card-text>
                <v-row>
                    <v-col cols="12" sm="12" md="12">
                        <!-- <v-data-table v-if="items.length > 0"  -->
                        <v-data-table :headers="headers" :items="items" disable-sort disable-filtering dense
                            hide-default-footer :items-per-page="itemsPerPage" density="compact" class="mt-2 elevation-2 rounded">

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
                                            <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('delete', item)">
                                            <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                        </v-list-item>
                                    </v-list>
                                </v-menu>

                            </template>

                        </v-data-table>
                    </v-col>
                    <v-col v-if="items.length > 0" cols="12" sm="2" md="2">
                                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Items por página"
                                    hide-details="auto" @change="getData()"></v-select>

                    </v-col>
                    <v-col v-if="items.length > 0" cols="12" sm="10" md="10">
                        <v-pagination v-model="page" :length="pageCount" total-visible="7"
                                @input="getData(false)">
                            </v-pagination>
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

      turnos: [
        { text: "Mañana", value: "M" },
        { text: "Tarde", value: "T" },
      ],

      headers: [
        { text: "N° Atención", value: "IdAtencion", align: "center" },
        { text: "Paciente", value: "Paciente", align: "center" },
        { text: "N° Historia", value: "NroDocumento", align: "center" },
        { text: "Edad", value: "Edad", align: "center" },
        { text: "Fecha Ingreso", value: "FechaIngreso", align: "center" },
        { text: "Usuario", value: "UsuarioCrea", align: "center" },
        { text: "Fecha Registro", value: "FechaCrea", align: "center" },
        { text: "Acciomes", value: "actions", width: 100, align: "center" },
      ],

      items: [],
      isVisible: true,  //Controla la visibilidad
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
    toggleVisibility() {
      this.isVisible = !this.isVisible; // Cambia la visibilidad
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

    async getData(resetPage=true){
      if(resetPage) this.page = 1
      try{
        this.loadingMeta = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/his/atenciones",{ params });
        this.items = data.data
        this.totalItems = data.meta.total;
        this.pageCount = data.meta.last_page;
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
