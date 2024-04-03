<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <v-btn class="mx-2" fab dark x-small color="primary" @click="getData">
                        <v-icon dark>
                            mdi-magnify
                        </v-icon>
                    </v-btn>
                    <v-btn color="primary" small rounded @click="clickCrud()">
                        <!--v-icon left>mdi-plus</v-icon-->
                        Por Paciente
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="pa-3">
                <!--v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        placeholder="ID"
                        label="ID"
                        v-model="form.IdFuenteFinanciamiento"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col-->
                <v-col cols="12" sm="3">
                    <v-select dense outlined
                        clearable
                        :items="tipoServicio"
                        label="Tipo Servicio"
                        placeholder="Tipo Servicio"
                        v-model="form.tipoServicio"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="3">
                    <CBuscadorPaciente 
                    @selected="selected"
                    />
                </v-col>
                <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fechaDesde" type="date" clearable
                    value-format="yyyy-MM-dd" 
                    format="dd/MM/yyyy" 
                    label="Fecha Ingreso Inicio" 
                    hide-details dense
                    outlined
                    @keyup.enter="getData()"
                    ></v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fechaHasta" type="date" clearable
                    value-format="yyyy-MM-dd" 
                    format="dd/MM/yyyy" 
                    label="Fecha Fin" 
                    hide-details 
                    dense
                    @keyup.enter="getData()"
                    outlined></v-text-field>
            </v-col>
            </v-row>
            <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact">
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
                            <v-list-item @click="clickCrud('edit', item)">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item)">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>

                </template>

            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions>
    </v-card>
</template>
<script>
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';

export default {
    data() {
        return {
            icon: "mdi-clipboard-account",
            title: "Estado de Cuenta",
            loading: false,
            form: new Form({
                
                PacienteId: null,
                tipoServicio: 'H',
               
                fechaDesde: Moment().format("YYYY-MM-DD"),
                fechaHasta: Moment().format("YYYY-MM-DD"),       
            }),
            meta: {
                tipoFinanciador: [],       
                tipoConcepto:[],
            },

            headers: [
                { text: "Cuenta Atención", value: "IdCuentaAtencion" },
                { text: "Apellido Paterno", value: "ApellidoPaterno" },
                { text: "Apellido Materno", value: "ApellidoMaterno" },
                { text: "Primer Nombre", value: "PrimerNombre" },
                //{ text: "SegundoNombre", value: "Segundo Nombre" },
                { text: "Nro Archivo", value: "NroArchivo" },
                { text: "Fuente Financiamiento", value: "FuenteFinanciamiento" },
                { text: "Estado Plan", value: "CuentaEstado" },
                { text: "Servicio Ingreso", value: "ServicioIngreso" },
                { text: "Producto Plan", value: "TipoFinanciamiento" },
                { text: "Fecha Ingreso", value: "FechaIngreso" },
                { text: "Fecha Egreso", value: "FechaEgreso" },
                { text: "Fecha Nac.", value: "FechaNacimiento" },
                { text: "Edad Ate.", value: "Edad" },
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
            ],

            tipoServicio: [
            { text: "Hospitalizados", value: "H" },
            { text: "Emergencia", value: "E" },
            { text: "Consulta Externa", value: "CE" },
            { text: "PreVentas Servicios", value: "PVS" },
            { text: "Exoneraciones en Farmacia", value: "EF" },
            { text: "Pacientes Externos", value: "PE" },

            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
        };
    },
    mounted() {
    this.getData();
    //this.getMeta();
  },
  methods: {
    selected(pacienteId){
        this.PacienteId = pacienteId
    },
    clickCrud(action='create', item=null, meta=this.meta) {
        this.$emit('click:crud', {action, item, meta})
    },

    async getData(resetPage=true) {
        if(resetPage) this.page = 1
     try {
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/facturacion/estado-cuenta", {
          params,
        });
        this.items = data.data;
        this.totalItems = data.meta.total;        
        this.pageCount = data.meta.last_page;
        
      } catch (error) {
        this.$toast("error", error.message);
      } finally {
        this.loading = false;
      }
    },
    /*
    updateItem({action, item}){
        if(action=='edit'){
            const index = this.items.findIndex(x => x.IdFuenteFinanciamiento==item.IdFuenteFinanciamiento)
            this.items.splice(index, 1, item)                                
        } else if(action=='delete'){
            const index = this.items.findIndex(x => x.IdFuenteFinanciamiento==item.IdFuenteFinanciamiento)
            this.items.splice(index, 1)
        }else{
            this.getData()
        }
    },*/
    /*
    async getMeta() {
        try {
            this.loadingMeta = true;
            const params = {service: "getMetaFuenteFinanciamientoList"};
            const { data } = await this.form.get("/common", { params });
            this.meta = data;
            this.loadedMeta = true;
        } catch (error) {
            this.$toast("error", error.message);
        } finally {
            this.loadingMeta = false;
        }
    },*/
   
  },
}

</script>
<style scoped>
</style>