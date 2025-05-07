<template>
    <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-textarea dense outlined rows="3"
                        label="Motivo" auto-grow
                        v-model="form.Motivo"
                        hide-details="auto"
                        :error="form.errors.has('Motivo')"
                        :error-messages="form.errors.get('Motivo')"
                        :readonly="readonly"
                    ></v-textarea>
                </v-col>
            </v-row>
        </v-card-text>
        <v-divider class="ma-0"></v-divider>
        <v-card-actions>
            <span v-if="form.Motivo != null" class="orange--text font-weight-medium">Nuevos cambios en la información...</span>
            <v-spacer></v-spacer> 
            <v-btn class="primary" @click="onSave()" :loading="saving" :disabled="readonly"
                :class="{ 'heartbeat-chip': dataChanged }">Guardar</v-btn>
        </v-card-actions>
    </v-card>
</template>

<script>
import axios from 'axios';
export default {
    props: {
        readonly: { type: Boolean },
        atencion: { type: Object },
        IdAtencion: {type: Number}
    },

    data() {
        return {
            icon: 'mdi-file-account-outline',
            title: 'MOTIVO DE CONSULTA',
            saving: false,
            form: new Form({
                IdMotivo: null,
                Motivo: null,
                IdAtencion: this.atencion.IdAtencion,
            }),

            formData: null,
        }
    },

    computed: {
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        }
    },
    watch: {
        // Carga los datos cuando cambia la atención
        atencion: {
            immediate: true,
            handler(newVal) {
                if (newVal?.IdAtencion) {
                    this.loadMotivo();
                }
            },
        },
    },
    methods: {
        async loadMotivo() {
            try {
                const response = await axios.get(`/topico/atenciones/${this.atencion.IdAtencion}/consulta`);
                // console.log("Respuesta completa:", response);

                const data = response.data.data; // <-- puede ser .data.data si usas Laravel Resource

                // Verifica bien aquí
                console.log("Data real:", data);

                this.form.IdMotivo = data.IdMotivo;
                this.form.IdAtencion = data.atencion.IdAtencion;
                this.form.Motivo = data.Motivo;

                console.log("Motivo cargado:", this.form.Motivo);
            } catch (error) {
                console.log("Error al cargar el motivo");
            }
        },


        // Guarda los cambios en la API
        async onSave() {
            try {
                this.saving = true;
                const { data } = await this.form.submit(
                    "patch",
                    `/topico/atenciones/${this.atencion.IdAtencion}/consulta`
                );

                this.$toast('success', "¡Motivo actualizado!");
                this.$emit("saved", data);
                
                // Opción 1: Recargar desde el servidor (recomendado)
                await this.loadMotivo();
                
                // Opción 2: Actualizar localmente si el backend devuelve los datos completos
                // this.form.fill(data); 
                // this.formData = JSON.stringify(this.form.data());
                
            } catch (error) {
                this.$toast('error',
                    error.response?.data?.message || "Error al guardar el motivo"
                );
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>

<style scoped>
.col-border-top {
    border-top: 1px solid #e0e0e0;
}

.col-border-left {
    border-left: 1px solid #e0e0e0;
}



@keyframes heartbeat {
    0% {
        transform: scale(1);
        /* background-color: red; */
    }

    50% {
        transform: scale(1.2);
        /* background-color: yellow; */
    }

    100% {
        transform: scale(1);
        /* background-color: blue; */
    }
}

.heartbeat-chip {
    animation: heartbeat 1s infinite;
}
</style>
