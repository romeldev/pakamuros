<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="primary" small rounded @click="clickCrud()">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="px-0 py-0">
            <v-row class="pa-3">
                <v-col cols="12" sm="1">
                    <v-text-field dense outlined
                        type="number"
                        label="Hc"
                        placeholder="Hc"
                        v-model="form.nroHistoria"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="search"
                        label="Apellido Paterno"
                        placeholder="Apellido Paterno"
                        v-model="form.apellidoPaterno"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="search"
                        label="Apellido Materno"
                        placeholder="Apellido Materno"
                        v-model="form.apellidoMaterno"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="search"
                        label="Primer Nombre"
                        placeholder="Primer Nombre"
                        v-model="form.primerNombre"
                        hide-details
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined clearable v-model="form.desde" label="Desde" type="date"></v-text-field>
                </v-col>
                <v-col cols="12" sm="2">
                    <v-text-field dense outlined clearable v-model="form.hasta" label="Hasta" type="date"></v-text-field>
                </v-col>
                <v-col cols="12" sm="1">
                    <v-btn @click="getData()" icon color="primary">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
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
export default {
    data() {
        return {
            icon: "mdi-clipboard-account",
            title: "Movimiento - Historia Clínica",
            loading: false,
            form: new Form({
                nroHistoria: null,
                apellidoPaterno: null,
                apellidoMaterno: null,
                primerNombre: null,
                desde:null,
                hasta: null,
                IdFuenteFinanciamiento: null,
                Descripcion: null,
                GeneraPago: null,
                tipoVenta: null,
                GeneraPagoNombre: null, //aux
                tipoVentaNombre: null, // aux        
            }),
            meta: {
                tipoFinanciador: [],       
                tipoConcepto:[],
            },

            headers: [
                { text: "ID", value: "IdMovimiento" },
                { text: "Paciente", value: "pacienteNombre" },
                { text: "Nro Historia", value: "paciente.NroHistoriaClinica" },
                { text: "Fecha Movimiento", value: "FechaMovimiento" },
                { text: "Origen", value: "origen.Nombre" },
                { text: "Destino", value: "destino.Nombre" },
                { text: "Motivo", value: "motivo.Descripcion" },
                { text: "Observación", value: "Observacion" },
                { text: "Archivador", value: "empleadoArchivo" },
                //{ text: "Tipo Venta", value: "tipoVentaNombre" },
                { text: "Operaciones", value: "actions", width: 100, align: "center" },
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
    this.getMeta();
  },
  methods: {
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
        const { data } = await this.form.get("/archivoclinico/movimiento-hc", {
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
    },
    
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
    },
   
  },
}

</script>
<style scoped>
</style>