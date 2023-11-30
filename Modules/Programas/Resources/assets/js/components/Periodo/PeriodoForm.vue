<template>
    <v-dialog
        v-model="dialog"
        scrollable width="500"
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
            <v-card-text class="pt-3">
                <v-row>
                    <!-- IdPrograma -->
                    <v-col cols="12">
                        <v-select dense outlined
                            :items="meta.programas"
                            item-value="IdPrograma"
                            item-text="Nombre"
                            label="Programa"
                            v-model="form.IdPrograma"
                            hide-details="auto"
                            :error="form.errors.has('IdPrograma')"
                            :error-messages="form.errors.get('IdPrograma')"
                            :loading="loadingMeta"
                            disabled
                        ></v-select>
                    </v-col>
                    <!-- FechaApertura -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Apertura"
                            v-model="form.FechaApertura"
                            hide-details="auto"
                            :error="form.errors.has('FechaApertura')"
                            :error-messages="form.errors.get('FechaApertura')"
                        ></v-text-field>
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
                    Crear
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
                    Remover
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-calendar-start',
            title: 'PERIODO',
            apiResource: '/programas/periodos',
            dialog: false,
            saving: false,

            form: new Form({
                IdPeriodo: null,
                IdPrograma: null,
                FechaApertura: null,
                FechaCierre: null,
                IdAtencionApertura: null,
                IdAtencionCierre: null,
                IdPaciente: null,
            }),

            meta: {
                programas: [],
            },

            loadingMeta: false,
            loadedMeta: false,

            action: null,
        }
    },

    methods: {
        open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) this.getMeta()

            const itemTmp = JSON.parse(JSON.stringify(item));
            itemTmp.FechaApertura = item.FechaApertura? this.$moment(itemTmp.FechaApertura).format('YYYY-MM-DD HH:mm'): null
            this.form.fill(itemTmp)
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdDiagnostico}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Periodo registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Periodo actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Periodo eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaPeriodoForm',
                }
                const {data} = await this.form.get('/programas/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log('meta', this.meta)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>
