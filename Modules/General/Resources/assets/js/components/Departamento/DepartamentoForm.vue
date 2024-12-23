<template>
    <v-dialog
        v-model="dialog"
        width="700"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="4" sm="3" md="3">
                        <v-text-field
                        dense outlined
                        type="number"
                        label="ID"
                        v-model="form.IdDepartamento"
                        hide-details="auto"
                        :error="form.errors.has('IdDepartamento')"
                        :error-messages="form.errors.get('IdDepartamento')"
                        :loading="loadingMeta"
                        :readonly="action !='create'"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="8" sm="9" md="9">
                        <v-text-field
                        dense outlined
                        type="text"
                        label="Descripción"
                        v-model="form.Nombre"
                        hide-details="auto"
                        :error="form.errors.has('Nombre')"
                        :error-messages="form.errors.get('Nombre')"
                        :loading="loadingMeta"
                        :readonly="readonly"
                        :clearable="clearable"
                        ></v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                color="primary"
                @click="onSubmit()"
                v-if="action == 'create'"
                :loading="saving"
                >Crear</v-btn
                >
                <v-btn
                color="success"
                @click="onSubmit()"
                v-if="action == 'edit'"
                :loading="saving"
                >Actualizar</v-btn
                >
                <v-btn
                color="error"
                @click="onSubmit()"
                v-if="action == 'delete'"
                :loading="saving"
                >Eliminar</v-btn
                >
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {
  data() {
    return {
      icon: 'mdi-domain',
      title: 'DEPARTAMENTO HOSPITAL',
      apiResource: '/common/departamentos',
      dialog: false,
      saving: false,
      loading: false,

      form: new Form({
        IdDepartamento: null,
        Nombre: null,
      }),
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
        },
        idCampo() {
            return ['delete', 'show', 'edit'].includes(this.action)
        },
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
            : (this.action == 'delete'
              ? 'DELETE'
              : 'POST')
              const url = method=='POST'
              ? `${this.apiResource}`:
              `${this.apiResource}/${this.form.IdDepartamento}`


        const { data } = await this.form.submit(method, url)

        if (this.action == 'create') {

          this.$toast('success', 'Departamento Registrado!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'edit') {
          this.$toast('success', 'Departamento Actualizado!')
          this.$emit('submited', {
            action: this.action,
            item: data.data,
            index: this.itemIndex,
          })
        } else if (this.action == 'delete') {
          this.$toast('info', 'Departamento Eliminado!');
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
