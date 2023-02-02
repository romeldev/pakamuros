<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                Evo: {{ form.IdEvolucion }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdDietaTipoRacion -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.dietaTipoRaciones"
                            label="Tipo Racion"
                            v-model="form.IdDietaTipoRacion"
                            hide-details="auto"
                            :error="form.errors.has('IdDietaTipoRacion')"
                            :error-messages="form.errors.get('IdDietaTipoRacion')"
                        ></v-select>
                    </v-col>

                    <!-- IdDietaConsistencia -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="meta.dietaConsistencias"
                            label="Consistencia"
                            v-model="form.IdDietaConsistencia"
                            hide-details="auto"
                            :error="form.errors.has('IdDietaConsistencia')"
                            :error-messages="form.errors.get('IdDietaConsistencia')"
                            @change="changeDietaConsistencia()"
                        ></v-select>
                    </v-col>

                    <!-- IdDietaTipo1 -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="_dietaTipos1"
                            :label="`Tipo 1 ${form.IdDietaTipo1?? ''}`"
                            v-model="form.IdDietaTipo1"
                            hide-details="auto"
                            :error="form.errors.has('IdDietaTipo1')"
                            :error-messages="form.errors.get('IdDietaTipo1')"
                            @change="changeDietaTipo1()"
                        ></v-select>
                    </v-col>

                    <!-- IdDietaTipo2 -->
                    <v-col cols="12" sm="6">
                        <v-select dense
                            :items="_dietaTipos2"
                            :label="`Tipo 2 ${form.IdDietaTipo2?? ''}`"
                            v-model="form.IdDietaTipo2"
                            hide-details="auto"
                            :error="form.errors.has('IdDietaTipo2')"
                            :error-messages="form.errors.get('IdDietaTipo2')"
                        ></v-select>
                    </v-col>

                    <!-- VolToma -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            label="Vol/Toma"
                            v-model="form.VolToma"
                            hide-details="auto"
                            :error="form.errors.has('VolToma')"
                            :error-messages="form.errors.get('VolToma')"
                        ></v-text-field>
                    </v-col>

                    <!-- ProtToma -->
                    <v-col cols="12" sm="6">
                        <v-text-field dense
                            type="numeric"
                            label="Prot/Toma"
                            v-model="form.ProtToma"
                            hide-details="auto"
                            :error="form.errors.has('ProtToma')"
                            :error-messages="form.errors.get('ProtToma')"
                            suffix="g"
                        ></v-text-field>
                    </v-col>

                    <!-- ObservacionDieta -->
                    <v-col cols="12" sm="12">
                        <v-textarea dense rows="2"
                            label="ObservacionDieta"
                            v-model="form.ObservacionDieta"
                            hide-details="auto"
                            :error="form.errors.has('ObservacionDieta')"
                            :error-messages="form.errors.get('ObservacionDieta')"
                        ></v-textarea>
                    </v-col>

                    <!-- ObservacionMenu -->
                    <v-col cols="12" sm="12">
                        <v-textarea dense rows="2"
                            label="ObservacionMenu"
                            v-model="form.ObservacionMenu"
                            hide-details="auto"
                            :error="form.errors.has('ObservacionMenu')"
                            :error-messages="form.errors.get('ObservacionMenu')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>

        </v-card>

    </v-dialog>
</template>

<script>

export default {
    props: {
        IdEvolucion: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-food',
            title: 'DIETA',
            dialog: false,
            saving: false,
            form: new Form({
                IdEvolucion: this.IdEvolucion,
                IdEvolucionDieta: null,
                IdDietaTipoRacion: null,
                IdDietaConsistencia: null,
                IdDietaTipo1: null,
                IdDietaTipo2: null,
                VolToma: null,
                ProtToma: null,
                ObservacionDieta: null,
                ObservacionMenu: null,
            }),

            action: null,
            index: null,

            meta: {
                dietaTipoRaciones: [],
                dietaConsistencias: [],
                dietaTipos1: [],
                dietaTipos2: [],
            },

            loadingMeta: false,
            loadedMeta: false,
        }
    },

    computed: {
        _dietaTipos1() {
            return this.meta.dietaTipos1.filter(tipo => tipo.IdDietaConsistencia == this.form.IdDietaConsistencia)
        },
        _dietaTipos2() {
            return this.meta.dietaTipos2.filter(tipo => tipo.IdDietaTipo1 == this.form.IdDietaTipo1)
        },
    },

    methods: {

        changeDietaConsistencia() {
            this.form.IdDietaTipo1 = null
            this.form.IdDietaTipo2 = null
        },

        changeDietaTipo1() {
            this.form.IdDietaTipo2 = null
        },

        openForm({action, item=null, index=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            if(!this.loadedMeta) this.getMeta()

            if(action=='edit' || action=='delete'){
                this.form.fill(JSON.parse(JSON.stringify(item)))
            }else if(action=='clone') {
                this.action = 'create'
                this.form.fill(JSON.parse(JSON.stringify(item)))
                this.form.IdEvolucionDieta = null
                console.log('clone', this.form.data())
            }else {
                this.form.IdEvolucion = item.IdEvolucion
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.item = null
            this.index = null
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaEvolucionDietaForm' }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/evolucion-dietas`: `/emergencia/evolucion-dietas/${this.form.IdEvolucionDieta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>
