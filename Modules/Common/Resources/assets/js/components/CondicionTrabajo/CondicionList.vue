<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="primary" small rounded @click="clickCrud()">
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                    <!-- <condicion-form
                        v-if="dialog"
                        :dialog.sync="dialog"
                        @submited="updateItem"
                    /> -->
                </v-col>
            </v-row>
        </v-card-title>

      <v-card-text class="px-0 py-0">

            <v-row class="pa-3">
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="Descripcion"
                        v-model="form.Descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="3" md="2">
                    <v-checkbox dense outlined class="custom-checkbox"
                        label="Solo Activos"
                        :true-value="true"
                        :false-value="null"
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
            </v-row>

        <v-data-table
        :headers="headers"
        :items="items"

        disable-sort
        disable-pagination
        disable-filtering
        hide-default-footer
        :loading="loading">

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-icon v-if="item.Estado" color="green" small>mdi-check-bold</v-icon>
                            <v-icon v-if="!item.Estado" color="red" small>mdi-cancel</v-icon>
                        </template>

          <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('Servicios', 'Consultar') || $canItem('Servicios', 'Modificar') || $canItem('Servicios', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>

                        <v-list dense>
                            <!-- <v-list-item @click="clickCrud('show', item )">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item> -->
                            <!-- <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Servicios', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item> -->
                            <v-list-item @click="clickCrud('show', item, index)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
        </v-data-table>
      </v-card-text>


      <v-card-actions>
        <div style="width: 180px">
          <v-select dense outlined
            v-model="itemsPerPage"
            :items="[10, 25, 50, 100]"
            label="Registros por pagina"
            hide-details="auto"
            @change="getData()"
          ></v-select>
        </div>
        <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
      </v-card-actions>
    </v-card>
  </template>

  <script>

  export default {
    data() {
    return {
        icon: 'mdi-account-tie',
      title: 'Gestión - Condición de Trabajo',
      apiResource: '/common/condiciontrabajo', //referencia a mi Routes/web.php
      loading: false,
      headers: [
        { text: 'ID', value: 'IdCondicionTrabajo', width: 100, align: 'center' },
        { text: 'Descripción', value: 'Descripcion' },
        { text: 'Estado', value: 'Estado', align: 'center' },
        // { text: 'Condición HIS', value: 'IdCondicionHis', align: 'center'  },
        { text: 'Operaciones', value: 'actions', width: 100, align: 'center' },
      ],
      form: new Form({
        IdCondicionTrabajo: null,
        Descripcion: null,
        Estado: null,
      }),
      items: [],
        itemsPerPage: 10,
        pageCount: 0,
        page: 1,

        // loadedMeta: false,
        // loadingMeta: false,
    };
  },
//   created() {
//     this.getMeta()
//   },
  mounted() {
    this.getData()
  },
//   watch: {
//     items: {
//       handler(newItems) {
//         this.updateTable(newItems);
//       },
//       deep: true
//     }
//   },
  methods: {
    clickCrud(action = 'create', item = null) {
      this.$emit('click:crud', { action, item })
    },
    async getData(resetPage = true) {
      if (resetPage) this.page = 1
      try {
        this.loading = true
        const params = {
          ...this.form.data(),
          itemsPerPage: this.itemsPerPage,
          page: this.page,
        }
        const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
      } catch (error) {
        this.$toast('error', error.message)
      } finally {
        this.loading = false
      }
    },


    updateItem({ action, item }) {
      if (action === 'create') {
        this.items.unshift(item)
      } else if (action === 'delete') {
        const foundIndex = this.items.findIndex(x => x.IdCondicionTrabajo === item.IdCondicionTrabajo)
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1)
        // }
      } else if (action === 'edit') {
        const foundIndex = this.items.findIndex(x => x.IdCondicionTrabajo === item.IdCondicionTrabajo);
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1, item);
        // }
    //   } else {
    //     this.getData();
      }
    },

    } //revisado
  };
</script>
<style scoped>
  .custom-checkbox >>> .v-label {
      margin-bottom: 0 !important;
  }
</style>
