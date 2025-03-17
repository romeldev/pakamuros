<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>

        <v-row v-for="(item, index) in pausaItems" :key="index">
            <v-col cols="6">
                <span>{{ item.Descripcion }}</span>
            </v-col>
            <v-col cols="6">
                <v-radio-group v-model="form[item.IdItem]" row @change="emitirItems">
                    <v-radio label="Sí" value="SI"></v-radio>
                    <v-radio label="No" value="NO"></v-radio>
                    <v-radio label="No Aplica" value="NO_APLICA"></v-radio>
                </v-radio-group>
            </v-col>
        </v-row>

        <!-- Sección: Observaciones -->
        <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="form.salida_observaciones" hide-details="auto"
                @input="emitirItems" :error="form.errors.has('salida_observaciones')"
                :error-messages="form.errors.get('salida_observaciones')">
                <template v-slot:label>
                    <span>Observaciones</span>
                </template>
            </v-textarea>
        </v-col>
    </v-row>
</template>

<script>
export default {
    props: {
        form: {
            type: Object,
            required: true
        }
    },
    computed: {
        pausaItems() {
            return [
                { IdItem: "pausa_1", Descripcion: "Confirme que todos los miembros del equipo se han presentado por su nombre y función" },
                { IdItem: "pausa_2", Descripcion: "Cirujano, anéstesiologo y enfermera confirman verbalmente:" },
                { IdItem: "pausa_3", Descripcion: "Cuales son la etapas críticas o inesperadas, duración de la cirigía, pérdida de sangre" },
                { IdItem: "pausa_4", Descripcion: "Equipos de anestesia revisa: Riesgos específicos del paciente?" },
                { IdItem: "pausa_5", Descripcion: "Euqipos de enfermería revisa: Ha siso confirmada la esterilización? (Incluye los indicadore de Riesgo específicos relativos al equipo) " },
                { IdItem: "pausa_6", Descripcion: "Han sido dados antibióticos profilácticos en los últimos 60 minutos? " },
                { IdItem: "pausa_7", Descripcion: "HEstán las imágenes radiográficas exhibidas? " },

            ];
        }
    },
    watch: {
        form: {
            deep: true,
            handler(newForm) {
                this.updateLocalForm(newForm);
            }
        }
    },
    methods: {
        updateLocalForm(newForm) {
            this.pausaItems.forEach(item => {
                this.$set(this.form, item.IdItem,
                    newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
                );
            });

            // Asegurar que Observaciones también se cargue
            this.$set(this.form, "pausa_observaciones",
                newForm.Items.find(i => i.IdItem === "pausa_observaciones")?.Respuesta || ""
            );
        },
        emitirItems() {
            const items = this.pausaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1
            }));

            // Agregar Observaciones
            items.push({
                IdItem: "pausa_observaciones",
                Descripcion: "Observaciones",
                Respuesta: this.form.pausa_observaciones && this.form.pausa_observaciones.trim() !== "NO"
                    ? this.form.pausa_observaciones
                    : "NO", 
                Original: 1
            });

            console.log("🚀 Items enviados desde Entrada:", items); // Depuración
            this.$emit('updateItems', items);
        }
    }
}
</script>
