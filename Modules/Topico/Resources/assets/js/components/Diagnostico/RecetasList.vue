<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <!-- <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b> -->
                <div width="120">
                    <v-text-field dense rounded small
                        type="tel" outlined clearable
                        label="DNI | N° Receta"
                        v-model="form.IdReceta"
                        hide-details="auto"
                        :loading="loading"
                        :error="form.errors.has('IdReceta')"
                        :error-messages="form.errors.get('IdReceta')"
                        append-icon="mdi-magnify"
                        @click:append="buscarReceta()"
                        @keyup.enter="buscarReceta()"
                        autofocus class="elevation-2 ml-1"
                    ></v-text-field>
                </div>
                <!-- {{ this.IdAtencion }}  {{ paciente.NumeroHistoria }}-->
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="px-0 py-0" v-if="items.length > 0">
              <v-data-table
                dense
                :headers="headers"
                :items="gruposRecetas"
                disable-sort
                :items-per-page="5"
                :loading="loading"
                show-expand
                item-key="uniqueKey"
                :expanded.sync="expanded"
                class="elevation-0"
              >
                <!-- Columna del diagnóstico (agrupador) -->
                <template v-slot:[`item.Dx`]="{ item }">
                  <div class="d-flex align-center">
                    <v-chip small outlined rounded class="mr-2">{{ item.IdReceta }}</v-chip>
                    <span>{{ item.Fecha }} - {{ item.PuntoCarga }}</span>
                  </div>
                </template>

                <!-- Acciones solo para la fila principal -->
                <!-- <template v-slot:[`item.actions`]="{ item }">
                  <v-btn 
                    :disabled="readonly" 
                    icon small 
                    @click="onSubmit(item)" 
                    title="Seleccionar diagnóstico"
                  >
                    <v-icon>mdi-hand-pointing-right</v-icon>
                  </v-btn>
                </template> -->

                <!-- Área expandida con los detalles -->
                <template v-slot:expanded-item="{ headers, item }">
                  <td :colspan="headers.length" class="pa-2 grey lighten-4">
                    <div v-for="(detalle, idx) in item.detalles" :key="`detail-${idx}`">
                      <div class="d-flex justify-space-between">
                        <div class="flex-grow-1">
                          <div class="d-flex align-center">
                            <span>{{ detalle.Nombre }}</span>
                          </div>
                          <div class="d-flex align-center mt-1">
                            <v-chip outlined dense x-small color="primary" class="mr-1">
                              {{ detalle.Dx }}
                            </v-chip>
                            <span class="text-caption grey--text text--darken-1">
                              {{ detalle.NombreDx }}
                            </span>
                          </div>
                          <!-- Opcional: Descomenta si necesitas mostrar precio/cantidad -->
                          <!-- <div class="text-caption mt-1">
                            <span class="mr-2">Cantidad: {{ detalle.Cantidad }}</span>
                            <span>Precio: S/ {{ detalle.Precio?.toFixed(2) }}</span>
                          </div> -->
                        </div>
                        
                        <!-- Botón de acción (derecha) -->
                        <div>
                          <v-btn 
                            :disabled="readonly" 
                            icon small 
                            color="primary"
                            @click.stop="onSubmit(detalle)" 
                            title="Seleccionar diagnóstico"
                            class="elevation-0"
                          >
                            <v-icon>mdi-hand-pointing-right</v-icon>
                          </v-btn>
                        </div>
                      </div>
                      <v-divider v-if="idx < item.detalles.length - 1" class="my-1"></v-divider>
                    </div>
                  </td>
                </template>
              </v-data-table>
            </v-card-text>
        </v-card>
    </div>
</template>

<script>
import { EventBus } from '../../Eventos/eventBus.js';
export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        IdClasificacionDx: { type: Number },
        paciente: {
            type: Object,
        },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'RECETAS',
            loading: false,

            form: new Form({
                IdReceta: this.paciente.NumeroHistoria,
                IdAtencion: this.IdAtencion,
                IdDiagnostico: null,
                IdSubclasificacionDx: 103,
            }),
            items: [],
            recetaInfo: null,
            expanded: [],  // Para controlar qué filas están expandidas

            headers: [
                  { text: 'N° Receta', value: 'IdReceta', width: '30%', align: 'center'  },
                  { text: 'Fecha Receta', value: 'Fecha', width: '55%', align: 'center'  },
                  { text: '', value: 'actions', width: '15%', align: 'center' }
                ]
        }
    },

    computed: {
      gruposRecetas() {
        const grupos = {};
        
        // Ordenar las recetas por IdReceta descendente
        const recetasOrdenadas = [...this.items]
          .sort((a, b) => b.IdReceta - a.IdReceta);

        // Agrupar manteniendo la estructura receta -> detalles
        recetasOrdenadas.forEach((receta, idx) => {
          const key = receta.IdReceta || 'sin-receta';
          
          if (!grupos[key]) {
            grupos[key] = {
              ...receta,
              detalles: receta.Detalles || [], // Mantener los detalles originales
              uniqueKey: `receta-${key}-${idx}`,
            };
          }
        });
        
        return Object.values(grupos);
      }
    },

    mounted() {
        // this.buscarReceta();
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item})
        },

        async buscarReceta() {
          try {
            this.loading = true;
            this.expanded = [];
            const params = { IdReceta: this.form.IdReceta };
            const { data } = await this.form.get('/topico/receta-topico', { params });
            
            if (data.data && data.data.length > 0) {
              // Mantener la estructura original de recetas con sus detalles
              this.items = data.data.map(receta => ({
                ...receta,
                Detalles: receta.Detalles || [] // Asegurar array de detalles
              }));
              
              this.recetaInfo = data.data[0];
            } else {
              this.items = [];
              this.recetaInfo = null;
            }
          } catch (error) {
            this.$toast('error', 'No se encontró la Receta');
          } finally {
            this.loading = false;
          }
        },

        async onSubmit(detalle) {
            try {
                this.loading = true;
                
                const saveDiagnostico = {
                    IdAtencion: this.IdAtencion,
                    IdDiagnostico: detalle.IdDiagnostico,
                    IdSubClasificacionDx: 103,
                    IdClasificacionDx: this.IdClasificacionDx,
                };

                const response = await axios.post('/topico/diagnostico-guardar', saveDiagnostico);
                
                this.$toast('success', 'Diagnóstico guardado correctamente');
                EventBus.$emit('diagnostico-guardado');
                this.$emit('diagnostico-guardado', response.data);
                
            } catch (error) {
                if (error.response && error.response.status === 422) {
                    // Mostrar errores de validación
                    const errors = error.response.data.errors;
                    for (const field in errors) {
                        errors[field].forEach(message => {
                            this.$toast('error', message);
                        });
                    }
                } else {
                    this.$toast('error', 'Error al guardar el diagnóstico: ' + 
                        (error.response?.data?.message || error.message));
                }
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>

<style scoped>
</style>
