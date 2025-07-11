<template>
    <v-dialog
      v-model="dialog"
      width="850"
      scrollable
      persistent
      :fullscreen="$vuetify.breakpoint.xsOnly"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" class="mt-2 mb-2">
                        <v-card>
                            <v-card-subtitle class="d-flex py-2">
                                <v-icon left :size="20">mdi-bed</v-icon>
                                DATOS DE LA CAMA {{ this.form.CodigoFisico }}
                            </v-card-subtitle>
                            <v-divider class="ma-0"></v-divider>
                            <v-card-text>
                                <v-data-table
                                    :headers="headers"
                                    :items="[form]"
                                    hide-default-footer
                                    disable-pagination
                                    disable-sort dense
                                    class="elevation-2 rounded"
                                >
                                </v-data-table>
                            </v-card-text>
                        </v-card>
                    </v-col>
                    <v-col cols="12" sm="5" md="5">
                        <v-autocomplete dense outlined
                            :items="meta.serviciosGeneral"
                            label="Tipo Servicio Nuevo"
                            v-model="form.IdServicioGeneral"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioGeneral')"
                            :error-messages="form.errors.get('IdServicioGeneral')"
                            :clearable="clearable"
                            :readonly="readonly"
                            @change="servicioNuevo"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="7" md="7">
                        <v-autocomplete dense outlined
                            :items="serviciosFiltrados"
                            label="Nueva Ubicación"
                            v-model="form.IdServicioNuevo"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioNuevo')"
                            :error-messages="form.errors.get('IdServicioNuevo')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <!-- <v-checkbox
                    v-model="form.EsVirtual"
                    label="¿Es Cama Virtual?"
                    dense hide-details
                    class="custom-checkbox"
                    readonly
                    :error="form.errors.has('EsVirtual')"
                    :error-messages="form.errors.get('EsVirtual')" 
                ></v-checkbox> -->
                <v-spacer></v-spacer>
                <v-btn
                    color="primary"
                    v-if="action == 'create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Crear
                </v-btn>
                <v-btn
                    color="warning"
                    v-if="action == 'edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    <v-icon>mdi-swap-horizontal-bold</v-icon>Realizar Préstamo
                </v-btn>
                <v-btn
                    color="error"
                    v-if="action == 'delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
  data() {
    return {
        icon: 'mdi-bed-clock',
        title: 'PRESTAR CAMA',
        apiResource: '/common/camasprestamo',
        dialog: false,
        saving: false,
        loading: false,

        form: new Form({
            IdCama: null,
            Codigo: null,
            IdTiposCama: null,
            IdEstadoCama: null,
            IdCondicionOcupacion: null,
            EsVirtual: false,
            IdServicioPropietario: null,
            IdServicioUbicacionActual: null,
            
            CodigoFisico: null,
            Estado: true,
            ServActual: null,
            ServProp: null,
            TipoCama: null,
            EstadoCama: null,

            IdServicioGeneral: null,
            IdServicioNuevo: null,
        }),
        meta: {
            serviciosGeneral: [],
            serviciosList: [],  
        },
        headers: [
            { text: 'ID Cama', value: 'IdCama', align: 'center' },
            { text: 'Código', value: 'Codigo', align: 'center' },
            { text: 'Código Físico', value: 'CodigoFisico', align: 'center' },
            { text: 'Servicio Propietario', value: 'ServProp', align: 'center' },
            { text: 'Servicio Actual', value: 'ServActual', align: 'center' },
            { text: 'Tipo de Cama', value: 'TipoCama', align: 'center' },
            // { text: 'Estado Cama', value: 'EstadoCama', align: 'center' },
        ],
        
        serviciosFiltrados: [],

        action: null,
        loadingMeta: false,
        loadedMeta: false,

    };
  },


  computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        }
    },

  methods: {
    async open({ action, item = null }) {
      this.form.clear()
      this.form.reset()
      this.dialog = true
      this.action = action

        if (!this.loadedMeta) this.getMeta()

        if (action !== 'create') {

            const itemTemp = JSON.parse(JSON.stringify(item))
            itemTemp.IdServicioGeneral = null;
            this.form.fill(itemTemp)
            }

        },
        servicioNuevo() {
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.IdServicioGeneral) {
                this.serviciosFiltrados = this.meta.serviciosList.filter(sub => sub.IdServicioGeneral === this.form.IdServicioGeneral);
            } else {
                this.serviciosFiltrados = this.meta.serviciosList;  // Si no hay tipo de área, mostrar todas
            }
        },

    close() { //puede ser closeForm
      this.form.clear()
      this.form.reset()
      this.dialog = false
    },
    async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaCamasForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.serviciosFiltrados = this.meta.serviciosList
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },
    async onSubmit() {
      try {
        this.saving = true
        this.form.clear()

        const method =
          this.action == 'edit'
            ? 'PUT'
            :  this.action == 'delete'
            ? 'DELETE'
            : 'POST';
          const url =
            method=='POST'
              ? `${this.apiResource}`:
              `${this.apiResource}/${this.form.IdCama}`


        const { data } = await this.form.submit(method, url)

        if (this.action == 'create') {

          this.$toast('success', 'Cama Registrada!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'edit') {
          this.$toast('success', 'Cama Actualizada!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'delete') {
          this.$toast('info', 'Cama Eliminada!');
          this.$emit('submited', {
            action: this.action,
            item: this.form.data(),
            index: this.itemIndex
          })
        }

        this.close() // Asegúrate de cerrar el formulario después de la operación exitosa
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
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
</style>
