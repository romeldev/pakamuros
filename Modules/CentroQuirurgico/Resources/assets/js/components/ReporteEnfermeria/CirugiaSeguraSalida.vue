<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>

        <v-row v-for="(item, index) in salidaItems" :key="index">
            <v-col cols="6" class="d-flex align-center ">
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
            <template v-if="item.IdItem === 'salida_1'">
                <v-col cols="12" class="d-flex align-center">
                    <v-textarea dense outlined rows="1" v-model="form.salida_observaciones" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('salida_observaciones')"
                        :error-messages="form.errors.get('salida_observaciones')" class="observaciones-rojo">
                        <template v-slot:label>
                            <span>Escribir</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_2'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.salida_observaciones_1" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('salida_observaciones_1')"
                        :error-messages="form.errors.get('salida_observaciones_1')" class="observaciones-rojo">
                        <template v-slot:label>
                            <span>Escribir</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_3'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.salida_observaciones_2" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('salida_observaciones_2')"
                        :error-messages="form.errors.get('salida_observaciones_2')" class="observaciones-rojo">
                        <template v-slot:label>
                            <span>Escribir</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_4'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.salida_observaciones_3" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('salida_observaciones_3')"
                        :error-messages="form.errors.get('salida_observaciones_3')" class="observaciones-rojo">
                        <template v-slot:label>
                            <span>Escribir</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'salida_5'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.salida_observaciones_4" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('salida_observaciones_4')"
                        :error-messages="form.errors.get('salida_observaciones_4')" class="observaciones-rojo">
                        <template v-slot:label>
                            <span>Escribir</span>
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
        salidaItems() {
            return [
                { IdItem: "salida_1", Descripcion: "El nombre del procedimiento registrado" },
                { IdItem: "salida_2", Descripcion: "Que el recuento de instrumentos, gasas y agujas es correcto (o no aplicable)" },
                { IdItem: "salida_3", Descripcion: "La muestra o espécimen es etiquetado (incluye el nombre del paciente)" },
                { IdItem: "salida_4", Descripcion: "Si hay problemas para corregir en algún instrumento" },
                { IdItem: "salida_5", Descripcion: "El cirujano, anestesiólogo y enfermera revisa los temas claves para la recuperación y manejo posterior de estos pacientes" },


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
            this.$set(this.form, "salida_observaciones_1",
                newForm.Items.find(i => i.IdItem === "salida_observaciones_1")?.Respuesta || ""
            );
            this.$set(this.form, "salida_observaciones_2",
                newForm.Items.find(i => i.IdItem === "salida_observaciones_2")?.Respuesta || ""
            );
            this.$set(this.form, "salida_observaciones_3",
                newForm.Items.find(i => i.IdItem === "salida_observaciones_3")?.Respuesta || ""
            );
            this.$set(this.form, "salida_observaciones_4",
                newForm.Items.find(i => i.IdItem === "salida_observaciones_4")?.Respuesta || ""
            );
        },
        emitirItems() {
            const items = this.salidaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1 // Agregar el campo 'Original'
            }));

            // Agregar ambas Observaciones correctamente
            const observaciones = [
                { IdItem: "salida_observaciones", Descripcion: "El nombre del procedimiento registrado)", Valor: this.form.salida_observaciones },
                { IdItem: "salida_observaciones_1", Descripcion: "Que el recuento de instrumentos, gasas y agujas es correcto (o no aplicable)", Valor: this.form.salida_observaciones_1 },
                { IdItem: "salida_observaciones_2", Descripcion: "La muestra o espécimen es etiquetado (incluye el nombre del paciente)", Valor: this.form.salida_observaciones_2 },
                { IdItem: "salida_observaciones_3", Descripcion: "Si hay problemas para corregir en algún instrumento", Valor: this.form.salida_observaciones_3 },
                { IdItem: "salida_observaciones_4", Descripcion: "El cirujano, anestesiólogo y enfermera revisa los temas claves para la recuperación y manejo posterior de estos pacientes", Valor: this.form.salida_observaciones_4 },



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

.observaciones-rojo ::v-deep(.v-input__control) {
    background-color: #ffdddd !important;
    /* Rojo bajo */
}
</style>
