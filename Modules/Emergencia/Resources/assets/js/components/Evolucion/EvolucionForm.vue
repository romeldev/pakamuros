<template>
    <v-card outlined>
        <v-row class="m-2">
            <!-- Fecha -->
            <v-col cols="12" sm="6">
                <v-text-field dense
                    type="datetime-local"
                    label="Fecha"
                    v-model="form.Fecha"
                    hide-details="auto"
                    :error="form.errors.has('Fecha')"
                    :error-messages="form.errors.get('Fecha')"
                    :disabled="false"
                ></v-text-field>
            </v-col>
            <!-- IdMedico -->
            <v-col cols="12" sm="6">
                <v-autocomplete dense
                    :items="medicosDelServicio"
                    :label="`Medico ${this.form.IdMedico || ''}`"
                    v-model="form.IdMedico"
                    hide-details="auto"
                    :error="form.errors.has('IdMedico')"
                    :error-messages="form.errors.get('IdMedico')"
                    :disabled="action!='create'"
                ></v-autocomplete>
            </v-col>
            <!-- Subjetivo -->
            <v-col cols="12">
                <v-textarea dense rows="2"
                    label="Subjetivo"
                    v-model="form.Subjetivo"
                    hide-details="auto"
                    :error="form.errors.has('Subjetivo')"
                    :error-messages="form.errors.get('Subjetivo')"
                ></v-textarea>
            </v-col>
        </v-row>

        <!-- EXAMEN FISICO -->
        <v-divider class="mb-0"></v-divider>
        <v-card-subtitle>EXAMEN FISICO</v-card-subtitle>
        <v-row class="mx-2">
            <v-col cols="12">
                <ExamenFisico :form="form" />
            </v-col>
        </v-row>
        <v-divider></v-divider>

        <v-row class="mx-2">
            <!-- Apreciacion -->
            <v-col cols="12" sm="6">
                <v-textarea dense rows="2"
                    label="Apreciacion"
                    v-model="form.Apreciacion"
                    hide-details="auto"
                    :error="form.errors.has('Apreciacion')"
                    :error-messages="form.errors.get('Apreciacion')"
                ></v-textarea>
            </v-col>
            <!-- Plan -->
            <v-col cols="12" sm="6">
                <v-textarea dense rows="2"
                    label="Plan"
                    v-model="form.Plan"
                    hide-details="auto"
                    :error="form.errors.has('Plan')"
                    :error-messages="form.errors.get('Plan')"
                ></v-textarea>
            </v-col>
            <!-- Evolucion -->
            <v-col cols="12">
                <v-textarea dense rows="3" outlined
                    label="Evolucion"
                    v-model="form.Evolucion"
                    hide-details="auto"
                    :error="form.errors.has('Evolucion')"
                    :error-messages="form.errors.get('Evolucion')"
                    background-color="amber lighten-4"
                    color="orange orange-darken-4"
                ></v-textarea>
            </v-col>

            <error-message :message="form.errors.get('IdAtencion')" />
            <error-message :message="form.errors.get('IdServicio')" />
        </v-row>

        <v-card-actions>
            <!-- <v-btn color="orange" dark
                @click="onCloseEvolucion()"
                v-if="!form.IdEvolucion"
                :loading="saving"
            >
                <v-icon>mdi-close</v-icon>
                Cerrar
            </v-btn> -->

            <v-spacer></v-spacer>
            <v-btn color="primary"
                @click="onSubmit()"
                v-if="!form.IdEvolucion"
                :loading="saving"
            >Crear</v-btn>
            <v-btn color="success"
                @click="onSubmit()"
                v-if="form.IdEvolucion"
                :loading="saving"
            >Actualizar</v-btn>
            <v-btn color="error"
                @click="onDelete()"
                v-if="form.IdEvolucion"
                :loading="saving"
            >Eliminar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>

import ExamenFisico from './ExamenFisico.vue'

export default {
    components: {
        ExamenFisico,
    },

    props: {
        form: { type: Object },
        atencion: { type: Object },
        estanciaActual: { type: Object },
        medicosDelServicio: { type: Array, default: () =>  [] },
    },

    data() {
        return {
            // icon: 'mdi-chart-line-variant',
            // title: 'EVOLUCION',
            saving: false,
            loading: false,
            action: null,
            index: null,
        }
    },

    computed: {


        IdAtencion() {
            return this.atencion.IdAtencion
        },

        inReadMode() {
            return false
            return this.action == 'show'
        },
    },

    methods: {
        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/evoluciones`: `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const {data} = await this.form.submit(method, url)
                // return;
                if( this.action== 'create'){
                    this.$toast('success', 'Visita registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.action = 'edit'
                    data.data.Fecha = this.$moment(data.data.Fecha).format('YYYY-MM-DDTHH:mm')
                    this.form.fill(data.data)
                    // this.$refs.EvolucionPrescripcion.getData()
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Visita actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.form.fill(data.data)
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Visita eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                    this.closeForm()
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },


        async onDelete() {
            try {
                this.saving = true
                this.form.clear()

                const method = 'DELETE'
                const url = `/emergencia/evoluciones/${this.form.IdEvolucion}`
                const {data} = await this.form.submit(method, url)
                // return;

            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se puede eliminar la evolucion')
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
