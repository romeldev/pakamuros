<template>
    <v-row no-gutters>
        <v-row v-for="(item, index) in pausaItems" :key="index">
            <v-col cols="6" class="d-flex align-center">
                <span class="custom-text">{{ item.Descripcion }}</span>
            </v-col>
            <v-col cols="6">
                <v-radio-group v-model="form[item.IdItem]" row class="custom-radio-group">
                    <v-radio label="Sí" value="SI"></v-radio>
                    <v-radio label="No" value="NO"></v-radio>
                    <v-radio label="No Aplica" value="NO_APLICA"></v-radio>
                </v-radio-group>
            </v-col>

            <template v-if="item.IdItem === 'pausa_2'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.pausa_observaciones" hide-details="auto"
                        :error="form.errors.has('pausa_observaciones')"
                        :error-messages="form.errors.get('pausa_observaciones')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-divider class="my-2 thick-divider"></v-divider>
                </v-col>
            </template>

            <template v-if="item.IdItem === 'pausa_5'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.pausa_observaciones_1" hide-details="auto"
                        :error="form.errors.has('pausa_observaciones_1')"
                        :error-messages="form.errors.get('pausa_observaciones_1')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-divider class="my-2 thick-divider"></v-divider>
                </v-col>
            </template>

            <template v-if="item.IdItem === 'pausa_7'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.pausa_observaciones_2" hide-details="auto"
                        :error="form.errors.has('pausa_observaciones_2')"
                        :error-messages="form.errors.get('pausa_observaciones_2')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
        </v-row>
        <v-row justify="end" class="mt-4">
            <div class="d-flex justify-end">
                <v-btn class="cqx" @click="onSave()" :loading="saving">Guardar</v-btn>
            </div>
        </v-row>

        <v-card-actions>
            <!-- <v-btn text class="cqx" @click="onSave()" :loading="saving">
                Guardar
            </v-btn> -->
        </v-card-actions>
    </v-row>
</template>

<script>
import { mapState } from 'vuex';

export default {
    props: {
        form: {
            type: Object,
            required: true
        },
        action: {
            type: String,
            required: true
        },
    },
    data() {
        return {
            apiResource: '/cqx/guardar-detalle',
            saving: false,
            form: new Form({
                IdProgramacion: null,
                pausa_observaciones: "",
                pausa_observaciones_1: "",
                pausa_observaciones_2: "",
            }),
        };
    },
    computed: {
        pausaItems() {
            return [
                { IdItem: "pausa_1", Descripcion: "Confirme que todos los miembros del equipo se han presentado por su nombre y función" },
                { IdItem: "pausa_2", Descripcion: "Cirujano, anéstesiologo y enfermera confirman verbalmente: Nombre del paciente Zona a ser operada Procedimiento" },
                { IdItem: "pausa_3", Descripcion: "Anticipación de eventos críticos. Cirujano revisa: etapas críticas o inesperadas, duración, pérdida de sangre" },
                { IdItem: "pausa_4", Descripcion: "Equipo de anestesia revisa: Riesgos específicos del paciente" },
                { IdItem: "pausa_5", Descripcion: "Equipo de enfermería revisa: Confirmación de esterilización (con indicadores)" },
                { IdItem: "pausa_6", Descripcion: "Antibióticos profilácticos administrados en los últimos 60 minutos" },
                { IdItem: "pausa_7", Descripcion: "¿Las imágenes radiográficas están exhibidas?" },
            ];
        },
        ...mapState({
            programacion: state => state.cqx.atencion.programacion
        }),
    },
    async mounted() {
        if (this.action === 'edit') {
            await this.cargarDetalleLVCS();
        }
    },
    methods: {
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'LVCS';
            this.form.TipoDetalle = 'Pausa';
            this.form.Items = this.generarItems();

            const idReporte = parseInt(localStorage.getItem('IdReporteLVCS'));

            if (!idReporte) {
                this.$toast('error', 'No se encontró el reporte padre. Primero guarda la Entrada.');
                return;
            }

            this.form.IdReporte = idReporte;

            try {
                this.saving = true;
                const { data } = await this.form.submit('POST', this.apiResource);
                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
                this.$toast('success', 'Sección guardada correctamente');
                this.$emit('submited', { action: this.action, item: data.data });
                this.close();
            } catch (error) {
                console.error("❌ Error en onSave:", error);
            } finally {
                this.saving = false;
            }
        },

        async cargarDetalleLVCS() {
            const idReporte = localStorage.getItem('IdReporteLVCS');
            const tipo = 'Pausa';

            try {
                const { data } = await axios.get(`/cqx/reporte-lvcs/${idReporte}/detalle/${tipo}`);
                this.updateLocalForm(data.data.Contenido);
            } catch (error) {
                console.error("❌ No se pudo cargar el detalle LVCS:", error);
                this.$toast('error', 'No se pudo cargar la información para editar.');
            }
        },

        updateLocalForm(newForm) {
            this.pausaItems.forEach(item => {
                this.$set(this.form, item.IdItem, newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO");
            });

            this.$set(this.form, "pausa_observaciones", newForm.Items.find(i => i.IdItem === "pausa_observaciones")?.Respuesta || "");
            this.$set(this.form, "pausa_observaciones_1", newForm.Items.find(i => i.IdItem === "pausa_observaciones_1")?.Respuesta || "");
            this.$set(this.form, "pausa_observaciones_2", newForm.Items.find(i => i.IdItem === "pausa_observaciones_2")?.Respuesta || "");

            console.log("✅ Formulario actualizado:", this.form);
        },

        generarItems() {
            const items = this.pausaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1
            }));

            const observaciones = [
                {
                    IdItem: "pausa_observaciones",
                    Descripcion: "Observaciones (confirmación verbal del procedimiento)",
                    Valor: this.form.pausa_observaciones
                },
                {
                    IdItem: "pausa_observaciones_1",
                    Descripcion: "Observaciones (confirmación de esterilización)",
                    Valor: this.form.pausa_observaciones_1
                },
                {
                    IdItem: "pausa_observaciones_2",
                    Descripcion: "Observaciones (exhibición de imágenes radiográficas)",
                    Valor: this.form.pausa_observaciones_2
                }
            ];

            observaciones.forEach(obs => {
                items.push({
                    IdItem: obs.IdItem,
                    Descripcion: obs.Descripcion,
                    Respuesta: (obs.Valor ?? "").toString().trim(),
                    Original: 1
                });
            });

            return items;
        }
    }
}
</script>

<style scoped>
.custom-radio-group>>>label {
    margin-bottom: 0 !important;
    display: flex;
    align-items: center;
}

.custom-radio-group>>>.v-label {
    font-family: 'Roboto', sans-serif !important;
    font-size: 14px;
    font-weight: 400;
}

.custom-text {
    font-family: 'Roboto', sans-serif !important;
    font-size: 14px;
    font-weight: 400;
    display: flex;
    align-items: center;
}

.thick-divider {
    border-width: 1px !important;
    background-color: black !important;
}
</style>
