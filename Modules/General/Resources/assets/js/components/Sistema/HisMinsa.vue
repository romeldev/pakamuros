<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            
            <v-row>

                <v-col cols="12" sm="12">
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
                <v-col cols="12" sm="12">
                    <v-text-field dense outlined
                        label="Consultar periodo de apertura"
                        v-model="form.ConsultarPeriodo"
                        hide-details="auto"
                        :error="form.errors.has('ConsultarPeriodo')"
                        :error-messages="form.errors.get('ConsultarPeriodo')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                
                <!-- password -->
                <v-col cols="12" sm="12">
                    <v-text-field dense outlined
                        label="Actualizar Paquete"
                        v-model="form.ActualizarPaquete"
                        hide-details="auto"
                        :error="form.errors.has('ActualizarPaquete')"
                        :error-messages="form.errors.get('ActualizarPaquete')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- ip -->
                <v-col cols="12" sm="12">
                    <v-text-field dense outlined
                        label="Eliminar Dignóstico"
                        v-model="form.EliminarDx"
                        hide-details="auto"
                        :error="form.errors.has('EliminarDx')"
                        :error-messages="form.errors.get('EliminarDx')"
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
            title: 'SERVICIO INTEGRACIÓN - HISMINSA',
            saving: false,
            form: new Form({
                ListarPeriodos: null,
                ConsultarPeriodo: null,
                ActualizarPaquete: null,
                EliminarDx: null,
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