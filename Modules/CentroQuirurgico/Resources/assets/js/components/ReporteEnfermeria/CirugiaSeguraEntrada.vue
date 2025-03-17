<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span>Se ha confirmado en el paciente:</span>
        </v-col>


        <!--    <v-row v-for="(item, index) in entradaItems" :key="index">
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

        <v-col cols="12">
            <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones" hide-details="auto"
                @input="emitirItems" :error="form.errors.has('entrada_observaciones')"
                :error-messages="form.errors.get('entrada_observaciones')">
                <template v-slot:label>
                    <span>Observaciones</span>
                </template>
</v-textarea>
</v-col> -->
        <v-row v-for="(item, index) in entradaItems" :key="index">
            <v-col cols="6">
                <span>{{ item.Descripcion }}</span>
            </v-col>
            <v-col cols="6">
                <v-radio-group v-model="form[item.IdItem]" row @change="emitirItems">
                    <!-- Cambiar el label del radio "Sí" para los items 8 y 9   Sí y equipamiento/ asistencia disponible-->
                    <v-radio :label="item.IdItem === 'entrada_8'
                        ? 'Sí y equipamiento/ asistencia disponible'
                        : item.IdItem === 'entrada_9'
                            ? 'Sí y tiene una vía EV y reemplazo planificado'
                            : 'Sí'" value="SI">
                    </v-radio>
                    <v-radio label="No" value="NO"></v-radio>
                    <!-- Ocultar "No Aplica" para entrada_7, entrada_8 y entrada_9 -->
                    <v-radio v-if="!['entrada_7', 'entrada_8', 'entrada_9'].includes(item.IdItem)" label="No Aplica"
                        value="NO_APLICA"></v-radio>
                </v-radio-group>
            </v-col>

            <!-- Mostrar observaciones justo después de "Consentimiento informado" -->

            <template v-if="item.IdItem === 'entrada_3'">

                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('entrada_observaciones')"
                        :error-messages="form.errors.get('entrada_observaciones')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-divider></v-divider>
                </v-col>
            </template>
            <!-- Mostrar observaciones después de "Oximetro colocado en el paciente y funcionando" -->
            <template v-if="item.IdItem === 'entrada_6'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones_2" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('entrada_observaciones_2')"
                        :error-messages="form.errors.get('entrada_observaciones_2')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
                <v-col cols="12">
                    <v-divider></v-divider>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'entrada_7'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones_3" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('entrada_observaciones_3')"
                        :error-messages="form.errors.get('entrada_observaciones_3')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'entrada_9'">
                <v-col cols="12">
                    <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones_4" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('entrada_observaciones_4')"
                        :error-messages="form.errors.get('entrada_observaciones_4')">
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
        entradaItems() {
            return [
                { IdItem: "entrada_1", Descripcion: "Nombre" },
                { IdItem: "entrada_2", Descripcion: "Procedimiento a realizar" },
                { IdItem: "entrada_3", Descripcion: "Consentimiento informado" },
                { IdItem: "entrada_4", Descripcion: "Se ha marcado la zona a ser operada" },
                { IdItem: "entrada_5", Descripcion: "Se ha completado la revisón de seguridad de la anestesia " },
                { IdItem: "entrada_6", Descripcion: "Oximetro colocado en el paciente y funcionando " },
                { IdItem: "entrada_7", Descripcion: "Si sabe si el paciente tiene: Alérgias conocida? " },
                { IdItem: "entrada_8", Descripcion: "Dificultad en la vía respiratoria riesgo de aspiración?" },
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
        // updateLocalForm(newForm) {
        //     this.entradaItems.forEach(item => {
        //         this.$set(this.form, item.IdItem,
        //             newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
        //         );
        //     });

        //     // Asegurar que Observaciones también se cargue
        //     this.$set(this.form, "entrada_observaciones",
        //         newForm.Items.find(i => i.IdItem === "entrada_observaciones")?.Respuesta || ""
        //     );
            
        // },


        // emitirItems() {
        //     const items = this.entradaItems.map(item => ({
        //         IdItem: item.IdItem,
        //         Descripcion: item.Descripcion,
        //         // Respuesta: this.form[item.IdItem] || "",
        //         Respuesta: this.form[item.IdItem] || "NO",
        //         Original: 1 // Agregar el campo 'Original'
        //     }));

        //     // Agregar Observaciones
        //     items.push({
        //         IdItem: "entrada_observaciones",
        //         Descripcion: "Observaciones",
        //         Respuesta: this.form.entrada_observaciones && this.form.entrada_observaciones.trim() !== ""
        //             ? this.form.entrada_observaciones
        //             // : "",
        //             : "NO",
        //         Original: 1
        //     });

        //     console.log("🚀 Items enviados desde Entrada:", items); // Depuración
        //     this.$emit('updateItems', items);
        // }
        updateLocalForm(newForm) {
            this.entradaItems.forEach(item => {
                this.$set(this.form, item.IdItem,
                    newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
                );
            });

            // Asegurar que ambas Observaciones también se carguen correctamente
            this.$set(this.form, "entrada_observaciones",
                newForm.Items.find(i => i.IdItem === "entrada_observaciones")?.Respuesta || ""
            );

            this.$set(this.form, "entrada_observaciones_2",
                newForm.Items.find(i => i.IdItem === "entrada_observaciones_2")?.Respuesta || ""
            );
            this.$set(this.form, "entrada_observaciones_3",
                newForm.Items.find(i => i.IdItem === "entrada_observaciones_3")?.Respuesta || ""
            );
            this.$set(this.form, "entrada_observaciones_4",
                newForm.Items.find(i => i.IdItem === "entrada_observaciones_4")?.Respuesta || ""
            );


            console.log("✅ Formulario actualizado:", this.form);
        },

        emitirItems() {
            const items = this.entradaItems.map(item => ({
                IdItem: item.IdItem,
                Descripcion: item.Descripcion,
                Respuesta: this.form[item.IdItem] || "NO",
                Original: 1 // Agregar el campo 'Original'
            }));

            // Agregar ambas Observaciones correctamente
            const observaciones = [
                { IdItem: "entrada_observaciones", Descripcion: "Observaciones (Consentimiento informado)", Valor: this.form.entrada_observaciones },
                { IdItem: "entrada_observaciones_2", Descripcion: "Observaciones (Oximetro colocado en el paciente)", Valor: this.form.entrada_observaciones_2 },
                { IdItem: "entrada_observaciones_3", Descripcion: "Observaciones (Oximetro colocado en el paciente)", Valor: this.form.entrada_observaciones_3 },
                { IdItem: "entrada_observaciones_4", Descripcion: "Observaciones (Oximetro colocado en el paciente)", Valor: this.form.entrada_observaciones_4 }
                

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
