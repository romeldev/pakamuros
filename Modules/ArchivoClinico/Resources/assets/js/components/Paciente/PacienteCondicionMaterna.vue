<template>
    <div>
        <v-btn x-small icon @click="open()">
            <v-icon color="info" :size="iconSize" :class="{ 'heartbeat-chip': shouldPulse }">mdi-mother-nurse</v-icon>
        </v-btn>
        <v-dialog
            v-model="dialog"
            scrollable
            width="500"
            persistent
            :loading="loadingMeta"
            :fullscreen="$vuetify.breakpoint.xsOnly"
        >
            <v-card outlined>
                <v-card-title>
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}&nbsp;
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <v-col cols="12" sm="12" md="12" class="d-flex align-center justify-center">
                            <v-chip rounded color="cyan" dense small class="">{{ Name }}</v-chip>
                        </v-col>
                        <v-col cols="12" sm="12" md="12" class="mt-0 d-flex align-center justify-center">
                            <v-radio-group dense hide-details class="mt-0"
                                v-model="condicionMaternaModel" row :readonly="readonly"
                                :error="form.errors.has('IdCondicionMaterna')"
                                :error-messages="form.errors.get('IdCondicionMaterna')"
                            >
                                <v-radio class="custom-checkbox" label="No Gestante" hide-details dense :value="0"></v-radio>
                                <v-radio class="custom-checkbox" label="Gestante" hide-details dense :value="1"></v-radio>
                                <v-radio class="custom-checkbox" label="Puérpera" hide-details dense :value="2"></v-radio>
                            </v-radio-group>
                        </v-col>
                    </v-row>
                </v-card-text>

                <v-card-actions>
                    <v-spacer></v-spacer> 
                    <!-- {{ this.IdPaciente }} -->
                    <v-btn color="success" @click="onSubmit()" :loading="saving">
                        Actualizar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>

export default {
    props: {
        readonly: { type: Boolean },
        IdCondicionMaterna: { type: Number },
        IdPaciente: { type: Number },
        Name: { type: String },
        iconSize: {
            type: [String, Number],
            default: 24 // Tamaño por defecto
        },
        required: {
            type: Boolean,
            default: false
        },
    },
    
    data() {
        return {
            icon: 'mdi-mother-nurse',
            title: 'CONDICIÓN MATERNA',
            apiResource: '/emergencia/pacientes',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdPaciente: null,
                IdCondicionMaterna: null
            }),


            loadingMeta: false,
            // loadedMeta: false,
        }
    },

    computed: {
        condicionMaternaModel: {
            get() {
                return this.IdCondicionMaterna;
            },
            set(value) {
                this.$emit('update:IdCondicionMaterna', value);
            }
        },
        shouldPulse() {
            return this.required && this.IdCondicionMaterna === null;
        }
    },

    methods: {

        async open() {
            this.dialog = true
        },

        close() {
            this.dialog = false
        },
        async onSubmit() {
            try {
                this.saving = true;
                this.form.IdPaciente = this.IdPaciente;
                this.form.IdCondicionMaterna = this.condicionMaternaModel;
                this.form.errors.clear();
                // Validar que tenemos un paciente
                if (!this.form.IdPaciente) {
                    throw new Error("No se ha especificado un paciente");
                }

                console.log("Enviando:", this.form.data());
                
                const { data } = await this.form.submit( "put", `${this.apiResource}/${this.form.IdPaciente}/updateMaterna`
                );

                this.$toast('success','¡Condición materna actualizada!');
                
                // Emitir el evento al componente padre con los nuevos datos
                this.$emit('input', this.form.IdCondicionMaterna); // Para v-model
                this.$emit('updated', data);
                
                this.close();
                this.form.reset();
            } catch (error) {
                this.$toast('error', "Debes seleccionar una Condición materna" );
            } finally {
                this.saving = false;
            }
        },
    }
}
</script>
<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
    .heartbeat-chip {
        animation: heartbeat 1.4s infinite;
        border-radius: 50%;
    }

    @keyframes heartbeat {
        0% { transform: scale(1); }
        25% { transform: scale(1.5); }
        50% { transform: scale(1); }
        75% { transform: scale(1.5); }
        100% { transform: scale(1); }
    }

    .heartbeat-chip .v-icon {
        color: #ff5252 !important; /* Rojo para indicar alerta */
    }
</style>
