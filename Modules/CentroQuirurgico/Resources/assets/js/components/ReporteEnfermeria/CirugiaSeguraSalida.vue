<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>

        <v-row v-for="(item, index) in salidaItems" :key="index">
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
        salidaItems() {
            return [
                { IdItem: "salida_1", Descripcion: "El nombre del procedimiento registrado" },
                { IdItem: "salida_2", Descripcion: "Que el recuento de instrumentos, gasas y agujas es correcto (o no aplicable)" },
                { IdItem: "salida_3", Descripcion: "La muestra o espécimen es etiquetado (incluye el nombre del paciente)" },
                { IdItem: "salida_4", Descripcion: "Si hay problemas para corregir en algún instrumento" },
                { IdItem: "salida_5", Descripcion: "El cirujano, anestesiólogo y enfermera revisa los temas claves para la recuperación y manejo posterior de estos pacientes< " },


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
            this.salidaItems.forEach(item => {
                this.$set(this.form, item.IdItem,
                    newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
                );
            });

            // Asegurar que Observaciones también se cargue
            this.$set(this.form, "salida_observaciones",
                newForm.Items.find(i => i.IdItem === "salida_observaciones")?.Respuesta || ""
            );
        },
        emitirItems() {
            const items = this.salidaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1
            }));

            // Agregar Observaciones
            items.push({
                IdItem: "salida_observaciones",
                Descripcion: "Observaciones",
                Respuesta: this.form.salida_observaciones && this.form.salida_observaciones.trim() !== "NO"
                    ? this.form.salida_observaciones
                    : "NO",
                Original: 1
            });

            console.log("🚀 Items enviados desde Entrada:", items); // Depuración
            this.$emit('updateItems', items);
        }
    }
}
</script>
