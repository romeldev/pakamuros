<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-subheader class="font-weight-bold">Servicio Web Pasarela</v-subheader>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL"
                        v-model="form.PasarelaUrl"
                        hide-details="auto"
                        :error="form.errors.has('PasarelaUrl')"
                        :error-messages="form.errors.get('PasarelaUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Usuario"
                        v-model="form.PasarelaUsername"
                        hide-details="auto"
                        :error="form.errors.has('PasarelaUsername')"
                        :error-messages="form.errors.get('PasarelaUsername')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Contraseña"
                        v-model="form.PasarelaPassword"
                        hide-details="auto"
                        :error="form.errors.has('PasarelaPassword')"
                        :error-messages="form.errors.get('PasarelaPassword')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>

            <v-row>
                <v-subheader class="font-weight-bold">Servicio Web Registro de Afiliados</v-subheader>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL"
                        v-model="form.RegafiUrl"
                        hide-details="auto"
                        :error="form.errors.has('RegafiUrl')"
                        :error-messages="form.errors.get('RegafiUrl')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Usuario"
                        v-model="form.RegafiUsername"
                        hide-details="auto"
                        :error="form.errors.has('RegafiUsername')"
                        :error-messages="form.errors.get('RegafiUsername')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Contraseña"
                        v-model="form.RegafiPassword"
                        hide-details="auto"
                        :error="form.errors.has('RegafiPassword')"
                        :error-messages="form.errors.get('RegafiPassword')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>


            <v-row>
                <v-col cols="12" md="6">
                    <v-row>
                        <v-subheader class="font-weight-bold">Log Acreditación</v-subheader>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Host"
                                v-model="form.LogacreMqHost"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqHost')"
                                :error-messages="form.errors.get('LogacreMqHost')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Port"
                                v-model="form.LogacreMqPort"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqPort')"
                                :error-messages="form.errors.get('LogacreMqPort')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Manager"
                                v-model="form.LogacreMqManager"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqManager')"
                                :error-messages="form.errors.get('LogacreMqManager')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Channel"
                                v-model="form.LogacreMqChannel"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqChannel')"
                                :error-messages="form.errors.get('LogacreMqChannel')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Queue In"
                                v-model="form.LogacreMqQueueIn"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqQueueIn')"
                                :error-messages="form.errors.get('LogacreMqQueueIn')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Queue Out"
                                v-model="form.LogacreMqQueueOut"
                                hide-details="auto"
                                :error="form.errors.has('LogacreMqQueueOut')"
                                :error-messages="form.errors.get('LogacreMqQueueOut')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
                <v-col cols="12" md="6">
                    <v-row>
                        <v-subheader class="font-weight-bold">Sincronización de catálogos</v-subheader>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Host"
                                v-model="form.CatalogoMqHost"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqHost')"
                                :error-messages="form.errors.get('CatalogoMqHost')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Port"
                                v-model="form.CatalogoMqPort"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqPort')"
                                :error-messages="form.errors.get('CatalogoMqPort')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Manager"
                                v-model="form.CatalogoMqManager"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqManager')"
                                :error-messages="form.errors.get('CatalogoMqManager')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Channel"
                                v-model="form.CatalogoMqChannel"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqChannel')"
                                :error-messages="form.errors.get('CatalogoMqChannel')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Queue In"
                                v-model="form.CatalogoMqQueueIn"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqQueueIn')"
                                :error-messages="form.errors.get('CatalogoMqQueueIn')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="12">
                            <v-text-field dense outlined
                                label="MQ Queue Out"
                                v-model="form.CatalogoMqQueueOut"
                                hide-details="auto"
                                :error="form.errors.has('CatalogoMqQueueOut')"
                                :error-messages="form.errors.get('CatalogoMqQueueOut')"
                                :readonly="readonly"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>

            
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small color="primary" @click="onSave()" :loading="saving">Guardar</v-btn>
        </v-card-actions>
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
        }
    },
    data() {
        return {
            title: 'SUSALUD',
            saving: false,

            form: new Form({
                // 1. Servicio Web Pasarela:
                PasarelaUrl: null,
                PasarelaUsername: null,
                PasarelaPassword: null,

                // 4. Servicio Web Registro de Afiliados:
                RegafiUrl: null,
                RegafiUsername: null,
                RegafiPassword: null,

                // RegafiMqHost: null,
                // RegafiMqPort: null,
                // RegafiMqManager: null,
                // RegafiMqChannel: null,
                // RegafiMqQueueIn: null,
                // RegafiMqQueueOut: null,

                // 3. Log Acreditación (modelo siteds)  -- IPRESS
                LogacreMqHost: null,
                LogacreMqPort: null,
                LogacreMqManager: null,
                LogacreMqChannel: null,
                LogacreMqQueueIn: null,
                LogacreMqQueueOut: null,

                // 2. Sincronización de catálogos: -- IPRESS
                CatalogoMqHost: null,
                CatalogoMqPort: null,
                CatalogoMqManager: null,
                CatalogoMqChannel: null,
                CatalogoMqQueueIn: null,
                CatalogoMqQueueOut: null,
            })
        }
    },

    watch: {
        dataForm: {
            deep: true,
            immediate: true,
            handler: function (val) {
                if(Object.keys(val).length > 0){
                    this.form.fill(val)
                }
            },
        }
    },

    methods: {
        async onSave() {
            try {
                this.saving = true
                const {data} = await this.form.put('/common/sistema/susalud')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        },
    }
}
</script>

<style>

</style>