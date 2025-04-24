<template>
    <v-row no-gutters>
        <v-col cols="12">
            <span class="custom-text">Se ha confirmado en el paciente:</span>
        </v-col>
        <v-row v-for="(item, index) in entradaItems" :key="index" no-gutters>
            <v-col :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6" class="d-flex align-center">
                <span class="custom-text  mr-3">{{ item.Descripcion }}</span>
            </v-col>

            <v-col :cols="['entrada_8', 'entrada_9'].includes(item.IdItem) ? 12 : 6">
                <v-radio-group v-model="form[item.IdItem]" row @change="emitirItems" class="custom-radio-group">
                    <v-radio :label="item.IdItem === 'entrada_8'
                        ? 'Sí y equipamiento/ asistencia disponible'
                        : item.IdItem === 'entrada_9'
                            ? 'Sí y tiene una vía EV y reemplazo planificado'
                            : 'Sí'" value="SI">
                    </v-radio>
                    <v-radio label="No" value="NO"></v-radio>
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
                    <v-divider class="my-2 thick-divider"></v-divider>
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
                    <v-divider class="my-2 thick-divider"></v-divider>
                </v-col>
            </template>
            <template v-if="item.IdItem === 'entrada_7'">
                <v-col cols="12" class="mb-4">
                    <v-textarea dense outlined rows="1" v-model="form.entrada_observaciones_3" hide-details="auto"
                        @input="emitirItems" :error="form.errors.has('entrada_observaciones_3')"
                        :error-messages="form.errors.get('entrada_observaciones_3')">
                        <template v-slot:label>
                            <span>Observaciones</span>
                        </template>
                    </v-textarea>
                </v-col>
                <v-col cols="12">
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
        <v-card-actions>
            <v-btn text class="cqx"  @click="onSave()" :loading="saving">
                    Guardar
                </v-btn>
            <!-- <v-spacer /> -->
      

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
            required:true
        },
        idprogramacion:{
            type: Number,
            required:true
        }
    },
    data() {
        return {
            apiResource: '/cqx/guardar-detalle',
            saving: false,

            form: new Form({
                IdProgramacion: null,
            }),

        };
        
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
        },
        ...mapState({
            programacion: state => state.cqx.atencion.programacion
        }),
     
    },
    // mounted() {
    //     console.log("📌 IdProgramacion recibido:", this.form);
        
    // },
    async mounted() {
        if (this.action === 'edit') {
            await this.cargarDetalleLVCS();
        }
    },
    watch: {
    'form.Items': {
        handler(newItems) {
            // Alguna acción si cambian los items
        },
        deep: true
    }
},
    // watch: {
    //     form: {
    //         deep: true,
    //         handler(newForm) {
    //             this.updateLocalForm(newForm);
    //         }
    //     }
    // },
    methods: {

        // async onSave() {
        //     console.log("hola mundo")
        //     this.form.IdProgramacion = this.programacion.IdProgramacion;
        //     this.form.Tipo = 'LVCS';
        //     this.form.TipoDetalle = 'Entrada';
        //     try {
        //         this.saving = true;
        //         console.log("🚀 Payload a enviar:", this.form);
        //         console.log('action',this.action)
        //         console.log('apiResource',this.apiResource)
        //         // const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST');
        //         // const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReporte}`;
        //         const method = 'POST';
        //         const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}`;
        //         console.log('method',method)
        //         console.log('url',url)
        //         const { data } = await this.form.submit(method, url);
        //         this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
        //         this.$toast('success', 'Reporte guardado correctamente');
        //         this.$emit('submited', { action: this.action, item: data.data });
        //         this.close();
        //     } catch (error) {
        //         console.error("❌ Error en onSave:", error);
        //     } finally {
        //         this.saving = false;
        //     }
        // },
        async onSave() {
            this.form.IdProgramacion = this.programacion.IdProgramacion;
            this.form.Tipo = 'LVCS';
            this.form.TipoDetalle = 'Entrada';

            try {
                this.saving = true;
                const method = 'POST';
                const url = `${this.apiResource}`;

                const { data } = await this.form.submit(method, url);

                // ✅ Guardar IdReporte del padre retornado
                const idReporte = data.data.IdReporte;
                if (idReporte) {
                    localStorage.setItem('IdReporteLVCS', idReporte);
                }

                this.$store.commit('cqx/atencion/SET_REPORTE_ENFERMERIA', data.data);
                this.$toast('success', 'Entrada guardada correctamente');
                this.$emit('submited', { action: this.action, item: data.data });
                this.close();
            } catch (error) {
                console.error("❌ Error en onSave:", error);
            } finally {
                this.saving = false;
            }
        },
        async cargarDetalleLVCS() {
            const idReporte = localStorage.getItem('IdReporteLVCS'); // O desde Vuex si lo guardaste ahí
            const tipo = 'Entrada'; // o 'Pausa', 'Salida' según el componente

            try {
                const { data } = await axios.get(`/cqx/reporte-lvcs/${idReporte}/detalle/${tipo}`);

                // Guardar datos en el form
                this.updateLocalForm(data.data.Contenido);
            } catch (error) {
                console.error("❌ No se pudo cargar el detalle LVCS:", error);
                this.$toast('error', 'No se pudo cargar la información para editar.');
            }
        },
        updateLocalForm(contenido) {
            // Asumimos que contenido es el campo `Contenido` del backend
            this.form = {
                ...this.form,
                FechaRegistro: contenido.FechaRegistro || null,
                DiagnosticosPreSop: contenido.DiagnosticosPreSop || [],
                CirugiasPropuestas: contenido.CirugiasPropuestas || [],
                Paciente: contenido.Paciente || [],
                Items: contenido.Items || [],
            };

            // Rellenar ítems individuales (esto puede ser opcional si ya los usas directo)
            this.entradaItems.forEach(item => {
                this.$set(this.form, item.IdItem,
                    contenido.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
                );
            });

            // Observaciones (si están separadas del array Items)
            ["entrada_observaciones", "entrada_observaciones_2", "entrada_observaciones_3", "entrada_observaciones_4"].forEach(obsKey => {
                this.$set(this.form, obsKey,
                    contenido.Items.find(i => i.IdItem === obsKey)?.Respuesta || ""
                );
            });

            console.log("✅ Formulario cargado para editar:", this.form);
        },





        // updateLocalForm(newForm) {
        //     this.entradaItems.forEach(item => {
        //         this.$set(this.form, item.IdItem,
        //             newForm.Items.find(i => i.IdItem === item.IdItem)?.Respuesta || "NO"
        //         );
        //     });
        //     // Asegurar que ambas Observaciones también se carguen correctamente
        //     this.$set(this.form, "entrada_observaciones",
        //         newForm.Items.find(i => i.IdItem === "entrada_observaciones")?.Respuesta || ""
        //     );

        //     this.$set(this.form, "entrada_observaciones_2",
        //         newForm.Items.find(i => i.IdItem === "entrada_observaciones_2")?.Respuesta || ""
        //     );
        //     this.$set(this.form, "entrada_observaciones_3",
        //         newForm.Items.find(i => i.IdItem === "entrada_observaciones_3")?.Respuesta || ""
        //     );
        //     this.$set(this.form, "entrada_observaciones_4",
        //         newForm.Items.find(i => i.IdItem === "entrada_observaciones_4")?.Respuesta || ""
        //     );
        //     console.log("✅ Formulario actualizado:", this.form);
        // },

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
                    Respuesta: obs.Valor && obs.Valor.trim() !== "" ? obs.Valor : "",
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
