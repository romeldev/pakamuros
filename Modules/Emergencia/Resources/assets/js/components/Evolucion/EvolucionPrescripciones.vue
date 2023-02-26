<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12"
                    v-for="(prescripcion, key) in form.Prescripciones"
                    :key="key"
                >
                    <v-textarea dense outlined
                        :rows="prescripcion.rows"
                        :label="prescripcion.TipoText"
                        v-model="prescripcion.Descripcion"
                        hide-details="auto"
                        :error="form.errors.has(`Prescripciones.${key}.Descripcion`)"
                        :error-messages="form.errors.get(`Prescripciones.${key}.Descripcion`)"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>

        <v-card-actions>
            <!-- <v-btn title="Copiar" icon @click="onCopy()">
                <v-icon left>mdi-content-copy</v-icon>
            </v-btn>
            <v-btn title="Copiar" icon @click="onPaste()">
                <v-icon left>mdi-content-paste</v-icon>
            </v-btn> -->

            <v-spacer></v-spacer>
            <v-btn color="primary" text
                :loading="saving"
                @click="onSubmit"
                v-if="!readMode"
            >
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        IdEvolucion: {
            type: Number,
        },

        readMode: {
            type: Boolean,
        }
    },

    data() {
        return {
            icon: 'mdi-prescription',
            title: 'PRESCRIPCION',
            form: new Form({
                Prescripciones: [
                    { Tipo: 1, TipoText: 'DIETA', Descripcion: null, rows: 1 },
                    { Tipo: 2, TipoText: 'MEDICAMENTOS', Descripcion: null, rows: 5 },
                    { Tipo: 3, TipoText: 'APOYO DX', Descripcion: null, rows: 2 },
                ]
            }),

            saving: false,
        }
    },

    computed: {
        ...mapState({
            prescripciones: state => state.emergencia.evolucion.prescripciones,
        }),


        evolucionPrescripciones() {
            return this.prescripciones.filter( prescripcion => prescripcion.IdEvolucion == this.IdEvolucion)
        }
    },

    watch: {
        evolucionPrescripciones(array) {
            // console.log('watch evolucionPrescripciones: ', array)
            this.form.Prescripciones.forEach( (prescripcion) => {
                const prescripcionEvolucion = array.find( item => item.Tipo == prescripcion.Tipo)
                if (prescripcionEvolucion) {
                    prescripcion.Descripcion = prescripcionEvolucion.Descripcion
                }else {
                    prescripcion.Descripcion = null
                }
            })
        }
    },

    methods: {
        onCopy() {
            const data = JSON.parse(JSON.stringify(this.evolucionPrescripciones))
            this.$store.dispatch('emergencia/evolucion/copyPrescripciones', data)
        },

        onPaste() {
            const data = JSON.parse(JSON.stringify(this.evolucionPrescripciones))
            this.$store.dispatch('emergencia/evolucion/copyPrescripciones', data)
        },

        async onSubmit() {
            this.form.IdEvolucion = this.IdEvolucion
            try {
                this.saving = true
                this.form.clear()
                const {data} = await this.form.post(`/emergencia/evolucion-prescripciones`)

                data.data.forEach( (prescripcion) => {
                    const foundIndex = this.prescripciones.findIndex( x => x.Tipo == prescripcion.Tipo  && x.IdEvolucion == this.IdEvolucion)
                    this.prescripciones.splice(foundIndex, 1, JSON.parse(JSON.stringify(prescripcion)))
                })
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'No se pudo guardar la prescripcion')
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>
