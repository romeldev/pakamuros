<template>
    <v-dialog v-model="dialog" width="480" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row dense>
                    <!-- FechaApertura -->
                    <v-col cols="12">
                        <v-text-field dense outlined type="datetime-local" label="FechaApertura"
                            v-model="form.FechaApertura" hide-details="auto" :error="form.errors.has('FechaApertura')"
                            :error-messages="form.errors.get('FechaApertura')"></v-text-field>
                    </v-col>
                    <!-- IdEmpleado -->
                    <v-col cols="12">
                    <VSelectPaginate outlined v-model="form.Empleado" ref="responsable"
                        @click:item="handleResponsable($event)" @click:clear="clearResponsable()"
                        label="Responsable" api="/enfermeria/common" service="resposableKardex"
                        :search="isNull(form.IdEmpleado)" :errors="form.errors.get('IdEmpleado')" />
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Piso"
                            v-model="form.Piso" hide-details="auto" :error="form.errors.has('Piso')"
                            :error-messages="form.errors.get('Piso')"></v-text-field>
                    </v-col>
                    <v-col cols="12" v-if="action != 'create'">
                        <v-text-field dense outlined type="datetime-local" label="Fecha Cierre"
                            v-model="form.FechaCierre" hide-details="auto" :error="form.errors.has('FechaCierre')"
                            :error-messages="form.errors.get('FechaCierre')">
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="saving">CREAR</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="saving">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="saving">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'KARDEX',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/kardex',

            form: new Form({
                IdKardex: null,
                IdAtencion: null,
                IdEmpleado: null,
                Empleado: null,
                IdServicio: null,
                Secuencia: null,
                FechaApertura: null,
                FechaCierre: null,
                Piso: null,
            }),

            index: null,
            action: null,
        }
    },

    mounted() {
        // this.open({
        //     action: 'create',
        //     item: {
        //         IdAtencion: 460407,
        //         IdEmpleado: 4792,
        //         SecuenciaEstancia: 2,
        //     },
        //     index: 0,
        // })
    },

    methods: {
        async open({ action = 'create', item = null, index = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
                // this.form.IdEmpleado = item.IdEmpleado
                this.form.IdServicio = item.IdServicio
                this.form.Secuencia = item.Secuencia
                this.form.FechaApertura = this.$moment().format('YYYY-MM-DDTHH:mm')
            } else {
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.FechaApertura = this.$moment(itemTmp.FechaApertura).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdKardex}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Kardex Registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Kardex Actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Kardex Eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        handleResponsable(item) {
            this.form.IdEmpleado = item.value;
            this.form.Empleado = item.text;
            this.$toast2("success", item.text + " agregado correctamente");
        },
        clearResponsable() {
            this.form.IdEmpleado = null;
            this.form.Empleado = null;
        },
    }
}
</script>

<style></style>
