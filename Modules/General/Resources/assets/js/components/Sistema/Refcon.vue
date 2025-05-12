<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- UrlInterop -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL - Interoperabilidad"
                        v-model="form.UrlInterop"
                        hide-details="auto"
                        :error="form.errors.has('UrlInterop')"
                        :error-messages="form.errors.get('UrlInterop')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- UrlIntegra -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="URL - Integración"
                        v-model="form.UrlIntegra"
                        hide-details="auto"
                        :error="form.errors.has('UrlIntegra')"
                        :error-messages="form.errors.get('UrlIntegra')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Username -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="Username"
                        v-model="form.Username"
                        hide-details="auto"
                        :error="form.errors.has('Username')"
                        :error-messages="form.errors.get('Username')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- IpClient -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="IP Cliente"
                        v-model="form.IpClient"
                        hide-details="auto"
                        :error="form.errors.has('IpClient')"
                        :error-messages="form.errors.get('IpClient')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- password -->
                <v-col cols="12" sm="4">
                    <v-text-field dense outlined
                        label="Password"
                        v-model="form.Password"
                        hide-details="auto"
                        :error="form.errors.has('Password')"
                        :error-messages="form.errors.get('Password')"
                        :readonly="readonly"
                    ></v-text-field>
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
            title: 'REFCON',
            saving: false,
            form: new Form({
                IpClient: null,
                Username: null,
                UrlInterop: null,
                UrlIntegra: null,
                Password: null,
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
                const {data} = await this.form.put('/common/sistema/refcon')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos REFCON guardados!')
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
