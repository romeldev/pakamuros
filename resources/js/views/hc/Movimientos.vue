<template>
  <v-card elevation="0">
    <v-card-title>
      
      <CbasicFilterNuevo iconTag="gif-cita" textTag="MOVIMIENTOS DE HC" @click:search="getData()" 
      
      :form.sync="filters"
      :resource="apiResource"
      :donwload="donwload"
      :pdf='false'
      @clicked="$refs.seleccionfiltersref.getRecordsByFilter(true)"
      @crudClicked="$refs.seleccionformref.openForm($event)"


      >
                
       <template slot="filters" slot-scope="{ meta }">
        <!-- <template #body.append > -->

        
        <!-- <div class="col-md-3 col-lg-3" style="display: flex; justify-content: space-between; align-items: center; "> -->
          <div class="col-md-1 col-lg-1" style="font-size: 13px;white-space: nowrap; margin-left: 7px;" >
           <input type="checkbox" v-model="filters.todos" /> TODOS
          </div>
          <div class="col-md-1 col-lg-1" style="font-size: 13px;white-space: nowrap; margin-left: 7px;">
           <input   type="checkbox" v-model="filters.vencidos" />
           VENCIDOS
         </div>
         <div class="col-md-1 col-lg-1" style="font-size: 13px; white-space: nowrap; margin-left: 7px;" >
           <input   type="checkbox" v-model="filters.sinRetorno" />
           SIN/DEVOLUCIÓN
         </div>
        
    
       <!-- </div> -->
        <div class="col-md-7 col-lg-7">
        </div>
          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="departamentos"
              outlined
              dense
              hide-details
              clearable
              label="Departamento"
               @keypress="onlyLetters"
              v-model="filters.departamentoId"
               @keyup.enter="$refs.seleccionfiltersref.getRecordsByFilter(true)"
              
          
                class="search-field-spacing"
            >
            </v-autocomplete>
          </div>

          <div class="col-md-3 col-lg-3">
          <!-- <v-col cols="12" md="2"> -->
            <v-autocomplete
            
              :items="serviciosDestino"
              dense
              outlined
              hide-details
              clearable
              label="Servicios Destino"
              multiple
              v-model="servDestSelected"
               @change="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                class="search-field-spacing"
            >
            </v-autocomplete>
        <!-- </v-col> -->
      </div>

          <div class="col-md-3 col-lg-3">
            <v-autocomplete
              :items="empleados"
              outlined
              dense
              hide-details
              clearable
              multiple
              label="Archivador"
               @keypress="onlyLetters"
               @change="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                class="search-field-spacing"
              v-model="empleadosSelected"
            >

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
               @keyup.enter="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                class="search-field-spacing"
            ></v-text-field>
          </div>

          
          


            <div class="col-md-3 col-lg-3">
              <v-text-field dense outlined  
                type="search"
                clearable
                placeholder="Buscar filtro"
                v-model="filters.BuscarTexto"
                hide-details="auto"
                :error="form.errors.has('BuscarTexto')"
                :error-messages="form.errors.get('BuscarTexto')"
              @search="$refs.seleccionfiltersref.getRecordsByFilter(true)"
                class="input-prepend"
            >
                <template #prepend>
                    <div style="width: 150px;">
                        <v-select dense outlined
                            :items="filtros"
                            placeholder="Filtro"
                            v-model="filters.BuscarPor"
                            hide-details="auto"
                            :error="form.errors.has('BuscarPor')"
                            :error-messages="form.errors.get('BuscarPor')"
                        ></v-select>
                    </div>

                    
                </template>

                <!-- <template v-if="dateFilters">
                  <slot name="datefilters">
                      <div class="col-md-3 col-lg-2">
                          <v-select v-model="form.period" :items="periods" @change="changePeriod" label="Periodo"
                              hide-details dense outlined></v-select>
                      </div>
                      <template v-if="form.period === 'month' || form.period === 'between_months'">
                          <div class="col-md-4 col-lg-2">
                              <v-text-field v-model="form.month_start" type="month" @change="changeDisabledMonths"
                                  value-format="yyyy-MM" format="MM/yyyy" label="Mes de" hide-details dense
                                  outlined></v-text-field>
                          </div>
                      </template>
                      <template v-if="form.period === 'between_months'">
                          <div class="col-md-4 col-lg-2">
                              <v-text-field v-model="form.month_end" type="month" value-format="yyyy-MM" format="MM/yyyy"
                                  label="Mes al" hide-details dense outlined></v-text-field>
                          </div>
                      </template>
                      <template v-if="form.period === 'date' || form.period === 'between_dates'">
                          <div class="col-md-4 col-lg-2">
                              <v-text-field v-model="form.date_start" type="date" @change="changeDisabledDates"
                                  value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense
                                  outlined></v-text-field>
                          </div>
                      </template>
                      <template v-if="form.period === 'between_dates'">
                          <div class="col-md-4 col-lg-2">
                              <v-text-field v-model="form.date_end" type="date" :picker-options="pickerOptionsDates"
                                  value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                                  outlined></v-text-field>
                          </div>
                      </template>
                  </slot>
              </template> -->
            </v-text-field>
          </div>
      
     
        <!-- </v-col> -->
        </template>
        <template #footer.append>
          <div class="d-flex">
           
                      <v-btn color="#107D42" dark small  @click.prevent="clickDownload('excel')"
          :loading="loading_submit"   class="mr-2">
          <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
        </v-btn>

             
          </div>

      </template>
     

      </CbasicFilterNuevo>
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
import { mapState } from "vuex";

