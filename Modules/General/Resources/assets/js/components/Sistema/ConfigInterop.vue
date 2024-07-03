<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <!-- ESTABLECIMIENTO - TOKEN -->
            <v-card class="mt-0" tile flat>
                <v-card-subtitle class="d-flex py-2">
                    ESTABLECIMIENTO - TOKEN
                    <v-spacer></v-spacer>
                    <v-btn small icon color="primary"
                        title="Guardar token"
                        @click="onSaveTokenEstab()"
                        :loading="savingTokenEstab"
                    >
                        <v-icon>mdi-content-save</v-icon>
                    </v-btn>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <!-- estab_token -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                placeholder="Token"
                                v-model="form.estab_token"
                                hide-details="auto"
                                :error="form.errors.has('estab_token')"
                                :error-messages="form.errors.get('estab_token')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
            <v-divider class="my-0"></v-divider>

            <!-- PKCENTER - CLIENTE (OAUTH) -->
            <v-card class="mt-3" tile flat>
                <v-card-subtitle class="d-flex py-2">
                    PKCENTER - CLIENTE (OAUTH)
                    <v-spacer></v-spacer>
                    <v-btn small icon color="primary"
                        title="Guardar credenciales"
                        @click="onSaveConfigPkc()"
                        :loading="savingPkc"
                    >
                        <v-icon>mdi-content-save</v-icon>
                    </v-btn>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <!-- pkc_host -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Host"
                                v-model="form.pkc_host"
                                hide-details="auto"
                                :error="form.errors.has('pkc_host')"
                                :error-messages="form.errors.get('pkc_host')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- pkc_client_id -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Client ID"
                                v-model="form.pkc_client_id"
                                hide-details="auto"
                                :error="form.errors.has('pkc_client_id')"
                                :error-messages="form.errors.get('pkc_client_id')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <!-- pkc_client_secret -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="Client Secret"
                                v-model="form.pkc_client_secret"
                                hide-details="auto"
                                :error="form.errors.has('pkc_client_secret')"
                                :error-messages="form.errors.get('pkc_client_secret')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
            <v-divider class="my-0"></v-divider>

            <!-- PKCENTER - TOKEN -->
            <v-card class="mt-3" tile flat>
                <v-card-subtitle class="d-flex py-2">
                    PKCENTER - TOKEN
                    <v-spacer></v-spacer>
                    <div v-if="form.pkc_has_config">
                        <v-btn small icon title="Copiar token" class="mr-3">
                            <v-icon>mdi-content-copy</v-icon>
                        </v-btn>
                        <v-btn
                            small icon color="primary"
                            :title="form.pkc_token_value? 'Regenerar token': 'Generar token'"
                            @click="onGenerateToken"
                            :loading="generatingToken"
                        >
                            <v-icon>{{  form.pkc_token_value? 'mdi-reload': 'mdi-auto-fix' }}</v-icon>
                        </v-btn>
                    </div>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <!-- pkc_token_value -->
                        <v-col cols="12">
                            <v-text-field dense outlined
                                placeholder="Token"
                                v-model="form.pkc_token_value"
                                hide-details="auto"
                                :error="form.errors.has('pkc_token_value')"
                                :error-messages="form.errors.get('pkc_token_value')"
                                readonly
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-card-text>
    </v-card>
</template>

<script>

export default {
    props: {
        dataForm: {
            type: Object,
            default: () => ({})
        },

        readonly: {
            type: Boolean,
            default: false
        },
    },

    data() {
        return {
            icon: 'mdi-lan-connect',
            title: 'INTEROPERABILIDAD',
            form: new Form({
                id: null,
                estab_token: null,
                pkc_host: null,
                pkc_client_id: null,
                pkc_client_secret: null,
                pkc_token_requested_at: null,
                pkc_token_value: null,
                pkc_token_expires_in: null,
                pkc_has_config: false,
            }),

            saving: false,

            savingPkc: false,
            generatingToken: false,
            savingTokenEstab: false,
        }
    },

    watch: {
        dataForm: {
            deep: true,
            immediate: true,
            handler: function (val) {
                console.log('watch', val)
                if(Object.keys(val).length > 0){
                    this.form.fill(val)
                }
            },
        }
    },

    methods: {
        async onSaveTokenEstab() {
            try {
                this.savingTokenEstab = true;
                const { data } = await this.form.put(`/interop/config/token-estab`);
                this.$emit('input', data.data);
                this.$toast('success', 'Token de establecimiento guardado!')
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al guardar el token de establecimiento');
            } finally {
                this.savingTokenEstab = false;
            }
        },

        async onSaveConfigPkc() {
            try {
                this.savingPkc = true;
                const { data } = await this.form.put(`/interop/config/pkc`);
                this.$emit('input', data.data);
                this.$toast('success', 'Configuración PKCENTER guardada!')
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al guardar la configuración');
            } finally {
                this.savingPkc = false;
            }
        },

        async onSave() {
            try {
                this.saving = true;

                if(this.form.id) {
                    const { data } = await this.form.put(`/interop/config/${this.form.id}`);
                    this.$emit('input', data.data);
                    this.$toast('success', 'Configuración actualizada correctamente!')
                }else {
                    const { data } = await this.form.post(`/interop/config`);
                    this.$emit('input', data.data);
                    this.$toast('success', 'Configuración guardada correctamente!')
                }
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al guardar la configuración (PKCENTER)');
            } finally {
                this.saving = false;
            }
        },

        async onGenerateToken(){
            try {
                this.generatingToken = true;
                const { data } = await axios.put(`/interop/config/generate-token`);
                this.$emit('input', data.data);
                this.$toast('success', 'Token de autenticación generado!')
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al cargar al generar el token de autenticacion (PKCENTER)');
            } finally {
                this.generatingToken = false;
            }
        },
    },
}
</script>

<style scoped>
.card-scrollable {
    border: 1px solid #e0e0e0;
    padding: 8px;
    background: #252A37;
    color: #BEC5D4;
    border-radius: 10px;
    overflow-x: auto; /* Permite el desplazamiento horizontal */
    white-space: nowrap; /* Evita que el texto se divida en varias líneas */
}

.card-scrollable pre {
    color: #BEC5D4;
}
</style>