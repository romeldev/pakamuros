<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="10" sm="6" md="5">
                    <v-text-field dense outlined
                        label="Descripcion"
                        v-model="form.descripcion"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mt-2 mb-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        class="elevation-2 rounded"
                        disable-sort
                        disable-pagination
                        disable-filtering
                        hide-default-footer
                        :loading="loading">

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
                                        <v-list-item @click="clickCrud('show', item, index)">
                                            <v-icon small left>mdi-eye</v-icon>
                                            <v-list-item-title>Ver</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('edit', item, index)">
                                            <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                            <v-list-item-title class="success--text">Editar</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item @click="clickCrud('delete', item, index)">
                                            <v-icon class="error--text" small left>mdi-delete</v-icon>
                                            <v-list-item-title class="error--text">Eliminar</v-list-item-title>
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
                    <v-pagination class="mx-auto"
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

  export default {
    data() {
    return {
        icon: 'mdi-home-group',
      title: 'Gestión - Tipo de Área',
      apiResource: '/common/condiciontrabajo', //referencia a mi Routes/web.php
      loading: false,
      headers: [
        { text: 'ID', value: 'idCondicion' },
        { text: 'Descripción', value: 'descripcion' },
        { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
      ],
      form: new Form({
        idCondicion: null,
        descripcion: null,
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
        const foundIndex = this.items.findIndex(x => x.idCondicion === item.idCondicion)
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1)
        // }
      } else if (action === 'edit') {
        const foundIndex = this.items.findIndex(x => x.idCondicion === item.idCondicion);
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1, item);
        // }
    //   } else {
    //     this.getData();
      }
    },


    // async getMeta() {
    //   try {
    //     this.loadingMeta = true;
    //     const params = {
    //       service: 'getMetaSelectForm',
    //     };
    //     const { data } = await this.form.get('/common', { params });
    //     this.meta = data.data;
    //     this.loadedMeta = true;
    //   } catch (error) {
    //     console.error(error.message);
    //     this.$toast('error', 'Error al obtener los meta datos');
    //   } finally {
    //     this.loadingMeta = false;
    //   }
    // },
    } //revisado
  };
  </script>
