<template>
    <v-dialog
        v-model="dialog"
        scrollable
        width="700"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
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
                    <!-- IdEspecialidad -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Código"
                            v-model="form.IdEspecialidad"
                            hide-details="auto"
                            :error="form.errors.has('IdEspecialidad')"
                            :error-messages="form.errors.get('IdEspecialidad')"
                            :loading="loadingMeta"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoSis -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Codigo (SIS)"
                            v-model="form.CodigoSis"
                            hide-details="auto"
                            :error="form.errors.has('CodigoSis')"
                            :error-messages="form.errors.get('CodigoSis')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- CodigoRefcon -->
                    <v-col cols="12" sm="4">
                        <v-text-field dense outlined
                            label="Codigo (REFCON)"
                            v-model="form.CodigoRefcon"
                            hide-details="auto"
                            :error="form.errors.has('CodigoRefcon')"
                            :error-messages="form.errors.get('CodigoRefcon')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- Descripcion -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            label="Descripcion"
                            v-model="form.Descripcion"
                            hide-details="auto"
                            :error="form.errors.has('Descripcion')"
                            :error-messages="form.errors.get('Descripcion')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                    <!-- IdColegio -->
                    <v-col cols="12">
                        <v-select dense outlined clearable
                            :items="meta.colegios"
                            label="Colegio"
                            v-model="form.IdColegio"
                            hide-details="auto"
                            :error="form.errors.has('IdColegio')"
                            :error-messages="form.errors.get('IdColegio')"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                    <!-- EsMedica -->
                    <v-col cols="12">
                        <v-checkbox dense outlined
                            label="Es Médica"
                            v-model="form.EsMedica"
                            hide-details="auto"
                            :error="form.errors.has('EsMedica')"
                            :error-messages="form.errors.get('EsMedica')"
                            :readonly="readonly"
                        ></v-checkbox>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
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
    data() {
        return {
            tab: 0,
            icon: 'mdi-table',
            title: 'CATALOGO DE ESPECIALIDAD',
            apiResource: '/common/catalogo-especialidades',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdEspecialidad: null,
                IdColegio: null,
                Descripcion: null,
                CodigoSis: null,
                CodigoRefcon: null,
                EsMedica: true,
            }),

            action: null,

            meta: {
                colegios: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        readonly() {
            return ['delelte', 'show'].includes(this.action)
        }
    },

    methods: {

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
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
                    service: 'getMetaCatalogoEspecialidadForm',
                }
                const {data} = await this.form.get('/common', {params})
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
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdEspecialidad}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Especialidad registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Especialidad actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Especialidad eliminada!')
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
