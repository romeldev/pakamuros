<template>
    <v-dialog v-model="dialog" width="700" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon >mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <InfoSignosVitales
                            :Temp="item?.SignosVitales?.Temp"
                            :Peso="item?.SignosVitales?.Peso"
                            :Talla="item?.SignosVitales?.Talla"
                            :Pulso="item?.SignosVitales?.Pulso"
                            :Presion="item?.SignosVitales?.Presion"
                            :Sato2="item?.SignosVitales?.Sato2"
                            :Fc="item?.SignosVitales?.Fc"
                            :Fr="item?.SignosVitales?.Fr"
                        />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- Fecha -->
                            <!-- <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha Registro"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                    disabled
                                ></v-text-field>
                            </v-col> -->
                            <!-- FechaEjecucion -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha Ejecución"
                                    v-model="form.FechaEjecucion"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaEjecucion')"
                                    :error-messages="form.errors.get('FechaEjecucion')"
                                    disabled
                                ></v-text-field>
                            </v-col>

                            <!-- Comentario -->
                            <v-col cols="12">
                                <v-textarea dense outlined rows="3"
                                    label="Comentario" :clearable="clearable"
                                    v-model="form.Comentario"
                                    hide-details="auto"
                                    :error="form.errors.has('Comentario')"
                                    :error-messages="form.errors.get('Comentario')"
                                    :readonly="readonly"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions v-if="!readonly">
                <v-btn color="error"
                    @click="onDelete()"
                    :loading="deleting"
                    :disabled="saving || (this.IdAtencion !== this.form.IdCuenta)"
                >Descartar</v-btn>
                <v-spacer></v-spacer>
                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    :disabled="deleting || (this.IdAtencion !== this.form.IdCuenta)"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        readMode: { type: Boolean, default: false },
        estados: { type: Array, default: () => []},
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-clipboard-edit-outline',
            title: 'SESIÓN',
            dialog: false,
            saving: false,
            deleting: false,
            loading: false,
            apiResource: '/rehabilitacion/sesiones-terapias',

            filtro: new Form({
                TipoTerapia: null,
                Terapia: null,
            }),

            form: new Form({
                IdSesion: null,
                Fecha: null,
                FechaEjecucion: null,
                Comentario: null,
                IdCuenta: null
            }),

            item: null,
            action: null,
        }
    },

    computed: {
        readonly() {
            return ['show', 'delete'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        async open({item, action}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.item = JSON.parse(JSON.stringify(item))
            this.form.IdSesion = this.item.IdSesion
            this.form.IdCuenta = this.item.IdCuenta
            this.form.Fecha = this.$moment(this.item.Fecha).format('YYYY-MM-DDTHH:mm')
            this.form.Comentario = this.item.Comentario

            if(action=='edit'){

                this.form.FechaEjecucion = this.item.FechaEjecucion
                    ? this.$moment(this.item.FechaEjecucion).format('YYYY-MM-DDTHH:mm')
                    : this.$moment().format('YYYY-MM-DDTHH:mm')
            }

            console.log(item, action, this.form.data(), this.IdAtencion)
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.item = null
            this.dialog = false
            this.action = null
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const { data } = await this.form.submit('PUT', `${this.apiResource}/${this.form.IdSesion}/ejecucion`)
                this.$toast('success', 'Datos guardados!')
                this.$emit('submited', {action: 'edit', item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async onDelete() {
            try {
                this.deleting = true
                this.form.clear()
                const { data } = await this.form.submit('DELETE', `${this.apiResource}/${this.form.IdSesion}/ejecucion`)
                this.$toast('success', 'Ejecucion eliminada!')
                this.$emit('submited', {action: 'edit', item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.deleting = false
            }
        },
    }
}
</script>

<style scoped>
    .text-center >>> input {
        text-align: center
    }
</style>
