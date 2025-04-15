<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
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
                        <v-tabs fixed-tabs background-color="cqx" dark v-model="tab">
                            <v-tab>ENTRADA</v-tab>
                            <v-tab>PAUSA</v-tab>
                            <v-tab>SALIDA</v-tab>
                        </v-tabs>

                        <v-tabs-items v-model="tab" class="pa-3">
                            <v-tab-item>
                                <CirugiaSeguraEntrada :form="form" :action="action" @updateItems="updateItems" />
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraPausa :form="form" :action="action"   @updateItems="updateItems" />
                            </v-tab-item>
                            <v-tab-item>
                                <CirugiaSeguraSalida :form="form" :action="action"  @updateItems="updateItems"   @close="close" />
                            </v-tab-item>
                        </v-tabs-items>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <!-- <v-btn text class="cqx" v-if="action == 'create'" @click="onSave()" :loading="saving">
                    Guardar
                </v-btn>
                <v-btn text class="success" v-if="action == 'edit'" @click="onSave()" :loading="saving">
                    Modificar
                </v-btn>
          
                <v-btn text class="error" v-if="action == 'delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn> -->
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import CirugiaSeguraEntrada from './CirugiaSeguraEntrada.vue';
import CirugiaSeguraPausa from './CirugiaSeguraPausa.vue';
import CirugiaSeguraSalida from './CirugiaSeguraSalida.vue';
import { mapState } from 'vuex';

export default {
    components: {
        CirugiaSeguraEntrada,
        CirugiaSeguraPausa,
        CirugiaSeguraSalida,
    },
    data() {
        return {
            title: 'LISTA DE VERIFICACIÓN DE CIRUGÍA SEGURA',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/reportes-chequeos-pre-sop',

            form: new Form({
                IdReporte: null,
                IdProgramacion: null,
                Tipo: "chequeo-pre-sop",
                FechaRegistro: null,
                DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                Paciente: {},
            }),

            tab: 0,
        };
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        ...mapState({
            programacion: state => state.cqx.atencion.programacion
        }),
    },

    methods: {
        async open({ action, id, atencion }) {
            this.dialog = true;
            this.action = action;
            if (action === 'create') {
                console.log("formulario",this.form)
                this.form.IdProgramacion = atencion.Programacion.IdProgramacion;
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm');
                this.form.Paciente = { ...atencion.Paciente };
                this.form.DiagnosticosPreSop = [...atencion.Programacion.Diagnosticos];
                this.form.CirugiasPropuestas = [...atencion.Programacion.Procedimientos];
            } else {
                const reporte = await this.getItem(id);
                if (reporte) {
                    this.form.fill(reporte);

                    // 🔥 Forzar reactividad al asignar `Items`
                    this.$set(this.form, 'Items', [...reporte.Items]);

                    console.log("✅ Datos cargados en el formulario:", this.form);
                }
            }
        },


        /**
         * Recibe los items generados por los componentes hijos y los almacena en `form.Items`.
         */

        updateItems(items) {
            // Filtrar para evitar duplicados y agrupar correctamente en form.Items
            items.forEach(item => {
                const index = this.form.Items.findIndex(i => i.IdItem === item.IdItem);
                if (index !== -1) {
                    this.form.Items[index] = { ...this.form.Items[index], ...item }; // Conservar Original si ya existía
                } else {
                    this.form.Items.push({ ...item, Original: item.Original !== undefined ? item.Original : 1 });
                }
            });

            console.log("✅ Items después de actualizar:", this.form.Items); // Depuración
            items.forEach(item => {
                if (this.form[item.IdItem] !== undefined) {
                    delete this.form[item.IdItem];
                }
            });
        },
        close() {
            this.dialog = false;
            this.form.clear();
            this.form.reset();
            this.action = null;
        },

        async getItem(id) {
            try {
                this.loading = true
                this.form.clear()
                const { data } = await axios.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al obtener datos del Chequeo Pre SOP')
                return null
            } finally {
                this.loading = false
            }
        },

        // async onSave() {
        //     this.form.IdProgramacion = this.programacion.IdProgramacion;
        //     this.form.Tipo = 'LVCS';
        //     try {
        //         this.saving = true;
        //         console.log("🚀 Payload a enviar:", this.form);
        //         const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST');
        //         const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporte}`;
        //         const { data } = await this.form.submit(method, url);
        //         this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);

        //         this.$toast('success', 'Reporte guardado correctamente');
        //         this.$emit('submited', { action: this.action, item: data.data });
        //         this.close();
        //     } catch (error) {
        //         console.error(" Error en onSave:", error);
        //     } finally {
        //         this.saving = false;
        //     }
        // },
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'LVCS';
            try {
                this.saving = true;
                console.log("🚀 Payload a enviar:", this.form);

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST');
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporte}`;

                const { data } = await this.form.submit(method, url);

                // ✅ Guardar el IdReporte para usarlo en los formularios hijos
                localStorage.setItem('IdReporteLVCS', data.data.IdReporte);

                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
                this.$toast('success', 'Reporte guardado correctamente');
                this.$emit('submited', { action: this.action, item: data.data });
                this.close();
            } catch (error) {
                console.error("❌ Error en onSave:", error);
            } finally {
                this.saving = false;
            }
        }

    }
};
</script>
