<template>
    <v-dialog v-model="dialog" max-width="600" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
            <v-card-title>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <v-card outlined class="pa-4">
                            <v-row justify="center">
                                <v-col cols="auto" class="text-center">
                                    <v-btn class="cqx" v-if="action == 'create'" @click="onSave()" :loading="saving"
                                        style="min-width: 200px;">
                                        Abrir
                                    </v-btn>
                                </v-col>
                            </v-row>
                        </v-card>
                    </v-col>
                </v-row>


                <v-row justify="end" class="mt-4">
                    <div class="d-flex justify-end">
                        <v-btn class="success" v-if="action == 'edit'" @click="onSave()"
                            :loading="saving">Modificar</v-btn>
                    </div>
                </v-row>
            </v-card-text>
            <v-card-actions>


            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        readMode: { type: Boolean, default: false },
        IdProgramacion: {
            type: Number,
            required: true
        },
    },

    data() {
        return {
            title: 'LISTA DE VERIFICACIÓN DE CIRUGÍA SEGURA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/cqx/guardarLVCS',

            form: new Form({
                IdReporte: null,
                IdProgramacion: null,
                Tipo: null,
                FechaRegistro: null,
                Items:[],

            }),
            loadingMeta: false,
            loadedMeta: false,
            index: null,
            action: null,
            ingreso: {},

        }
    },
    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
    },
    mounted() {
     //  console.log('LVCS-IdProgramacion',this.IdProgramacion)
    },
    methods: {
        async open({ action, id, atencion }) {


            this.dialog = true
            this.action = action





            if (action == 'create') {
      



                this.form.IdProgramacion = this.IdProgramacion


            

            } 
        },
        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
        },

 
        async onSave() {

          //  console.log("action", this.action)

            //     this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'LVCS';


            try {
                this.saving = true;
                // const { data } = await this.form.post(`${this.apiResource}`);

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporte}`
                const { data } = await this.form.submit(method, url)
                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
                if (this.action == 'create') {
                    this.$toast('success', 'Reporte anestesiólogo guardado correctamente')
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Reporte anestesiólogo actualizado correctamente!')
                }
                // Emitiendo el evento para que el componente padre lo reciba
                this.$emit('submited', { action: this.action, item: data.data });
                this.close();
            } catch (error) {
                console.error("❌ Error en onSave:", error);
            } finally {
                this.saving = false;
            }
        },


    }
}
</script>

<style scoped>
.custom-ul {
    list-style-type: none;
    padding: 0;
    margin: 0;
}

.input-cell {
    width: 100% !important;
    outline: 0 !important;
    /* text-align-last:center !important; */
}

.input-cell:focus {
    border: solid;
    border-width: 1px !important;
    border-color: #2B81D6 !important
}

.input-invalid {
    border: solid;
    border-width: 1px !important;
    border-color: red !important
}
</style>