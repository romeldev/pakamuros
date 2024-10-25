<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-btn small icon color="primary" class="ml-1"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <!-- Para buscar -->
            <v-row dense>
                <v-col cols="12" md="4" sm="5">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Departamento"
                        v-model="form.NombreDepartamento"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" md="4" sm="5">
                    <v-text-field dense outlined
                        type="search"
                        label="UPS" clearable
                        v-model="form.NombreUps"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2">
                    <v-data-table dense :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded">

                        <template v-slot:[`item.NombreUps`]="{ item }">
                            {{ item.NombreUps | capitalize }}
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
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()"></v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData()"></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>
<script>
export default {
    data() {
        return {
            icon: "mdi-shopping-outline",
            title: "Gestión de Ups",
            loading: false,
            form: new Form({
                IdUpsDepartamentosHospital: null,
                BuscarPor: "NombreDepartamento",
                BuscarTexto: null,
                NombreUps: null,
            }),

            headers: [
                { text: "Departamento", value: "NombreDepartamento", width: 160, align: "center" },
                { text: "Ups", value: "NombreUps", align: "center" },
                { text: "Acciones", value: "actions", width: 100, align: "center" },
            ],

            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,
            pageOptions: [10, 25, 50, 100],
            filtros: [
                { text: "Departamento", value: "NombreDepartamento" },
                { text: "Ups", value: "NombreUps" },
            ],
        };
    },
    mounted() {
    this.getData();
  },
  methods: {
    clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
        },
    async getData() {
     try {
        this.loading = true;
        const params = {
          ...this.form.data(),
          page: this.page,
          itemsPerPage: this.itemsPerPage,
        };
        const { data } = await this.form.get("/common/ups", {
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
    test(item) {
      console.log(item);
    },
    updateItem({action, item}){

            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdUpsDepartamentosHospital==item.IdUpsDepartamentosHospital)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdUpsDepartamentosHospital==item.IdUpsDepartamentosHospital)
                this.items.splice(index, 1)
            }else{
                this.getData()
            }
        },

  },
}

</script>
