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
                        <v-text-field dense outlined type="datetime-local" label="Fecha Apertura"
                            v-model="form.FechaApertura" hide-details="auto" :error="form.errors.has('FechaApertura')"
                            :error-messages="form.errors.get('FechaApertura')">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Dieta" v-model="form.Dieta" hide-details="auto"
                            :error="form.errors.has('Dieta')" :error-messages="form.errors.get('Dieta')">
                        </v-text-field>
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
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="form.busy">CREAR</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'" :loading="form.busy">ACTUALIZAR</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="form.busy">ANULAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState, mapActions, mapMutations } from 'vuex';
export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'SEGUIMIENTO',
            dialog: false,
            loading: false,
            apiResource: '/enfermeria/kardex/seguimiento',
            form: new Form({
                IdSeguimiento: null,
                IdKardex: null,
                Dieta: null,
                FechaApertura: null,
                FechaCierre: null,
            }),
            index: null,
            action: null,
        }
    },
    computed: {
        ...mapState({
            Seguimientos: state => state.enfermeria.kardex.form.Seguimientos || [],
        })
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
        ...mapMutations({
            'setSeguimientos': 'enfermeria/kardex/SET_SEGUIMIENTOS',
        }),
        async open(action = 'create', item = null) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'create') {
                this.form.IdKardex = item.IdKardex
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
                let validate = await this.validateOpen();
                if (!validate) return;
                this.form.busy = true
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdSeguimiento}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Seguimiento Registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Seguimiento Actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Seguimiento Eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.form.busy = false
            }
            this.close()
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

        async validateOpen() {
            if (this.action !== 'create') return true;
            let opened = this.Seguimientos.some(item => this.isNull(item.FechaCierre));
            if (!opened) return true;
            let { isConfirmed } = await Swal.fire({
                title: "¿Está seguro de querer abrir un nuevo seguimiento?",
                text: "Ya existe un seguimiento abierto, si continua se cerrará el seguimiento actual y se abrirá uno nuevo.",
                icon: 'question',
                showDenyButton: true,
                confirmButtonText: "SI, ABRIR NUEVO!",
                denyButtonText: "CANCELAR",
            });
            if (isConfirmed) {
                await this.closeAllOpen();
            }
            return isConfirmed;
        },

        async closeAllOpen() {
            try {
                this.form.busy = true;
                let { data } = await this.$fetchCommon('/enfermeria/common', 'closeKardexSeguimientos', { IdKardex: this.form.IdKardex });
                this.setSeguimientos(data);
                // console.log(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        }
    }
}
</script>

<style></style>
