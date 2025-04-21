<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>

        <v-row v-for="(item, index) in salidaItems" :key="index">
            <v-col cols="6" class="d-flex align-center">
                <span class="custom-text">{{ item.Descripcion }}</span>
            </v-col>
            <v-col cols="6">
                <v-radio-group v-model="form[item.IdItem]" row class="custom-radio-group">
                    <v-radio label="Sí" value="SI" />
                    <v-radio label="No" value="NO" />
                    <v-radio label="No Aplica" value="NO_APLICA" />
                </v-radio-group>
            </v-col>

            <!-- Observaciones según cada ítem -->
            <template v-if="item.IdItem === 'salida_1'">
                <v-col cols="12">
                    <v-textarea v-model="form.salida_observaciones" label="Escribir" outlined dense rows="1"
                        class="observaciones-rojo" hide-details="auto"
                        :error="form.errors.has('salida_observaciones')"
                        :error-messages="form.errors.get('salida_observaciones')" />
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_2'">
                <v-col cols="12">
                    <v-textarea v-model="form.salida_observaciones_1" label="Escribir" outlined dense rows="1"
                        class="observaciones-rojo" hide-details="auto"
                        :error="form.errors.has('salida_observaciones_1')"
                        :error-messages="form.errors.get('salida_observaciones_1')" />
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_3'">
                <v-col cols="12">
                    <v-textarea v-model="form.salida_observaciones_2" label="Escribir" outlined dense rows="1"
                        class="observaciones-rojo" hide-details="auto"
                        :error="form.errors.has('salida_observaciones_2')"
                        :error-messages="form.errors.get('salida_observaciones_2')" />
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_4'">
                <v-col cols="12">
                    <v-textarea v-model="form.salida_observaciones_3" label="Escribir" outlined dense rows="1"
                        class="observaciones-rojo" hide-details="auto"
                        :error="form.errors.has('salida_observaciones_3')"
                        :error-messages="form.errors.get('salida_observaciones_3')" />
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_5'">
                <v-col cols="12">
                    <v-textarea v-model="form.salida_observaciones_4" label="Escribir" outlined dense rows="1"
                        class="observaciones-rojo" hide-details="auto"
                        :error="form.errors.has('salida_observaciones_4')"
                        :error-messages="form.errors.get('salida_observaciones_4')" />
                </v-col>
            </template>
        </v-row>
        <v-row justify="end" class="mt-4">
            <div class="d-flex justify-end">
                <v-btn class="cqx" @click="onSave()" :loading="saving">Guardar</v-btn>
            </div>
        </v-row>

        <v-card-actions>

            <!-- <v-btn text class="cqx" @click="onSave" :loading="saving">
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
                salida_observaciones: "",
                salida_observaciones_1: "",
                salida_observaciones_2: "",
                salida_observaciones_3: "",
                salida_observaciones_4: "",
            })
        };
    },
    computed: {
        salidaItems() {
            return [
                { IdItem: "salida_1", Descripcion: "El nombre del procedimiento registrado" },
                { IdItem: "salida_2", Descripcion: "Que el recuento de instrumentos, gasas y agujas es correcto (o no aplicable)" },
                { IdItem: "salida_3", Descripcion: "La muestra o espécimen es etiquetado (incluye el nombre del paciente)" },
                { IdItem: "salida_4", Descripcion: "Si hay problemas para corregir en algún instrumento" },
                { IdItem: "salida_5", Descripcion: "El cirujano, anestesiólogo y enfermera revisa los temas claves para la recuperación y manejo posterior de estos pacientes" },
            ];
        },
        ...mapState({
            programacion: state => state.cqx.atencion.programacion
        })
    },
    async mounted() {
        if (this.action === 'edit') {
            await this.cargarDetalleLVCS();
        }
    },
    methods: {
        close() {
            this.form.reset()
            this.action = null
            this.$emit('close') // ✅ Avisamos al padre que debe cerrar el componente
        },
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'LVCS';
            this.form.TipoDetalle = 'Salida';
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
            const tipo = 'Salida';
            console.log("hola")

            try {
                const { data } = await axios.get(`/cqx/reporte-lvcs/${idReporte}/detalle/${tipo}`);
                this.updateLocalForm(data.data.Contenido);
            } catch (error) {
                console.error("❌ No se pudo cargar el detalle LVCS:", error);
                this.$toast('error', 'No se pudo cargar la información para editar.');
            }
        },

        updateLocalForm(newForm) {
            this.salidaItems.forEach(item => {
                this.$set(this.form, item.IdItem, newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO");
            });

            const obsKeys = [
                "salida_observaciones", "salida_observaciones_1", "salida_observaciones_2",
                "salida_observaciones_3", "salida_observaciones_4"
            ];

            obsKeys.forEach(key => {
                this.$set(this.form, key, newForm.Items.find(i => i.IdItem === key)?.Respuesta || "");
            });
        },

        generarItems() {
            const items = this.salidaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1
            }));

            const observaciones = [
                { IdItem: "salida_observaciones", Descripcion: "Observaciones - Procedimiento registrado", Valor: this.form.salida_observaciones },
                { IdItem: "salida_observaciones_1", Descripcion: "Observaciones - Recuento correcto", Valor: this.form.salida_observaciones_1 },
                { IdItem: "salida_observaciones_2", Descripcion: "Observaciones - Etiquetado de muestra", Valor: this.form.salida_observaciones_2 },
                { IdItem: "salida_observaciones_3", Descripcion: "Observaciones - Problemas con instrumentos", Valor: this.form.salida_observaciones_3 },
                { IdItem: "salida_observaciones_4", Descripcion: "Observaciones - Manejo postoperatorio", Valor: this.form.salida_observaciones_4 },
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
};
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
.observaciones-rojo ::v-deep(.v-input__control) {
    background-color: #ffdddd !important;
}
</style>
