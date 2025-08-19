<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
                <v-btn class="mr-1"
                    color="success" small
                    :loading="loading"
                    :disabled="loading"
                    @click="generarCorte"
                >   <v-icon small left>mdi-content-cut</v-icon>
                    Generar Corte
                    <template v-slot:loader>
                        <span class="custom-loader">
                            <v-icon light>mdi-cached</v-icon>
                        </span>
                    </template>
                </v-btn>
            <CamaHistorial @filtro="handleServiceFilter" ref="CamaHistorial"/>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- <v-col cols="10" sm="6" md="3">
                    <v-text-field dense outlined
                        label="Código"
                        v-model="form.Codigo"
                        hide-details clearable
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col> -->
                <v-col cols="12" sm="6" md="4" lg="3">
                    <v-autocomplete dense outlined
                        :items="meta.servicios"
                        label="Servicio Propietario de Cama"
                        v-model="form.IdServicioPropietario"
                        hide-details="auto"
                        :loading="loadingMeta"
                        :error="form.errors.has('IdServicioPropietario')"
                        :error-messages="form.errors.get('IdServicioPropietario')"
                        clearable
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="4" lg="3">
                    <v-autocomplete dense outlined
                        :items="meta.servicios"
                        label="Servicio Actual de Cama"
                        v-model="form.IdServicioUbicacionActual"
                        hide-details="auto"
                        :loading="loadingMeta"
                        :error="form.errors.has('IdServicioUbicacionActual')"
                        :error-messages="form.errors.get('IdServicioUbicacionActual')"
                        clearable
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="4" lg="2">
                    <v-autocomplete dense outlined
                        :items="meta.estados"
                        label="Estado Cama"
                        v-model="form.IdEstadoCama"
                        hide-details="auto"
                        :loading="loadingMeta"
                        :error="form.errors.has('IdEstadoCama')"
                        :error-messages="form.errors.get('IdEstadoCama')"
                        clearable
                    ></v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="4" lg="2">
                    <v-autocomplete dense outlined
                        :items="meta.tiposcamas"
                        label="Tipo de Cama"
                        v-model="form.IdTiposCama"
                        hide-details="auto"
                        :loading="loadingMeta"
                        :error="form.errors.has('IdTiposCama')"
                        :error-messages="form.errors.get('IdTiposCama')"
                        clearable
                    ></v-autocomplete>
                </v-col>
                <v-col cols="auto">
                    <v-checkbox dense outlined class="custom-checkbox"
                        label="Prestadas"
                        :true-value="1"
                        :false-value="0"
                        v-model="form.EsPrestamo"
                        hide-details="auto"
                        :error="form.errors.has('EsPrestamo')"
                        :error-messages="form.errors.get('EsPrestamo')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="auto">
                    <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mt-2 mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        class="elevation-2 rounded"
                        disable-sort
                        disable-pagination
                        disable-filtering
                        hide-default-footer
                        :loading="loading">

                        <template v-slot:[`item.EstadoCama`]="{ item }" >
                            <!-- <v-icon small v-if="item.Estado" color="success">mdi-check</v-icon>
                            <v-icon small v-else color="error">mdi-cancel</v-icon> -->
                            <v-chip rounded :color="setColorEstado(item)" dark small>
                              {{ (item.EstadoCama)}}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.TipoCama`]="{ item }">
                        <v-tooltip top>
                            <template v-slot:activator="{ on, attrs }">
                            <v-chip rounded color="primary" dark small 
                                @click.stop="camaHistorialModal.open(item)"
                                v-bind="attrs"
                                v-on="on"
                            >
                                <v-icon small left>mdi-history</v-icon>
                                {{ item.TipoCama }}
                            </v-chip>
                            </template>
                            <span>Historial de Movimientos</span>
                        </v-tooltip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                                <v-menu offset-y>
                                    <template v-slot:activator="{ on, attrs }">
                                        <v-btn icon small
                                            v-bind="attrs"
                                            v-on="on"
                                        >
                                            <v-icon small>mdi-cog</v-icon>
                                        </v-btn>
                                    </template>

                                    <v-list dense>
                                        <v-list-item @click="clickCrud('show', item, index)">
                                            <v-icon small left>mdi-eye</v-icon>
                                            <v-list-item-title>Ver</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item v-if="item.IdServicioPropietario == item.IdServicioUbicacionActual && item.IdEstadoCama != 3" @click="clickCrud('edit', item, index)">
                                            <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                            <v-list-item-title class="success--text">Editar</v-list-item-title>
                                        </v-list-item>
                                        <v-list-item v-if="item.IdServicioPropietario == item.IdServicioUbicacionActual && item.IdEstadoCama != 3" @click="clickCrud('delete', item, index)">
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
        <cama-historial-modal ref="camaHistorialModal" />
    </v-card>
</template>

<script>
import CamaHistorial from './CamaHistorial.vue'
import CamaHistorialModal from './HistorialMovimientos.vue'
export default {
    components: {
        CamaHistorial,
        CamaHistorialModal
    },
    data() {
        return {
            icon: 'mdi-bed',
            title: 'ADMINISTRACIÓN DE CAMAS',
            apiResource: '/common/gestioncamas', //referencia a mi Routes/web.php
            loading: false,
            headers: [
                { text: 'ID', value: 'IdCama', width: 80, align: 'center' },
                { text: 'Numeración', value: 'Codigo', align: 'center' },
                { text: 'Paciente', value: 'pacienteCama' },
                { text: 'Tipo Cama', value: 'TipoCama', align: 'center' },
                { text: 'Servicio Origen', value: 'ServProp' },
                { text: 'Estado Cama', value: 'EstadoCama', align: 'center' },
                { text: 'Servicio Actual', value: 'ServActual' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
            form: new Form({
                IdCama: null,
                IdServicioPropietario: null,
                IdServicioUbicacionActual: null,
                IdEstadoCama: null,
                IdTiposCama: null,
                EsPrestamo: null,
            }),
            items: [],
            meta: {
                servicios: [],
                estados: [],
                tiposcamas: [],                
            },
                itemsPerPage: 10,
                pageCount: 0,
                page: 1,

            loadedMeta: false,
            loadingMeta: false,
        };
    },
    mounted() {
        this.getData()
        this.getMeta();
        this.camaHistorialModal = this.$refs.camaHistorialModal
    },

    methods: {
        clickCrud(action = 'create', item = null) {
          this.$emit('click:crud', { action, item })
        },
        async generarCorte() {
            this.loading = true;
            try {
                const response = await axios.post('/common/gestioncamas/generarCorte');
                this.$toast('success', response.data.message || 'Corte generado con éxito');
            } catch (error) {
                const errorMessage = error.response?.data?.message || 'Error al generar el corte';
                this.$toast.error(errorMessage);
            } finally {
                this.loading = false;
            }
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
         async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaServiciosList',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },
        handleServiceFilter(serviceId) {
      // Aplicar filtro a tu listado principal
      this.filters.IdServicioPropietario = serviceId;
      this.getData();
    },
      setColorEstado(item)
        {
            if(item.Estado) {
                switch (item.IdEstadoCama)
                {
                    case 1: return 'green';
                    case 2: return 'light-blue lighten-1';
                    case 3: return 'red';
                    case 4: return 'grey lighten-1';
                    case 5: return 'grey lighten-1';
                }
            }
            return '';
        },

    updateItem({ action, item }) {
      if (action === 'create') {
        this.items.unshift(item)
      } else if (action === 'delete') {
        const foundIndex = this.items.findIndex(x => x.IdCama === item.IdCama)
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1)
        // }
      } else if (action === 'edit') {
        const foundIndex = this.items.findIndex(x => x.IdCama === item.IdCama);
        // if (foundIndex !== -1) {
          this.items.splice(foundIndex, 1, item);
      }
    },

    } //revisado
  };
</script>
<style scoped>
    .custom-loader {
        animation: loader 1s infinite linear;
    }
    @keyframes loader {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
        .custom-checkbox >>> .v-label {
        /* padding-bottom: 0 !important; */

        margin-bottom: 0px !important;
    }
</style>