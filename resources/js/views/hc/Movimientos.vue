<template>
  <v-card elevation="0">
    <v-card-title>
      
      <c-basic-filters iconTag="gif-cita" textTag="MOVIMIENTOS DE HC"
        :form.sync="filters"
        :resource="apiResource"
        :donwload="donwload"
        :pdf='false'
        @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
        @crudClicked="$refs.seleccionformref.openForm($event)"
      >
        <template v-slot:title> MOVIMIENTOS DE HC </template>
        
        <template slot="filters" slot-scope="{ meta }">
          
          <div class="col-md-1 col-lg-1" style="font-size: 13px" >
            <input type="checkbox" v-model="filters.todos" /> TODOS
          </div>
          <div class="col-md-2 col-lg-2" style="font-size: 13px" >
            <input   type="checkbox" v-model="filters.sinRetorno" />
            SIN/DEVOLUCION
          </div>
          <div class="col-md-1 col-lg-2" style="font-size: 13px">
            <input   type="checkbox" v-model="filters.vencidos" />
            VENCIDOS
          </div>
          <div class="col-md-7 col-lg-7">
            
          </div>
          
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.departamentos"
              outlined
              dense
              hide-details
              clearable
              label="Departamento"
               @keypress="onlyLetters"
              v-model="filters.departamentoId"
               @change="$refs.seleccionfiltersref.getRecordsByFilter(true)"
            >
            </v-autocomplete>
          </div>
          <!-- <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.serviciosDestino"
              outlined
              multiple
              chips
              dense
              hide-details
              clearable
              label="Servicios Destino"
              v-model="servDestSelected"
            >
              <template v-slot:selection="{ item, index }">
                <v-chip v-if="index === 0">
                  <span>{{ item.text }}</span>
                </v-chip>
                <span v-if="index === 1" class="grey--text text-caption">
                  (+{{ servDestSelected.length - 1 }} otros)
                </span>
              </template>
            </v-autocomplete>
          </div> -->
          <v-col cols="12" md="2">
            <v-autocomplete
              :items="meta.serviciosDestino"
              dense
              outlined
              hide-details
              clearable
              label="Servicios Destino"
              multiple
              v-model="servDestSelected"
               @change="$refs.seleccionfiltersref.getRecordsByFilter(true)"
            >
              <!-- <template v-slot:selection="{ item, index }">
                <v-chip v-if="index === 0">
                  <span>{{ item.text }}</span>
                </v-chip>
                <span v-if="index === 1">
                  (+{{ servDestSelected.length - 1 }} otros)
                </span>
              </template> -->
            </v-autocomplete>
       
        </v-col>


     
          
     
       

          <!-- <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.nroHistoria"
              label="Nro HC"
            ></v-text-field>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.apePaterno"
              label="Ape. Paterno"
            ></v-text-field>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.apeMaterno"
              label="Ape. Materno"
            ></v-text-field>
          </div> -->
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="meta.empleados"
              outlined
              dense
              hide-details
              clearable
              multiple
              label="Archivador"
               @keypress="onlyLetters"
               @change="$refs.seleccionfiltersref.getRecordsByFilter(true)"
              v-model="empleadosSelected"
            >
              <!-- <template v-slot:selection="{ item, index }">
                <v-chip v-if="index === 0">
                  <span>{{ item.text }}</span>
                </v-chip>
                <span v-if="index === 1" class="grey--text text-caption">
                  (+{{ empleadosSelected.length - 1 }} otros)
                </span>
              </template> -->
            </v-autocomplete>
          </div>
          <div class="col-md-3 col-lg-3">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.observaciones"
              label="Observaciones"
               @keypress="onlyLetters"
               @keyup.enter="$refs.seleccionfiltersref.getRecordsByFilter(true)"
            ></v-text-field>
          </div>
          <!-- <div class="col-md-2 col-lg-2">
            <v-text-field
              dense
              hide-details
              outlined
              clearable
              v-model="filters.IdAtencion"
              label="Nro Cuenta"
            ></v-text-field>
          </div> -->
             <!-- Buscar -->

              
             <v-col cols="12" sm="6" md="4">
              <v-text-field 
              dense outlined
              clearable
                  type="search"
                  placeholder="Buscar filtro"
                  v-model="filters.BuscarTexto"
                  hide-details="auto"
                  :error="form.errors.has('BuscarTexto')"
                  :error-messages="form.errors.get('BuscarTexto')"
                  
                    @search="$refs.seleccionfiltersref.getRecordsByFilter(true)"
             

              >
              <!--  @search="getData()" -->
                  <template #prepend>
                      <div style="width: 150px;">
                          <v-select dense outlined
                          style="min-width: 150px; height: 40px; margin: 0; transform: translateY(-8px);" 
                              :items="filtros"
                              placeholder="Filtro"
                              v-model="filters.BuscarPor"
                              hide-details="auto"
                              :error="form.errors.has('BuscarPor')"
                              :error-messages="form.errors.get('BuscarPor')"
                          ></v-select>
                      </div>
                  </template>
              </v-text-field>
          </v-col>
       
    
        </template>
     

      </c-basic-filters>
    </v-card-title>
    <v-card-text class="py-1">
      
      <c-simple-data-table
        :apiResource="apiResource"
        :headers="headers"
        :filters="filters"
         :loading="loading"
        :donwload.sync="donwload"
        ref="seleccionfiltersref"
      >
        <template slot="fechaSolicitud" slot-scope="{ item }">
          <div>{{ item.fechaSolicitud }} {{ item.horaSolicitud }}</div>
        </template>
        
        <template slot="devuelto" slot-scope="{ item }">
          <v-chip small label>
            <v-icon v-if="item.vencido" color="error"
            title="SUPERO TIEMPO FUERA"
              >mdi-alert-decagram </v-icon
            >{{ item.devuelto }}
          </v-chip>
        </template>
        <template slot="postulante" slot-scope="{ item }">
          <div>{{ item.postulante.paciente.ApellidosNombres }}</div>
        </template>
        <template slot="estadoexamenfisico" slot-scope="{ item }">
          <c-state :values="item.estadoexamenfisico" small></c-state>
        </template>
        <template slot="precalificacion" slot-scope="{ item }">
          <c-state :values="item.precalificacion" small></c-state>
        </template>
        <template slot="actions" slot-scope="{ item }">
          <c-empty-actions-btn>
            <template slot="appends">
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 1,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'blue--text' : ''"
                >
                  <v-icon color="blue" left dark> mdi-pencil-outline </v-icon>
                  Examen Fisico</v-list-item-title
                >
              </v-list-item>
              <v-list-item
                :disabled="!item.show_btns.edit"
                @click="
                  $refs.seleccionformref.openForm({
                    action: 'edit',
                    item: item,
                    tab: 2,
                  })
                "
              >
                <v-list-item-title
                  :class="item.show_btns.edit ? 'warning--text' : ''"
                >
                  <v-icon color="warning" left dark>
                    mdi-pencil-outline
                  </v-icon>
                  Cuestionario</v-list-item-title
                >
              </v-list-item>
              <v-list-item @click="generateDoc(item.id)">
                <v-list-item-title class="error--text">
                  <v-icon color="error" left dark> mdi-file-document </v-icon>
                  GENERAR DOCUMENTO</v-list-item-title
                >
              </v-list-item>
            </template>
          </c-empty-actions-btn>
        </template>
      </c-simple-data-table>
    </v-card-text>
  </v-card>
