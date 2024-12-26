<template>
    <v-dialog
      v-model="dialog"
      width="600"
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
                    <v-col cols="12" sm="12" md="12">
                        <v-text-field
                            dense outlined
                            type="text"
                            label="Descripción"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                            :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="6" sm="8" md="8">
                        <v-select
                        dense outlined
                        :items="niveles"
                        label="Nivel Jerárquico"
                        v-model="form.Nivel"
                        hide-details="auto"
                        :error="form.errors.has('Nivel')"
                        :error-messages="form.errors.get('Nivel')"
                        :readonly="readonly"
                        :clearable="clearable"
                        ></v-select>
                    </v-col>
                    <v-col cols="6" sm="4" md="4">
                        <v-switch class="mt-0"
                            v-model="form.Estado"
                            label="Estado" clearable
                            :false-value="false"
                            :true-value="true"
                            dense inset hide-details="auto"
                            :error="form.errors.has('Estado')"
                            :error-messages="form.errors.get('Estado')"
                            :readonly="action !='edit'"
                        ></v-switch>
                    </v-col>
                </v-row>
            </v-card-text>


            <v-card-actions>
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
        icon: 'mdi-home-group',
      title: 'NIVEL DE ÁREA',
      apiResource: '/common/seguridad/tipoarea',
      dialog: false,
      saving: false,
      loading: false,

      form: new Form({
        IdTipoArea: null,
        Descripcion: null,
        Estado: true,
        Nivel: null,
      }),
      niveles: [1, 2, 3, 4, 5, 6], // Valores estáticos para el select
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

    //   if (!this.loadedMeta) this.getMeta()

        if (action !== 'create') {

            const itemTemp = JSON.parse(JSON.stringify(item))
            this.form.fill(itemTemp)
            }

        },

    close() { //puede ser closeForm
      this.form.clear()
      this.form.reset()
      this.dialog = false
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
              `${this.apiResource}/${this.form.IdTipoArea}`


        const { data } = await this.form.submit(method, url)

        if (this.action == 'create') {

          this.$toast('success', 'Tipo de Área Registrada!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'edit') {
          this.$toast('success', 'Tipo de Área Actualizada!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'delete') {
          this.$toast('info', 'Tipo de Área Eliminada!');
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
  </style>
