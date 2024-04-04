<template>
    
    <v-card elevation="0">
        <v-card-subtitle>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('CatalogoBienes', 'Agregar')"
            >
             <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        <v-card-text class="pa-0">
            <v-col cols="12" sm="6">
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

            <v-row class="pa-3">
                         <!--Nombre -->
                 <v-col cols="12" sm="5">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Nombre"
                        v-model="form.Nombre"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                  </v-col>
                          <!--Código -->
                <v-col cols="12" sm="5">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Código"
                        v-model="form.Codigo"
                        hide-details
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
              <v-col cols="12" sm="2">
                    <v-btn class="primary" @click="getData()">Buscar</v-btn>
                </v-col>
            </v-row>
                <v-data-table
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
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
                 
                            <v-list-item @click="clickCrud('show', item)">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item )">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item )">
                                <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
                </v-data-table>
                

        </v-card-text>
    </v-card-subtitle>
        <v-card-actions>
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

        </v-card-actions>
    </v-card>
  </template>

  <script>
  export default {
    data: () => ({
        apiResource: '/farmacia/inventario',
        title: "INVENTARIO",
        icon: "mdi-auto-download",
        permissions: "NIF",
        form: new Form({
            idAlmacen: null,
        }),
        meta: [],
        headers: [
            { text: 'N° Inventario', value: 'numeroInventario' },
            { text: 'Almacen', value: 'idAlmacen'},
            { text: 'F.Creacion', value: 'FechaCreacion' },
            { text: 'Estado', value: 'idEstadoInventario'},
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
        ],
        items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            loadedMeta: false,
            loadingMeta: false,
    }),
    computed: {
        headersComp() {
            let headers = this.headers;
            if (this.form.idAlmacen) {
                headers = headers.filter(x => x.value != 'idAlmacen');
            }
            return headers;
        },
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

         

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.idInventario == item.idInventario)
                this.items.splice(foundIndex, 1)
                
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.idInventario == item.idInventario)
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
