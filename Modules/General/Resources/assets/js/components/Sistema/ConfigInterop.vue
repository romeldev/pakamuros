<template>
    <v-card outlined>
        <v-card-subtitle class="py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">
            <v-row class="pa-4">
                <v-col class="py-0">
                    <b>PKCENTER</b>
                </v-col>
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

                <!-- pkc_token_value -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Token"
                        v-model="form.pkc_token_value"
                        hide-details="auto"
                        :error="form.errors.has('pkc_token_value')"
                        :error-messages="form.errors.get('pkc_token_value')"
                        readonly
                    >
                        <template #append>
                                <v-icon @click="onCopy('copy')" v-if="!!form.pkc_token_value" title="Copiar">mdi-content-copy</v-icon>
                                <v-icon :loading="generatingToken" @click="onGenerateToken()" v-if="!!form.pkc_token_value" title="Regenerar">mdi-reload</v-icon>
                                <v-icon :loading="generatingToken" @click="onGenerateToken()" v-if="!form.pkc_token_value" title="Generar">mdi-auto-fix</v-icon>
                        </template>
                    </v-text-field>
                </v-col>

                <v-col cols="12" class="d-flex">
                    <v-spacer></v-spacer>
                    <v-btn text color="primary" @click="onSaveConfigPkc()" :loading="savingPkc">Guardar</v-btn>
                </v-col>
            </v-row>


            <v-divider class="mt-0"></v-divider>
            <v-col class="py-0">
                <b>HOSPITAL</b>
            </v-col>
            <!-- active -->
            <v-col cols="12">
                <v-switch dense outlined inset
                    class="mt-0"
                    v-model="form.active"
                    label="Habilitado"
                    hide-details="auto"
                    :error="form.errors.has('active')"
                    :error-messages="form.errors.get('active')"
                ></v-switch>
            </v-col>

            <!-- oauth_client_id -->
            <v-col cols="12" v-if="form.id">
                <v-btn block v-if="!form.oauth_client_id"
                    @click="onShowClientCredential()"
                    :loading="loadingClientCredential"
                    text color="grey"
                >
                    <v-icon left>mdi-lock</v-icon>
                    GENERAR MI CREDENCIA DE CLIENTE
                </v-btn>
                <v-btn block v-else
                    @click="onShowClientCredential()"
                    :loading="loadingClientCredential"
                    text color="warning"
                >
                    <v-icon left>mdi-lock</v-icon>
                    VER MI CREDENCIAL DE CLIENTE
                </v-btn>
            </v-col>



            
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn text color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>

        <v-dialog v-model="credential.show" width="600">
            <v-card outlined>
                <v-card-title>
                    <v-icon left>{{credential.icon}}</v-icon>
                    <b>{{ credential.title }}</b>
                    <v-spacer></v-spacer>
                    <v-btn icon @click="credential.show=false">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text>
                    <div class="card-scrollable">
                        <pre class="mb-0">{{ credential.data }}</pre>
                    </div>
                </v-card-text>
            </v-card>
        </v-dialog>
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
            // icon: 'mdi-server-network',
            icon: 'mdi-lan-connect',
            title: 'INTEROPERABILIDAD',
            form: new Form({
                id: null,
                pkc_host: null,
                pkc_client_id: null,
                pkc_client_secret: null,
                pkc_token_requested_at: null,
                pkc_token_value: null,
                pkc_token_expires_in: null,

                active: false,
                oauth_client_id: null,
            }),

            saving: false,

            loadingClientCredential: false,
            savingClientCredential: false,

            credential: {
                icon: 'mdi-lock',
                title: 'CREDENCIAL DE CLIENTE',
                show: false,
                data: null
            },


            savingPkc: false,
            generatingToken: false,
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
                this.$toast('error', 'Ocurrió un error al guardar la configuración');
            } finally {
                this.saving = false;
            }
        },

        async onShowClientCredential() {
            try {
                this.loadingClientCredential = true;
                const { data } = await axios.get(`/interop/config/${this.form.id}/client-credential`);
                this.credential.data = data.data;
                this.credential.show = true;
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al cargar la credencial de cliente');
            } finally {
                this.loadingClientCredential = false;
            }
        },

        async onToken(action){
            console.log('onToken', action)
        },

        async onGenerateToken(){
            try {
                this.generatingToken = true;
                const { data } = await axios.put(`/interop/config/generate-token`);
            } catch (error) {
                this.$toast('error', 'Ocurrió un error al cargar al generar el token');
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