<template>
    <v-row no-gutters>
        <v-row v-for="(item, index) in pausaItems" :key="index">
            <v-col cols="6" class="d-flex align-center">
                <span class="custom-text">{{ item.Descripcion }}</span>
            </v-col>
            <v-col cols="6">
                <v-radio-group v-model="form[item.IdItem]" row @change="emitirItems" class="custom-radio-group">
                    <v-radio label="Sí" value="SI"></v-radio>
                    <v-radio label="No" value="NO"></v-radio>
                    <v-radio label="No Aplica" value="NO_APLICA"></v-radio>
                </v-radio-group>
            </v-col>
            <!-- Sección: Observaciones -->
            <!-- <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="form.salida_observaciones" hide-details="auto"
                @input="emitirItems" :error="form.errors.has('salida_observaciones')"
                :error-messages="form.errors.get('salida_observaciones')">
                <template v-slot:label>
                    <span>Observaciones</span>
                </template>
</v-textarea>
</v-col> -->
            <template v-if="item.IdItem === 'pausa_2'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.pausa_observaciones" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('pausa_observaciones')"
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
                        @input="emitirItems" :error="form.errors.has('pausa_observaciones_1')"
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
                        @input="emitirItems" :error="form.errors.has('pausa_observaciones_2')"
                        :error-messages="form.errors.get('pausa_observaciones_2')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>


            </template>

        </v-row>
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
                { IdItem: "pausa_2", Descripcion: "Cirujano, anéstesiologo y enfermera confirman verbalmente: Nombre del paciente Zona a ser operada Procedimeinto" },
                { IdItem: "pausa_3", Descripcion: "Anticipción de eventos críticos Cirujano revisa: Cuales son la etapas críticas o inesperadas, duración de la cirigía, pérdida de sangre" },
                { IdItem: "pausa_4", Descripcion: "Equipos de anestesia revisa: Riesgos específicos del paciente?" },
                { IdItem: "pausa_5", Descripcion: "Equipos de enfermería revisa: Ha siso confirmada la esterilización? (Incluye los indicadore de Riesgo específicos relativos al equipo) " },
                { IdItem: "pausa_6", Descripcion: "Han sido dados antibióticos profilácticos en los últimos 60 minutos? " },
                { IdItem: "pausa_7", Descripcion: "Están las imágenes radiográficas exhibidas? " },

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
            // Asegurar que ambas Observaciones también se carguen correctamente
            this.$set(this.form, "pausa_observaciones",
                newForm.Items.find(i => i.IdItem === "pausa_observaciones")?.Respuesta || ""
            );
            this.$set(this.form, "pausa_observaciones_1",
                newForm.Items.find(i => i.IdItem === "pausa_observaciones_1")?.Respuesta || ""
            );
            this.$set(this.form, "pausa_observaciones_2",
                newForm.Items.find(i => i.IdItem === "pausa_observaciones_2")?.Respuesta || ""
            );

            console.log("✅ Formulario actualizado:", this.form);
        },

        emitirItems() {
            const items = this.pausaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1 // Agregar el campo 'Original'
            }));
            // Agregar ambas Observaciones correctamente
            const observaciones = [
                { IdItem: "pausa_observaciones", Descripcion: "Observaciones (Cirujano, anéstesiologo y enfermera confirman verbalmente: Nombre del paciente Zona a ser operada Procedimeinto)", Valor: this.form.pausa_observaciones },
                { IdItem: "pausa_observaciones_1", Descripcion: "Equipos de enfermería revisa: Ha siso confirmada la esterilización? (Incluye los indicadore de Riesgo específicos relativos al equipo)", Valor: this.form.pausa_observaciones_1 },
                { IdItem: "pausa_observaciones_2", Descripcion: "Están las imágenes radiográficas exhibidas? ", Valor: this.form.pausa_observaciones_2 },
            ];

            observaciones.forEach(obs => {
                items.push({
                    IdItem: obs.IdItem,
                    Descripcion: obs.Descripcion,
                    Respuesta: obs.Valor && obs.Valor.trim() !== "" ? obs.Valor : "NO",
                    Original: 1
                });
            });

            console.log("🚀 Items enviados desde Entrada:", items); // Depuración
            this.$emit('updateItems', items);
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
    /* Usa la fuente que prefieras */
    font-size: 14px;
    /* Ajusta el tamaño si es necesario */
    font-weight: 400;
    /* Ajusta el grosor si lo necesitas */
}

.custom-text {
    font-family: 'Roboto', sans-serif !important;
    /* Usa la fuente que prefieras */
    font-size: 14px;
    /* Ajusta el tamaño si es necesario */
    font-weight: 400;
    /* Ajusta el grosor si lo necesitas */
    display: flex;
    align-items: center;

}

.thick-divider {
    border-width: 1px !important;
    /* Ajusta el grosor */
    background-color: black !important;
    /* Color opcional */
}
</style>
