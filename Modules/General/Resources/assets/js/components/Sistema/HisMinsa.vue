<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>

            <v-row>

                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Listar Periodos de apertura"
                        v-model="form.ListarPeriodos"
                        hide-details="auto"
                        :error="form.errors.has('ListarPeriodos')"
                        :error-messages="form.errors.get('ListarPeriodos')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Url -->
                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Consultar periodo de apertura"
                        v-model="form.ConsultarPeriodo"
                        hide-details="auto"
                        :error="form.errors.has('ConsultarPeriodo')"
                        :error-messages="form.errors.get('ConsultarPeriodo')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Registrar Atención"
                        v-model="form.RegistrarAtencion"
                        hide-details="auto"
                        :error="form.errors.has('RegistrarAtencion')"
                        :error-messages="form.errors.get('RegistrarAtencion')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Eliminar Atención"
                        v-model="form.EliminarAtencion"
                        hide-details="auto"
                        :error="form.errors.has('EliminarAtencion')"
                        :error-messages="form.errors.get('EliminarAtencion')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Username"
                        v-model="form.Username"
                        hide-details="auto"
                        :error="form.errors.has('Username')"
                        :error-messages="form.errors.get('Username')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        label="Ip Client"
                        v-model="form.IpClient"
                        hide-details="auto"
                        :error="form.errors.has('IpClient')"
                        :error-messages="form.errors.get('IpClient')"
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
            title: 'HIS MINSA',
            saving: false,
            form: new Form({
                ListarPeriodos: null,
                ConsultarPeriodo: null,
                RegistrarAtencion: null,
                EliminarAtencion: null,
                Username: null,
                IpClient: null,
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
                const {data} = await this.form.put('/common/sistema/HISMINSA')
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
