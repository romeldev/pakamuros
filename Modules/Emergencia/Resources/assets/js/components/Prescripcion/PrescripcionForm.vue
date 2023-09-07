<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }} {{ this.form.IdPrescripcion?? ''}}

            <v-spacer></v-spacer>
            <v-btn color="primary" dark x-small
                rounded
                @click="onSubmit()"
                v-if="readMode==false"
                :loading="saving"
            >Guardar</v-btn>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea-list
                        v-model="form.Prescripcion"
                        :readonly="false"
                        firstword="Dieta: "
                        :error="form.errors.has('Prescripcion')"
                        :error-messages="form.errors.get('Prescripcion')"
                    ></v-textarea-list>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdEvolucion: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-prescription',
            title: 'PRESCRIPCION',
            saving: false,
            form: new Form({
                IdEvolucion: null,
                Prescripcion: null,
            }),
        }
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'edit' : 'create'
        },
    },

    methods: {

        setData(IdEvolucion, Prescripcion) {
            this.form.IdEvolucion = IdEvolucion
            this.form.Prescripcion = Prescripcion
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/evoluciones/${this.IdEvolucion}/prescripcion`
                const {data} = await this.form.submit(method, url)
                this.$toast('success', 'Datos guardados!')

                // this.$store.commit('emergencia/evo/SET_PRESCRIPCION', data.data)
                this.$store.commit('emergencia/atencion/SET_PRESCRIPCION', {
                    IdEvolucion: this.IdEvolucion,
                    Prescripcion: data.data,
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

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        padding: 0 5px;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 0 0 2px 0!important;
        border-color: red !important
    }
</style>