export default {
  name: "hcMovimientos",
  data: () => ({
    donwload: false,
    apiResource: "hc/movimientos",
    headers: [],
    loading: false,
    loading_submit: false,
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
                // BuscarPor: 'NroCuenta',
                // BuscarTexto: null,
                Fecha: null,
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
                // Fecha: this.$moment().format('YYYY-MM-DD'),
            }),
            records: [],
            serviciosDestino: [],
            departamentos: [],
            empleados:  [],
            loadingMedicos: false,
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            loading: false,
  }),

  computed: {
    // ...mapState({
    //         // medicos: state => state.repo.maestras.medicos,
    //         // especialidades: state => state.repo.maestras.especialidades,
    //         // servicios: state => state.repo.maestras.servicios,
    //         serviciosDestino: state => state.repo.maestras.serviciosDestino,
    //         departamentos: state => state.repo.maestras.departamentos,
    //         empleados: state => state.repo.maestras.empleados,

    //     }),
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
    // this.loadImcompleteItems();
    // this.getData(); 
    this.getMetaCita();
    this.headers = [
      // {
      //   text: "Id Movimiento",
      //   align: "start",
      //   sortable: false,
      //   value: "id",
      // },
      {
        text: "Fecha Movimiento",
        align: "center",
        sortable: false,
        value: "fechaMovimiento",
      },
      {
        text: "Paciente",
        align: "center",
        sortable: false,
        value: "paciente",
      },
      {
        text: "Nº Historia Clínica",
        align: "center",
        sortable: false,
        value: "nroHC",
      },
      {
        text: "Nº Archivo",
        align: "center",
        sortable: false,
        value: "nroArchivo",
      },
   
      {
        text: "Horas Fuera",
        align: "center",
        sortable: false,
        value: "tiempoFuera",
      },
      {
        text: "Devuelto",
        align: "center",
        sortable: false,
        value: "devuelto",
      },
      {
        text: "Origen",
        align: "center",
        sortable: false,
        value: "origen",
      },
      {
        text: "Destino",
        align: "center",
        sortable: false,
        value: "destino",
      },
      {
        text: "Motivo",
        align: "center",
        sortable: false,
        value: "motivo",
      },
      {
        text: "Archivador",
        align: "center",
        sortable: false,
        value: "empleadoArchivo",
      },
      // {
      //   text: "Fecha Sol.",
      //   align: "center",
      //   sortable: false,
      //   value: "fechaSolicitud",
      // },
      {
        text: "Observación",
        align: "center",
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
  async changeDepartamento() {
          
            departamentos =  []
      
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
    async getMetaCita() {
    try {
        const params = {
            service: 'filter',
            periodo: this.form.Periodo, // Asegúrate de que 'Periodo' sea un valor correcto
        };

        // Llamada al endpoint de `filters` en tu controlador
        const { data } = await this.form.get('/hc/movimientos/filter', { params });

        // Asigna los datos recibidos del backend a las propiedades del componente
        this.departamentos = data.departamentos;
        this.empleados = data.empleados;
        this.serviciosDestino = data.serviciosDestino;

    } catch (error) {
        console.error('Error:', error.message);
        this.$toast('error', 'No se pudo cargar meta de citas');
    }
},
//     async getData(resetPage = true) {
//     if (resetPage) this.page = 1;
//     try {
//         this.loading = true;

//         const params = {
//             ...this.filters,
//             page: this.page,
//             itemsPerPage: this.itemsPerPage,
//         };

//         // Convertimos null a cadenas vacías para que se incluyan en la URL
//         Object.keys(params).forEach(key => {
//             if (params[key] === null || params[key] === '') {
//                 params[key] = ''; // Asegura que el parámetro se envía aunque esté vacío
//             }
//         });

//         // Ahora realizamos la llamada con todos los parámetros presentes
//         const { data } = await this.form.get('/hc/movimientos/records', { params });

//         this.items = data.data;
//         this.totalItems = data.meta.total;
//         this.pageCount = data.meta.last_page;
//     } catch (error) {
//         this.$toast('error', error.message);
//     } finally {
//         this.loading = false;
//     }
// },
getData(resetPage = true) {
            // Reinicia la página a 1 si es necesario
            if (resetPage) this.page = 1;

            // Indica que se está cargando la información
            this.loading = true;

            // Construir la URL base con los parámetros
            let url = `/${this.apiResource}/records?${this.getQueryParameters()}`;

            // Agregar los parámetros de búsqueda
            if (this.form.BuscarPor && this.form.BuscarTexto) {
                url += `&BuscarPor=${this.form.BuscarPor}&BuscarTexto=${this.form.BuscarTexto}`;
            }

            // Hacer la solicitud al servidor
            return new Form()
                .get(url)
                .then(({ data }) => {
                    // Actualizar los registros y la paginación
                    this.records = data.data;
                    this.totalItems = data.total;
                    this.pageCount = data.last_page;
                })
                .catch((error) => {
                    // Mostrar errores usando Vuex
                    this.$store.dispatch('SHOW_ERROR', error);
                })
                .finally(() => {
                    // Finaliza la carga
                    this.loading_submit = false;
                    this.loading = false;
                });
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
    .search-field-spacing {
      margin-bottom: 16px; /* O ajusta según tus necesidades */
    }
    
</style>
