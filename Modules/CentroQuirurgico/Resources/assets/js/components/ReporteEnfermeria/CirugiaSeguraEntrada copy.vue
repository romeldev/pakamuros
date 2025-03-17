<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>
        <v-col cols="12">
            <span>Se ha marcado la zona a ser operada:</span>
        </v-col>

        <v-row v-for="(item, index) in entradaItems" :key="index">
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
            <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones" hide-details="auto"
                @input="emitirItems" :error="form.errors.has('entrada_observaciones')"
                :error-messages="form.errors.get('entrada_observaciones')">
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
        entradaItems() {
            return [
                { IdItem: "entrada_1", Descripcion: "Nombre" },
                { IdItem: "entrada_2", Descripcion: "Procedimiento a realizar" },
                { IdItem: "entrada_3", Descripcion: "Consentimiento informado" },
                { IdItem: "entrada_4", Descripcion: "No se aplica" },
                { IdItem: "entrada_5", Descripcion: "Se ha completado la revisón de seguridad de la anestesia " },
                { IdItem: "entrada_6", Descripcion: "Oximetro colocado en el paciente y funcionando " },
                { IdItem: "entrada_7", Descripcion: "Alérgias conocida? " },
                { IdItem: "entrada_8", Descripcion: "Dificultad en la vía respiratoria riesgo de aspiración " },
                { IdItem: "entrada_9", Descripcion: "Riesgo de pérdida de más de 500 ml de sangre (7/kg en niños) " },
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
            this.entradaItems.forEach(item => {
                this.$set(this.form, item.IdItem,
                    newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
                );
            });

            // Asegurar que Observaciones también se cargue
            this.$set(this.form, "entrada_observaciones",
                newForm.Items.find(i => i.IdItem === "entrada_observaciones")?.Respuesta || ""
            );
        },
   

        emitirItems() {
            const items = this.entradaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
               // Respuesta: this.form[item.IdItem] || "",
                 Respuesta: this.form[item.IdItem] || "NO",
                Original: 1 // Agregar el campo 'Original'
            }));

            // Agregar Observaciones
            items.push({
                IdItem: "entrada_observaciones",
                Descripcion: "Observaciones",
                Respuesta: this.form.entrada_observaciones && this.form.entrada_observaciones.trim() !== ""
                    ? this.form.entrada_observaciones
                    // : "",
                     : "NO",
                Original: 1
            });

            console.log("🚀 Items enviados desde Entrada:", items); // Depuración
            this.$emit('updateItems', items);
        }
    }
}
</script>