</template>

<script>
export default {
  name: "hcMovimientos",
  data: () => ({
    donwload: false,
    apiResource: "hc/movimientos",
    headers: [],
    loading: false,
    filters: {
      period: "between_months",
      date_start: Moment().startOf("month").format("YYYY-MM-DD"),
      date_end: Moment().format("YYYY-MM-DD"),
      month_start: Moment().format("YYYY-MM"),
      month_end: Moment().format("YYYY-MM"),
      empleadosId: null,
      ServDestId: null,
      departamentoId: null,
      nroHistoria: null,
      IdAtencion:null,
      observaciones: null,
      apePaterno: null,
      apeMaterno: null,
      sinRetorno: null,
      todos: false,
      vencidos: false,
      BuscarPor: 'NroCuenta',
      BuscarTexto: null,
      
    },
    filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
                { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
       
            ],
            
    form: new Form({
                IdCuenta: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                Fecha: null,
                // Fecha: this.$moment().format('YYYY-MM-DD'),
            }),
  }),

  computed: {
    empleadosSelected: {
      get() {
        return JSON.parse(this.filters.empleadosId);
      },
      set(val) {
        if (val.length > 0) {
          this.filters.empleadosId = JSON.stringify(val);
        } else {
          this.filters.empleadosId = null;
        }
      },
    },
    servDestSelected: {
      get() {
        return JSON.parse(this.filters.ServDestId);
      },
      set(val) {
        if (val.length > 0) {
          this.filters.ServDestId = JSON.stringify(val);
        } else {
          this.filters.ServDestId = null;
        }
      },
    },
  },
  mounted() {
    this.loadImcompleteItems();
    this.getData(); 
    this.headers = [
      // {
      //   text: "Id Movimiento",
      //   align: "start",
      //   sortable: false,
      //   value: "id",
      // },
      {
        text: "Fecha Mov.",
        align: "start",
        sortable: false,
        value: "fechaMovimiento",
      },
      {
        text: "Paciente",
        align: "start",
        sortable: false,
        value: "paciente",
      },
      {
        text: "Nº Historia Clínica",
        align: "start",
        sortable: false,
        value: "nroHC",
      },
      {
        text: "Nº Archivo",
        align: "start",
        sortable: false,
        value: "nroArchivo",
      },
   
      {
        text: "Horas Fuera",
        align: "start",
        sortable: false,
        value: "tiempoFuera",
      },
      {
        text: "Devuelto",
        align: "start",
        sortable: false,
        value: "devuelto",
      },
      {
        text: "Origen",
        align: "start",
        sortable: false,
        value: "origen",
      },
      {
        text: "Destino",
        align: "start",
        sortable: false,
        value: "destino",
      },
      {
        text: "Motivo",
        align: "start",
        sortable: false,
        value: "motivo",
      },
      {
        text: "Archivador",
        align: "start",
        sortable: false,
        value: "empleadoArchivo",
      },
      // {
      //   text: "Fecha Sol.",
      //   align: "start",
      //   sortable: false,
      //   value: "fechaSolicitud",
      // },
      {
        text: "Observación",
        align: "start",
        sortable: false,
        value: "observacion",
      },
    ];
  },
  methods: {
    callAction(action) {
      //console.log(action);
    },
    onlyLetters(event) {
    const char = String.fromCharCode(event.keyCode);
    const pattern = /^[A-Za-z\s]+$/; // Permite solo letras y espacios
    if (!pattern.test(char)) {
      event.preventDefault(); // Evita que se ingrese cualquier otro carácter
    }
  },
 
  
                
    loadFiltro(){
            this.itemsPerPage = this.$route.query.ItemsPerPage? parseInt(this.$route.query.ItemsPerPage): 25
            this.page = this.$route.query.Page? parseInt(this.$route.query.Page): 1
            this.form.BuscarPor = this.$route.query.BuscarPor || 'NroCuenta'
            this.form.BuscarTexto = this.$route.query.BuscarTexto || null
            this.form.IdServicio = this.$route.query.IdServicio? parseInt(this.$route.query.IdServicio): null

            this.form.Orden = this.$route.query.Orden?? 'DESC'
            if(this.$route.query.Fecha===undefined){
                this.form.Fecha = this.$moment().format('YYYY-MM-DD')
            }else{
                this.form.Fecha = this.$route.query.Fecha || null
            }

        },

  
    generateDoc(id) {
      window.open(`/${this.apiResource}/print/${id}`, "_blank");
    },
    // async getData(resetPage=true) {
    //         if(resetPage) this.page = 1
    //         try {
    //             this.loading = true
    //             const params = {
    //                 ...this.filters,
    //                 page: this.page,
    //                 itemsPerPage: this.itemsPerPage,
    //             }

    //             Object.keys(params).forEach(key => {
    //                 if (params[key] === null) {
    //                     params[key] = ''; // Cambia 'null' para que sea explícito en la solicitud
    //                 }
    //             });
    //             const {data} = await this.form.get('/hc/movimientos/records', {params})
    //             this.items = data.data
    //             this.totalItems = data.meta.total

    //             this.items = data.data
    //             this.pageCount = data.meta.last_page
    //         } catch (error) {
    //             this.$toast('error', error.message)
    //         } finally {
    //             this.loading = false
    //         }
    //     },
    async getData(resetPage = true) {
    if (resetPage) this.page = 1;
    try {
        this.loading = true;

        const params = {
            ...this.filters,
            page: this.page,
            itemsPerPage: this.itemsPerPage,
        };

        // Convertimos null a cadenas vacías para que se incluyan en la URL
        Object.keys(params).forEach(key => {
            if (params[key] === null || params[key] === '') {
                params[key] = ''; // Asegura que el parámetro se envía aunque esté vacío
            }
        });

        // Ahora realizamos la llamada con todos los parámetros presentes
        const { data } = await this.form.get('/hc/movimientos/records', { params });

        this.items = data.data;
        this.totalItems = data.meta.total;
        this.pageCount = data.meta.last_page;
    } catch (error) {
        this.$toast('error', error.message);
    } finally {
        this.loading = false;
    }
},
  
    loadImcompleteItems() {
      axios
        .post(`/hc/movimientos/notificacionVencidos`, this.filters)
        .then(({ data }) => {
          data.forEach((element) => {
            this.$store.dispatch("ADD_NOTIFICATION", {
              key: `MovHCVencidos${element.tipo}`,
              class: "ordenes-pendientes text--white",
              message: `${element.cantidad} VENCIDOS EN ${element.tipo}`,
            });
          });
        })
        .catch((error) => {});
    },
  },
};
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
    .small-checkbox-label {
      font-size: 2rem; /* Cambia el tamaño según sea necesario */
      margin-left: 5px; /* Espacio entre checkbox y texto */
    }
</style>
