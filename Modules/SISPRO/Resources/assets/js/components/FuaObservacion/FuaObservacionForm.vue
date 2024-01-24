<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <v-col cols="12">
                        <v-textarea dense outlined
                            rows="5"
                            label="Descripcion"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <div style="width: 200px">
                    <v-text-field dense outlined
                        type="datetime-local"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        disabled
                    ></v-text-field>
                </div>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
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
    props: {
        IdFua: { type: Number},
    },
    data() {
        return {
            icon: 'mdi-table',
            title: 'Observacion FUA',
            apiResource: '/sis/fuas-observaciones',
            dialog: false,
            saving: false,
            loading: false,
            action: null,

            form: new Form({
                IdObservacion: null,
                IdFua: null,
                IdUsuario: null,
                Fecha: this.$moment().format('YYYY-MM-DD HH:mm'),
                Tipo: null,
                Descripcion: null,
            }),

            meta: {
                tiposObservacion: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    methods: {
        async open({action, item}) {
            this.dialog = true
            this.action = action

            // if(!this.loadedMeta) await this.getMeta()

            if(action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item));
                this.form.fill(itemTmp)
            }else {
                this.form.IdFua = this.IdFua
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFuaObservacionForm',
                }
                const {data} = await this.form.get('/sis/common', {params})
                this.meta = data.data
                this.loadedMeta = true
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

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdObservacion}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Observación registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Observación actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Observación eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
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

</style>