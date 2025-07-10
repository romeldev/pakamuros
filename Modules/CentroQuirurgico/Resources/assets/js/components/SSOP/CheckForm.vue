<template>
  <v-dialog v-model="dialog" scrollable width="900" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
    <v-card outlined :loading="loading">
      <v-card-title>
        <v-icon left v-if="icon">{{ icon }}</v-icon>
        {{ title }}
        <v-spacer></v-spacer>
        <v-btn dark fab x-small absolute right color="error" @click="close()">
          <v-icon>mdi-close</v-icon>
        </v-btn>
      </v-card-title>
      <v-divider class="ma-0 mb-2"></v-divider>

      <v-card-text>
        <!-- Items sin sección -->
        <div v-if="itemsSinSeccion.length">
          <!-- <v-subheader class="font-weight-bold">Items sin sección</v-subheader> -->
          <v-simple-table dense>
            <thead>
              <tr>
                <th>#</th>
                <th>ITEMS</th>
                <th>RESPUESTA</th>
                <th>OBSERVACIONES</th>
              </tr>
            </thead>
            <tbody>
              <template v-for="(item, index) in itemsSinSeccion">
                <tr v-if="item" :key="'item-' + item.IdItem">
                  <td>{{ index + 1 }}</td>
                  <td>{{ item.Nombre }}</td>
                  <td class="text-center">
                    <template v-if="!item.Subitems.length">
                      <v-radio-group v-model="item.Respuesta" row mandatory>
                        <v-radio label="Sí" value="SI" dense hide-details></v-radio>
                        <v-radio label="No" value="NO" dense hide-details></v-radio>
                      </v-radio-group>
                    </template>

                  </td>
                  <td>
                    <template v-if="!item.Subitems.length">

                      <v-text-field v-model="item.Observacion" dense hide-details outlined></v-text-field>
                    </template>

                  </td>
                </tr>

                <!-- Subitems -->
                <tr v-for="(subitem, subindex) in item.Subitems" :key="'subitem-' + subitem.IdSubitems">
                  <td></td>
                  <td>- {{ subitem.Nombre }}</td>
                  <td class="text-center">
                    <v-radio-group v-model="subitem.Respuesta" row mandatory>
                      <v-radio label="Sí" value="SI" dense hide-details></v-radio>
                      <v-radio label="No" value="NO" dense hide-details></v-radio>
                    </v-radio-group>
                  </td>
                  <td>
                    <v-text-field v-model="subitem.Observacion" dense hide-details outlined></v-text-field>
                  </td>
                </tr>
              </template>
            </tbody>
          </v-simple-table>
        </div>

        <v-divider class="my-4"></v-divider>

        <!-- Items agrupados por sección -->
        <div v-for="(items, idSeccion) in itemsConSeccion" :key="idSeccion" class="mb-6">
          <!-- <v-subheader class="font-weight-bold">{{ items[0]?.NombreSeccion || ('Sección ' + idSeccion) }}</v-subheader> -->
          <div class="d-flex justify-end mb-2">
            <v-chip class="ma-2" small color="cyan" text-color="white">
              {{ items[0]?.NombreSeccion || ('Sección ' + idSeccion) }}
            </v-chip>
          </div>
          <v-simple-table dense>
            <thead>
              <tr>
                <th>#</th>
                <th>ITEMS</th>
                <th>RESPUESTA</th>
                <th>OBSERVACIONES</th>
              </tr>
            </thead>
            <tbody>
              <template v-for="(item, index) in items">
                <tr v-if="item" :key="'item-' + item.IdItem">
                  <td>{{ index + 1 }}</td>
                  <td class="nombre-item">{{ item.Nombre }}</td>
                  <td class="text-center">
                    <template v-if="!item.Subitems.length">
                      <v-radio-group v-model="item.Respuesta" row mandatory>
                        <v-radio label="Sí" value="SI" dense hide-details></v-radio>
                        <v-radio label="No" value="NO" dense hide-details></v-radio>
                      </v-radio-group>
                    </template>
                  </td>
                  <td>
                    <template v-if="!item.Subitems.length">
                      <v-text-field v-model="item.Observacion" dense hide-details outlined></v-text-field>
                    </template>
                  </td>
                </tr>
                <!-- Subitems -->
                <tr v-for="(subitem, subindex) in item.Subitems" :key="'subitem-' + subitem.IdSubitems">
                  <td></td>
                  <td class="nombre-item">- {{ subitem.Nombre }}</td>
                  <td class="text-center">
                    <v-radio-group v-model="subitem.Respuesta" row mandatory>
                      <v-radio label="Sí" value="SI" dense hide-details></v-radio>
                      <v-radio label="No" value="NO" dense hide-details></v-radio>
                    </v-radio-group>
                  </td>
                  <td>
                    <v-text-field v-model="subitem.Observacion" dense hide-details outlined></v-text-field>
                  </td>
                </tr>
              </template>
            </tbody>
          </v-simple-table>
        </div>

        <!-- <v-row justify="end" class="mt-4">
          <v-btn color="primary" @click="onSave()" :loading="saving">{{ isUpdate ? 'Actualizar' : 'Guardar' }}</v-btn>
          <v-btn color="green" v-if="isUpdate" dark @click="goReport(item)">Documento</v-btn>
        </v-row> -->
        <v-row justify="end" class="mt-4">
          <v-btn color="primary" @click="onSave()" :loading="saving">
            {{ isUpdate ? 'Actualizar' : 'Guardar' }}
          </v-btn>
          <v-btn color="green" v-if="isUpdate" class="ml-3" dark @click="goReport(item)">
            Documento
          </v-btn>
        </v-row>
      </v-card-text>

      <v-card-actions />
    </v-card>
  </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
  props: {
    itemsSinSeccion: { type: Array, default: () => [] },
    itemsConSeccion: { type: Object, default: () => ({}) },
      IdAtencion: { type: Number },
  },

  data() {
    return {
      icon: 'mdi-format-list-checks',
      title: 'HOJA DE CHECKLIST DE HISTORIA CLÍNICA',
      dialog: false,
      loading: false,
      saving: false,
      action: null,
      apiResource: '/cqx/respuesta',
      IdSolicitudSop: null,
      IdChecklist: null,
      isUpdate: false,
      IdRespuesta: null,
      item: null,
       IdAtencion: null, 
       form: new Form(),
    }
  },
    mounted() {
        this.getData()
      console.log('padre',this.atencion)

    },
        computed: {
        ...mapState({
            reporteAnestesiologo: state => state.cqx.atencion.reporteAnestesiologo,
            reporteCirujano: state => state.cqx.atencion.reporteCirujano,
            medicos: state => state.repo.maestras.medicos,
            tiposAnestesia: state => state.cqx.meta.tiposAnestesia,
            destinosPaciente: state => state.cqx.meta.destinosPaciente,
            servicios: state => state.repo.maestras.servicios,
            evoluciones: (state) => state.emergencia.atencion.evoluciones || [], // <- Asegurar que existe
            atencion: (state) => state.cqx.atencion.data,
            emerHosp: (state) => state.enfermeria.atencion.atencion.EmerHosp,
            readonly() {
                return ['delete', 'show'].includes(this.action)
            }
        }),
        loadingForm() {
            return (this.loadingMeta || this.loading);
        },
    },


  methods: {
    goReport(item) {
      console.log('Entrando a goReport:', item.RespuestaCheckList.IdRespuesta); // Línea de depuración

      if (!item || !item.RespuestaCheckList.IdRespuesta) {
        alert('Checklist no disponible');
        return;
      }

      const url = `${this.apiResource}/${item.RespuestaCheckList.IdRespuesta}/reporte`;
      console.log('Abriendo URL:', url);

      window.open(url, '_blank');
    },
    async getData() {
      try {
        
        this.loading = true
        const params = {
          IdAtencion: this.IdAtencion
        }
        // const { data } = await this.form.get(this.apiResource, { params })
         console.log('Haciendo GET con params:', params)
        const { data } = await axios.get(this.apiResource, { params })
        this.items = data.data
        this.itemsLoaded = true
      } catch (error) {
        console.error(error.message)
        this.$toast('error', error.message)
      } finally {
        this.loading = false
      }
    },




    async open({ action, item }) {
      this.dialog = false;
      this.item = item
      await this.$nextTick();
      this.action = action;
      this.IdSolicitudSop = item.SolicitudSop.IdSolicitudSop;

      console.log('item--->><', item);

      this.isUpdate = false;
      let RespuestaCheckList = item.RespuestaCheckList || null;

      if (RespuestaCheckList && Array.isArray(RespuestaCheckList.Respuesta) && RespuestaCheckList.Respuesta.length > 0) {
        this.isUpdate = true;

        try {
          const parsedRespuesta = RespuestaCheckList.Respuesta; // 🔥 Ya es array, no necesitas JSON.parse

          // 🔵 Limpiar valores actuales antes de cargar
          this.itemsSinSeccion.forEach(item => {
            item.Respuesta = '';
            item.Observacion = '';
            item.Subitems.forEach(sub => {
              sub.Respuesta = '';
              sub.Observacion = '';
            });
          });
          Object.values(this.itemsConSeccion).forEach(seccion => {
            seccion.forEach(item => {
              item.Respuesta = '';
              item.Observacion = '';
              item.Subitems.forEach(sub => {
                sub.Respuesta = '';
                sub.Observacion = '';
              });
            });
          });

          // 🔵 Cargar respuestas en el formulario
          parsedRespuesta.forEach(res => {
            if (res.IdItem) {
              let foundItem = this.itemsSinSeccion.find(i => i.IdItem === res.IdItem);
              if (!foundItem) {
                Object.values(this.itemsConSeccion).forEach(seccion => {
                  const itemInSeccion = seccion.find(i => i.IdItem === res.IdItem);
                  if (itemInSeccion) foundItem = itemInSeccion;
                });
              }
              if (foundItem) {
                foundItem.Respuesta = res.Respuesta ?? '';
                foundItem.Observacion = res.Observacion ?? '';
              }
            } else if (res.IdSubitem) {
              this.itemsSinSeccion.forEach(i => {
                const foundSubitem = i.Subitems.find(sub => sub.IdSubitems === res.IdSubitem);
                if (foundSubitem) {
                  foundSubitem.Respuesta = res.Respuesta ?? '';
                  foundSubitem.Observacion = res.Observacion ?? '';
                }
              });
              Object.values(this.itemsConSeccion).forEach(seccion => {
                seccion.forEach(i => {
                  const foundSubitem = i.Subitems.find(sub => sub.IdSubitems === res.IdSubitem);
                  if (foundSubitem) {
                    foundSubitem.Respuesta = res.Respuesta ?? '';
                    foundSubitem.Observacion = res.Observacion ?? '';
                  }
                });
              });
            }
          });

          // console.log('✅ Datos cargados en el formulario', parsedRespuesta);

        } catch (error) {
          console.error('❌ Error cargando datos del checklist:', error);
        }
      }
      this.dialog = true;
    },


    close() {
      this.dialog = false;
    },

    async onSave() {
      const resultados = [];

      // Procesar Items Sin Sección
      this.itemsSinSeccion.forEach(item => {
        resultados.push({
          IdItem: item.IdItem,
          Respuesta: item.Respuesta,
          Observacion: item.Observacion ?? '',
        });
        item.Subitems.forEach(sub => {
          resultados.push({
            IdSubitem: sub.IdSubitems,
            Respuesta: sub.Respuesta,
            Observacion: sub.Observacion ?? '',
          });
        });
      });

      // Procesar Items Con Sección
      Object.values(this.itemsConSeccion).forEach(seccionItems => {
        seccionItems.forEach(item => {
          resultados.push({
            IdItem: item.IdItem,
            Respuesta: item.Respuesta,
            Observacion: item.Observacion ?? '',
          });
          item.Subitems.forEach(sub => {
            resultados.push({
              IdSubitem: sub.IdSubitems,
              Respuesta: sub.Respuesta,
              Observacion: sub.Observacion ?? '',
            });
          });
        });
      });

      //console.log('✅ Resultados Finales:', resultados);
      try {
        this.loading = true

        const payload = {
          IdSolicitudSop: this.IdSolicitudSop,
          resultados: resultados
        };

        let method = 'post';
        let url = this.apiResource;

        this.isUpdate
        if (this.isUpdate) {
          method = 'put';
          url = `${this.apiResource}/${this.IdSolicitudSop}`;
        }

        const { data } = await axios({
          method: method,
          url: url,
          data: payload,
        });

        //  console.log('respuesta del servidor', data)
        this.$toast('success', this.isUpdate ? 'Formulario actualizado exitosamente' : 'Formulario registrado exitosamente');
        this.$emit('submited');  // Emitir el evento de que el formulario fue enviado

        this.close();
      } catch (error) {
        // console.log('error del servidor', error)
        this.$toast('error', 'Ocurrió un error al guardar');

      } finally {
        this.loading = false
      }

    },
    async onSubmit() {
      try {
        this.saving = true
        this.form.clear()

        const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
        const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdSignoVital}`
        const { data } = await this.form.submit(method, url)
        // return
        if (this.action == 'create') {
          this.$toast('success', 'Signos Vitales Registrados!')
          this.$emit('submited', { action: this.action, item: data.data, index: this.index })
        } else if (this.action == 'edit') {
          this.$toast('success', 'Signos Vitales Actualizados!')
          this.$emit('submited', { action: this.action, item: data.data, index: this.index })
        } else if (this.action == 'delete') {
          this.$toast('info', 'Signos Vitales Eliminados!')
          this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
        }

        this.$emit('submited', { item: data.data })

        this.close()
      } catch (error) {
        this.$toast('error', error.message)
      } finally {
        this.saving = false
      }
    },
  }
}
</script>

<style scoped>
.custom-ul {
  list-style-type: none;
  padding: 0;
  margin: 0;
}

.input-cell {
  width: 100% !important;
  outline: 0 !important;
}

.input-cell:focus {
  border: solid;
  border-width: 1px !important;
  border-color: #2B81D6 !important;
}

.input-invalid {
  border: solid;
  border-width: 1px !important;
  border-color: red !important;
}

.nombre-item {
  white-space: normal !important;
  word-wrap: break-word;
  max-width: 250px;
  /* Ajusta según tu diseño */
}
</style>