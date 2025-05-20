<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <!-- <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b> -->
                <div width="120">
                    <v-text-field dense rounded small
                        type="tel" outlined clearable
                        label="N° Receta"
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
                <!-- {{ this.IdAtencion }} -->
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
<v-card-text class="px-0 py-0" v-if="items.length > 0">
  <v-data-table
    dense
    :headers="headers"
    :items="gruposDiagnosticos"
    disable-sort
    :items-per-page="5"
    :loading="loading"
    show-expand
    item-key="IdDiagnostico"
    :expanded.sync="expanded"
    class="elevation-0"
  >
    <!-- Columna del diagnóstico (agrupador) -->
    <template v-slot:[`item.Dx`]="{ item }">
      <div class="d-flex align-center">
        <v-chip small outlined rounded class="mr-2">{{ item.Dx }}</v-chip>
        <span>{{ item.NombreDx }}</span>
      </div>
    </template>

    <!-- Acciones solo para la fila principal -->
    <template v-slot:[`item.actions`]="{ item }">
      <v-btn 
        :disabled="readonly" 
        icon small 
        @click="onSubmit(item)" 
        title="Seleccionar diagnóstico"
      >
        <v-icon>mdi-hand-pointing-right</v-icon>
      </v-btn>
    </template>

    <!-- Área expandida con los detalles -->
    <template v-slot:expanded-item="{ headers, item }">
      <td :colspan="headers.length" class="pa-2 grey lighten-4">
        <div v-for="(detalle, index) in item.detalles" :key="index" class="mb-2">
          <div class="d-flex justify-space-between align-center">
            <div>
              {{ detalle.Nombre }}
              <!-- <div v-if="detalle.Indicacion" class="text-caption grey--text">
                {{ detalle.Indicacion }}
              </div> -->
            </div>
          </div>
          <v-divider v-if="index < item.detalles.length - 1" class="my-1"></v-divider>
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
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'RECETAS',
            loading: false,

            form: new Form({
                IdReceta: null,
                IdAtencion: this.IdAtencion,
                IdDiagnostico: null,
                IdSubclasificacionDx: 103,
            }),
            items: [],
            recetaInfo: null,
            expanded: []  // Para controlar qué filas están expandidas
        }
    },

    computed: {

headers() {
    return [
      { text: 'Diagnóstico', value: 'Dx', width: '70%' },
      { text: 'Acciones', value: 'actions', width: '30%', align: 'center', sortable: false }
    ];
  },
  
  gruposDiagnosticos() {
    const grupos = {};
    
    // Agrupar items por Dx
    this.items.forEach(item => {
      if (!grupos[item.Dx]) {
        grupos[item.Dx] = {
          ...item,          // Copia todas las propiedades del primer item
          detalles: []      // Array para los items agrupados
        };
      }
      grupos[item.Dx].detalles.push(item);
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
                this.loading = true
                const params = {
                    IdReceta: this.form.IdReceta,
                }
                const {data} = await this.form.get('/topico/receta-topico', {params})
                if (data.data && data.data.length > 0) {
                    this.recetaInfo = data.data[0];  // Info principal
                    this.items = data.data[0].Detalles.map(item => ({
                        ...item,
                        // Formatear el nombre si es necesario
                        // Nombre: `${item.IdItem.toString().padStart(5, '0')} - ${item.Nombre.trim()}`
                    }));
                    } else {
                    this.recetaInfo = null;
                    this.items = [];
                    }
                // this.$emit('update:diagnosticos', this.items)
            } catch (error) {
                this.$toast('error', 'No se encontró la Receta')
            } finally {
                this.loading = false
            }
        },

        async onSubmit(item) {
            try {
                this.loading = true;
                
                const saveDiagnostico = {
                    IdAtencion: this.IdAtencion,
                    IdDiagnostico: item.IdDiagnostico,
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
