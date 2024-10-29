<template>

    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('CatalogoBienes', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>



            <!-- <v-col cols="12" sm="6" md="2">
                <v-checkbox dense outlined
                    true-value="1"
                    false-value="0"
                    label="Habilitados"
                    v-model="form.Estado"
                    hide-details="auto"
                    @change="getData()"
                ></v-checkbox>
            </v-col> -->
            <!-- <input type="radio" id="uno" value="Uno" v-model="picked">
            <label for="uno">Activo</label>
            <br>
           -->

            <v-row dense>
                <!--Código -->
                <v-col cols="12" sm="5" md="3" >
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                         <!--Nombre -->
                 <v-col cols="12" sm="7" md="4" >
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Nombre"
                        v-model="form.Nombre"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                  </v-col>

                <v-col cols="6" sm="5" md="2" >
                    <v-checkbox dense outlined class="custom-checkbox"
                        label="Habilitados"
                        :true-value="1"
                        :false-value="0"
                        v-model="form.Estado"
                        hide-details="auto"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="2" sm="2" md="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                        >
                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-icon v-if="item.Estado" color="green" small>mdi-check-bold</v-icon>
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
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item )">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item )">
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
              <div style="width: 120px;">
                  <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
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

        </v-card-actions> -->
    </v-card>
  </template>

  <script>
  export default {
    data() {
      return {
            icon: 'mdi-hospital-building',
            title: 'ESTABLECIMIENTOS',
            apiResource: '/common/establecimientos',
            loading: false,

            headers: [
                { text: 'Código', value: 'Codigo', width: 80, align: 'center' },
                { text: 'Nombre', value: 'Nombre', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Codigo: null,
                Nombre: null,
                Estado: 1,
               // Estado: null,
               // BuscarPor: "Nombre",
               // BuscarPor: "Codigo",
               // BuscarTexto: null,
            }),

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            loadedMeta: false,
            loadingMeta: false,

      };
    },

    created() {
        this.getMeta()
    },

    mounted() {
        this.getData()
    },
      methods: {
         clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        // updateItem({action, item}){
        //     if(action=='edit'){
        //         const index = this.items.findIndex(x => x.IdEstablecimiento==item.IdEstablecimiento)
        //         this.items.splice(index, 1, item)
        //         console.log('hola'+foundIndex)

        //     } else if(action=='delete'){
        //         const index = this.items.findIndex(x => x.IdEstablecimiento==item.IdEstablecimiento)
        //         this.items.splice(index, 1)

        //     }else{
        //         this.getData()
        //     }
        // },


        // updateItem({action, item}){
        //     if(action=='edit'){
        //         const index = this.items.findIndex(x => x.IdEstablecimiento==item.IdEstablecimiento)
        //         this.items.splice(index, 1, item)
        //         console.log('hola'+index)

        //     } else if(action=='delete'){
        //         const index = this.items.findIndex(x => x.IdEstablecimiento==item.IdEstablecimiento)
        //         this.items.splice(index, 1)

        //     }else{
        //         this.getData()
        //     }
        // },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdEstablecimiento == item.IdEstablecimiento)
                this.items.splice(foundIndex, 1)

            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdEstablecimiento == item.IdEstablecimiento)
                this.items.splice(foundIndex, 1, item)
                console.log('hola'+foundIndex)

            }else{
                this.getData()
            }
        },

         async getData(resetPage=true) {
              if(resetPage) this.page = 1
              try {
                 this.loading = true
                  const params = {
                     ...this.form.data(),
                   itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
               const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                console.log('=-->',this.items)
               this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
             } finally {
                  this.loading = false
             }
         },

         async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaSelectForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

    },
  };
  </script>
