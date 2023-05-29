<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }} {{ this.form.IdPrescripcion?? ''}}

            <v-btn icon class="ml-2" small
                color="primary"
                @click="addLineaPrescripcion()"
                v-if="readMode==false"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <!-- E: {{ form.IdEvolucion }} -->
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
                    <table width="100%" border="0">
                        <tr v-for="(item, key) in form.Prescripcion" :key="key">
                            <td width="30px" align="center">{{key+1}}</td>
                            <td>
                                <input
                                    v-model="item.text"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`Prescripcion.${key}`)
                                    }"
                                    :title="form.errors.get(`Prescripcion.${key}`) || '' "
                                    :readonly="readMode"

                                    @keyup="handelKeyPress($event, item, key)"
                                    :ref="'input-'+key"
                                >
                            </td>
                        </tr>
                    </table>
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
                Prescripcion: [],
            }),
        }
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'edit' : 'create'
        },
    },

    methods: {

        setData(IdEvolucion, Prescripcion=[]) {
            this.form.IdEvolucion = IdEvolucion
            this.form.Prescripcion = Prescripcion || []
        },

        handelKeyPress(e, item, index) {
            if(e.key=='Enter') {
                if(index+1==this.form.Prescripcion.length){
                    this.addLineaPrescripcion()
                }
            }

            if(e.key=='Delete') {
                this.form.Prescripcion.splice(index, 1)

                if(index>0){
                    this.$nextTick(() => {
                        this.$refs[`input-${index-1}`][0].focus()
                    })
                }
            }
        },

        addLineaPrescripcion(text=null) {
            if( this.readMode) return

            if(!Array.isArray(this.form.Prescripcion)){
                this.form.Prescripcion = []
            }

            const index = this.form.Prescripcion.length

            if(index==0) text = 'Dieta: '

            this.form.Prescripcion.push({
                index: index,
                text: text,
            })

            this.$nextTick(() => {
                this.$refs[`input-${index}`][0].focus()
            })
        },

        removeLineaPrescripcion(index) {
            this.form.Prescripcion.splice(index, 1)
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

                this.$store.commit('emergencia/evo/SET_PRESCRIPCION', data.data)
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
