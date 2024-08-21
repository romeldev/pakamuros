<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Url -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL"
                        v-model="form.Url"
                        hide-details="auto"
                        :error="form.errors.has('Url')"
                        :error-messages="form.errors.get('Url')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Usuario -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Usuario"
                        v-model="form.Username"
                        hide-details="auto"
                        :error="form.errors.has('Username')"
                        :error-messages="form.errors.get('Username')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- password -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Password"
                        v-model="form.Password"
                        hide-details="auto"
                        :error="form.errors.has('Password')"
                        :error-messages="form.errors.get('Password')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- ip -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="IP"
                        v-model="form.Ip"
                        hide-details="auto"
                        :error="form.errors.has('Ip')"
                        :error-messages="form.errors.get('Ip')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- nivel acceso -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Nivel de Acceso"
                        v-model="form.NivelAcceso"
                        hide-details="auto"
                        :error="form.errors.has('NivelAcceso')"
                        :error-messages="form.errors.get('NivelAcceso')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn small text color="blue" @click="onSave()" :loading="saving">Guardar</v-btn>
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
            title: 'CONSULTA MIGRACIONES',
            saving: false,
            form: new Form({
                Url: null,
                Username: null,
                Password: null,
                Ip: null,
                NivelAcceso: null,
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
                const {data} = await this.form.put('/common/sistema/migraciones')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al guardar los datos')
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>