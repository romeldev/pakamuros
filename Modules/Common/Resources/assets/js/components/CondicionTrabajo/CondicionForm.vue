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
                <v-col cols="8" md="9">
                    <v-text-field
                    dense outlined
                    :clearable="clearable"
                    type="text"
                    label="Descripcion"
                    v-model="form.Descripcion"
                    hide-details="auto"
                    :error="form.errors.has('Descripcion')"
                    :error-messages="form.errors.get('Descripcion')"
                    :loading="loadingMeta"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- <v-col cols="8" md="6">
                    <v-text-field
                    dense
                    outlined
                    type="text"
                    label="Condición HIS"
                    v-model="form.IdCondicionHis"
                    hide-details="auto" clearable
                    :error="form.errors.has('IdCondicionHis')"
                    :error-messages="form.errors.get('IdCondicionHis')"
                    :loading="loadingMeta"
                    :readonly="readonly"
                    ></v-text-field>
                </v-col> -->
                <v-col cols="4" md="3">
                    <v-switch
                        class="mt-1 custom-checkbox"
                        label="Estado" dense inset
                        v-model="form.Estado"
                        hide-details="auto"
                        color="indigo"
                        :error="form.errors.has('Estado')"
                        :error-messages="form.errors.get('Estado')"
                        :readonly="action !='edit'"
                    ></v-switch>
                </v-col>

                <v-col cols="12" md="12">
                    <v-autocomplete
                    dense outlined
                    :clearable="clearable"
                    label="Condición Laboral His"
                    v-model="form.IdCondicionHis"
                    :items="meta.CondicionesHis"
                    hide-details="auto"
                    :error="form.errors.has('IdCondicionHis')"
                    :error-messages="form.errors.get('IdCondicionHis')"
                    :loading="loadingMeta"
                    :readonly="readonly"
                    ></v-autocomplete>
                </v-col>
                <!-- IdRegimenLaboral -->
                <v-col cols="12" sm="12" md="12">
                        <v-autocomplete dense outlined
                            :items="meta.TipoRegimen"
                            label="Tipo de Régimen Laboral"
                            v-model="form.IdRegimenLaboral"
                            hide-details="auto"
                            :error="form.errors.has('IdRegimenLaboral')"
                            :error-messages="form.errors.get('IdRegimenLaboral')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-autocomplete>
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
            icon: 'mdi-account-tie',
        title: 'CONDICIÓN LABORAL',
        apiResource: '/common/condiciontrabajo',
        dialog: false,
        saving: false,
        loading: false,

        form: new Form({
            IdCondicionTrabajo: null,
            Descripcion: null,
            // IdCondicionHis: null,
            Estado: true,
            IdRegimenLaboral: null,
            IdCondicionHis: null,
        }),
        action: null,
        meta: {
                TipoRegimen: [],
                CondicionesHis: [],
                },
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

        close() { //puede ser closeForm
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaTipoRegimenForm',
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
                    `${this.apiResource}/${this.form.IdCondicionTrabajo}`


                const { data } = await this.form.submit(method, url)

                if (this.action == 'create') {

                    this.$toast('success', 'Condición de Trabajo Registrado!')
                    this.$emit('submited', {
                        action: this.action,
                        item: data.data,
                        index: this.itemIndex,
                })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Condición de Trabajo Actualizado!')
                    this.$emit('submited', {
                        action: this.action,
                        item: data.data,
                        index: this.itemIndex,
                })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Condición de Trabajo Eliminado!');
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
