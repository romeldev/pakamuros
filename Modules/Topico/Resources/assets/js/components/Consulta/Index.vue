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
                    <!-- {{ this.atencion.IdAtencion }} -->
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
        // IdAtencion: {type: Number}
    },

    data() {
        return {
            icon: 'mdi-file-account-outline',
            title: 'MOTIVO DE CONSULTA',
            saving: false,
            form: new Form({
                IdMotivo: null,
                Motivo: null,
                IdAtencion: null,
            }),

            formData: null,
        }
    },

    computed: {
        dataChanged() {
            return JSON.stringify(this.form.data()) !== JSON.stringify(this.formData)
        }
    },
    created() {
        // Inicializa formData cuando se crea el componente
        this.formData = JSON.stringify(this.form.data());
    },
    watch: {
        // Carga los datos cuando cambia la atención
        atencion: {
        immediate: true,
        deep: true,
        handler(newVal) {
            if (newVal?.IdAtencion) {
                this.form.IdAtencion = newVal.IdAtencion;
                this.loadMotivo();
            }
        },
    },
    },
    methods: {
        async loadMotivo() {
            try {
                const response = await axios.get(`/topico/atenciones/${this.atencion.IdAtencion}/consulta`);
                
                // Asegúrate de acceder a la estructura correcta de la respuesta
                const responseData = response.data.data || response.data;
                
                console.log("Datos recibidos:", responseData); // Para depuración
                
                // Asigna los valores al formulario
                this.form.IdMotivo = responseData.IdMotivo;
                this.form.IdAtencion = responseData.IdAtencion; // Usar directamente IdAtencion de la respuesta
                this.form.Motivo = responseData.Motivo;
                
                // Guarda el estado inicial para comparar cambios
                this.formData = JSON.stringify(this.form.data());
                
            } catch (error) {
                console.error("Error al cargar el motivo:", error);
                // Inicializa con valores vacíos si hay error
                this.form.reset();
                this.formData = JSON.stringify(this.form.data());
            }
        },


        // Guarda los cambios en la API
        async onSave() {
            try {
                this.saving = true;
                this.form.IdAtencion = this.atencion.IdAtencion;
                console.log("Enviando:", this.form.data());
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
