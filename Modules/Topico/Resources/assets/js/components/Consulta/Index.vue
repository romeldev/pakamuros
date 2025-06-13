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
            <span v-if="dataChanged" class="orange--text font-weight-medium">Nuevos cambios en la información...</span>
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
        Motivo: {type: String}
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
        watch: {
        dataChanged: {
            inmediate: true,
            handler(value) {
                this.$store.commit('topico/atencion/SET_CAN_NAV_TOPICO', !value)
            }
        },

        atencion: {
            immediate: true,
            deep: true,
            handler(value) {
                if (value) {
                    this.formData = {
                        Motivo: value?.Motivo || ''
                    }

                    console.warn(this.formData)

                    this.form.fill(JSON.parse(JSON.stringify(this.formData)))
                }
            }
        }
    },
    methods: {

        // Guarda los cambios en la API
        async onSave() {
            try {
                this.saving = true
                this.form.IdAtencion = this.atencion.IdAtencion;
                const { data } = await this.form.put(`/topico/atenciones/${this.atencion.IdAtencion}/consulta`)
                // this.$store.commit('topico/atencion/SET_MOTIVO', data.data)
                this.$store.commit('topico/atencion/SET_MOTIVO', data.data.Motivo);
            
            // 2. Actualizar los datos locales para resetear dataChanged
            this.formData = {
                Motivo: data.data.Motivo || '' // Asume que data.data contiene { Motivo: "valor" }
            };
            
            // 3. Resetear el formulario con los nuevos valores
            this.form.fill(JSON.parse(JSON.stringify(this.formData)));
                this.$toast('success', 'Datos de consulta guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al guardar datos de la consulta')
            } finally {
                this.saving = false
            }
        }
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
