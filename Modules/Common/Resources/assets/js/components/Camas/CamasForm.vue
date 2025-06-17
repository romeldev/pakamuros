<template>
    <v-dialog
      v-model="dialog"
      width="750"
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
                <v-row>
                    <v-col cols="4" sm="2" md="2">
                        <v-text-field
                            dense outlined
                            label="Código"
                            v-model="form.Codigo"
                            hide-details="auto"
                            :error="form.errors.has('Codigo')"
                            :error-messages="form.errors.get('Codigo')"
                            :loading="loadingMeta"
                            :readonly="action != 'create'"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="8" sm="4" md="4">
                        <v-autocomplete dense outlined
                            :items="meta.tiposcama"
                            label="Tipo de Cama"
                            v-model="form.IdTiposCama"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdTiposCama')"
                            :error-messages="form.errors.get('IdTiposCama')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined
                            :items="meta.estadoscama"
                            label="Estado de Cama"
                            v-model="form.IdEstadoCama"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdEstadoCama')"
                            :error-messages="form.errors.get('IdEstadoCama')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                        <v-autocomplete dense outlined
                            :items="meta.condicionOcupacion"
                            label="Condición Ocupación"
                            v-model="form.IdCondicionOcupacion"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdCondicionOcupacion')"
                            :error-messages="form.errors.get('IdCondicionOcupacion')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="6">
                        <v-text-field
                            dense outlined
                            label="Código Físico de Cama"
                            v-model="form.CodigoFisico"
                            hide-details="auto"
                            :error="form.errors.has('CodigoFisico')"
                            :error-messages="form.errors.get('CodigoFisico')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6" md="5">
                        <v-autocomplete dense outlined
                            :items="meta.serviciosGeneral"
                            label="Tipo Servicio Prop"
                            v-model="form.IdServicioGeneral"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioGeneral')"
                            :error-messages="form.errors.get('IdServicioGeneral')"
                            :clearable="clearable"
                            :readonly="readonly"
                            @change="servicioProp"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="7">
                        <v-autocomplete dense outlined
                            :items="serviciosFiltrados"
                            label="Servicio Propietario"
                            v-model="form.IdServicioPropietario"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioPropietario')"
                            :error-messages="form.errors.get('IdServicioPropietario')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="5">
                        <v-autocomplete dense outlined
                            :items="meta.serviciosGeneral2"
                            label="Tipo Servicio Actual"
                            v-model="form.IdServicioGeneral2"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioGeneral2')"
                            :error-messages="form.errors.get('IdServicioGeneral2')"
                            :clearable="clearable"
                            :readonly="readonly"
                            @change="servicioActual"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="6" md="7">
                        <v-autocomplete dense outlined
                            :items="serviciosFiltrados2"
                            label="Servicio Actual"
                            v-model="form.IdServicioUbicacionActual"
                            hide-details="auto"
                            :loading="loadingMeta"
                            :error="form.errors.has('IdServicioUbicacionActual')"
                            :error-messages="form.errors.get('IdServicioUbicacionActual')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
                    </v-col>
                    <!-- <v-col cols="12" sm="6">
                        <v-checkbox
                            v-model="form.EsVirtual"
                            label="¿Es Cama Virtual?"
                            dense hide-details
                            class="custom-checkbox"
                            :readonly="readonly"
                            :error="form.errors.has('EsVirtual')"
                            :error-messages="form.errors.get('EsVirtual')" 
                        ></v-checkbox>
                    </v-col> -->
                    <v-col cols="12" sm="6">
                        <v-checkbox
                            v-model="form.EsAislado"
                            label="¿Es Cama Aislada?"
                            dense hide-details
                            class="custom-checkbox"
                            :readonly="readonly"
                            :error="form.errors.has('EsAislado')"
                            :error-messages="form.errors.get('EsAislado')" 
                        ></v-checkbox>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-checkbox
                    v-model="form.Estado"
                    label="Estado"
                    dense hide-details
                    class="custom-checkbox ml-2"
                    :readonly="action != 'edit'"
                    :error="form.errors.has('Estado')"
                    :error-messages="form.errors.get('Estado')" 
                ></v-checkbox>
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
                    color="success"
                    v-if="action == 'edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Actualizar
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
        icon: 'mdi-bed',
        title: 'CAMA',
        apiResource: '/common/gestioncamas',
        dialog: false,
        saving: false,
        loading: false,

        form: new Form({
            IdCama: null,
            Codigo: null,
            IdTiposCama: null,
            IdEstadoCama: 1,
            IdCondicionOcupacion: 1,
            EsVirtual: false,
            EsAislado: false,
            IdServicioPropietario: null,
            IdServicioUbicacionActual: null,
            CodigoFisico: null,
            Estado: true,

            IdServicioGeneral: null,
            IdServicioGeneral2: null,
        }),
        meta: {
            tiposcama: [],
            estadoscama: [],
            condicionOcupacion: [],

            serviciosGeneral: [],
            serviciosList: [],

            serviciosGeneral2: [],
            serviciosList2: [],
            
        },
        
        serviciosFiltrados: [],
        serviciosFiltrados2: [],
        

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
            this.form.fill(itemTemp)
            }

        },
        servicioProp() {
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.IdServicioGeneral) {
                this.serviciosFiltrados = this.meta.serviciosList.filter(sub => sub.IdServicioGeneral === this.form.IdServicioGeneral);
            } else {
                this.serviciosFiltrados = this.meta.serviciosList;  // Si no hay tipo de área, mostrar todas
            }
        },
        servicioActual() {
            // Filtrar las áreas según el tipo de área seleccionado
            if (this.form.IdServicioGeneral2) {
                this.serviciosFiltrados2 = this.meta.serviciosList2.filter(sub => sub.IdServicioGeneral2 === this.form.IdServicioGeneral2);
            } else {
                this.serviciosFiltrados2 = this.meta.serviciosList2;  // Si no hay tipo de área, mostrar todas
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
                this.serviciosFiltrados2 = this.meta.serviciosList2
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
