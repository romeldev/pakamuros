<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- <v-col cols="12" sm="2">
                    <v-text-field dense outlined
                        type="number"
                        placeholder="ID"
                        label="ID"
                        v-model="form.IdFuenteFinanciamiento"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col> -->
                <v-col cols="12" sm="6" md="3" >
                    <v-text-field dense outlined
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details clearable
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3" >
                    <v-select dense outlined
                        clearable
                        :items="meta.tipoFinanciador"
                        label="Tipo Financiador"
                        v-model="form.idTipoFinanciador"
                        hide-details
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="10" sm="10" md="4" >
                    <v-autocomplete
                        label="Tipo Concepto"
                        dense outlined clearable
                        :items="meta.tipoConcepto"
                        v-model="form.idTipoConceptoFarmacia"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-n4">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded" density="compact">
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
                                    <v-list-item @click="clickCrud('edit', item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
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
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>

        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Otems por página"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)"></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-cash-multiple",
            title: "Fuente de Financiamiento",
            loading: false,
            form: new Form({
                IdFuenteFinanciamiento: null,
                Descripcion: null,
                GeneraPago: null,
                tipoVenta: null,
            }),
            meta: {
                tipoFinanciador: [],
                tipoConcepto:[],
            },

            headers: [
                { text: "ID", value: "IdFuenteFinanciamiento", width: 60, align: "center" },
                { text: "Descripcion", value: "Descripcion", align: "center" },
                { text: "Código", value: "codigo", align: "center" },
                { text: "Tipo Financiador", value: "tipoFinanciador.nombre", align: "center" },
                { text: "Tipo Concepto", value: "tipoConceptoFarmacia.Concepto" },
                { text: "Área Tramita Seguro", value: "areaTramitaSeguros.Descripcion", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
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
        const { data } = await this.form.get("/common/fuente-financiamiento", {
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
