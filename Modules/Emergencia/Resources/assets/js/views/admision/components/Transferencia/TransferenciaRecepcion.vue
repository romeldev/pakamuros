<template>
    <v-dialog v-model="dialog" width="500" scrollable>
        <v-card>
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="closeForm()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="my-0"></v-divider>

            <v-card-text class="pt-3">
                <v-row>
                    <!-- estancia info -->
                    <v-col cols="12">
                        <v-alert outlined type="info" text>
                            <b>Servicio: </b> {{estancia.NombreServicio}}
                        </v-alert>
                    </v-col>

                    <!-- IdCama -->
                    <v-col cols="12" v-if="requireCama">
                        <v-autocomplete dense
                            :items="camas"
                            label="Cama"
                            v-model="form.IdCama"
                            hide-details="auto"
                            :error="form.errors.has('IdCama')"
                            :error-messages="form.errors.get('IdCama')"
                        ></v-autocomplete>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn text color="primary" @click="onSubmit()">
                    <v-icon left>mdi-check</v-icon>
                    Confirmar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            title: 'Transferencia - Recepcion',

            dialog: false,

            form: new Form({
                IdEstancia: null,
                IdCama: null,
                RequiereCama: false,
            }),

            estancia: {},

            camas: [],
        }
    },

    computed: {
        requireCama() {
            return this.estancia.EsObservacionEmergencia==1
        }
    },

    methods: {
        openForm(estancia) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.estancia = estancia
            this.form.IdEstancia = estancia.IdEstanciaHospitalaria
            this.form.RequiereCama = this.requireCama

            if(this.requireCama){
                this.getCamasPorServicio(this.estancia.IdServicio)
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} =  await this.form.post(`/emergencia/transferencias/${this.form.IdEstancia}/recibir`)
                this.$toast('success', 'Transferencia Recibida!')
                this.$emit('submited', { transferencia: data.data })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getCamasPorServicio(IdServicio) {
            try {
                this.saving = true
                const params = {
                    service: 'getCamasPorServicio',
                    IdServicio: IdServicio
                }

                const {data} = await this.form.get(`/emergencia/common`, {params})

                this.camas = data.map(x => {
                    return {
                        ...x,
                        value: x.IdCama,
                        text: x.Codigo,
                        disabled: x.IdEstadoCama==3
                    }
                })
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>