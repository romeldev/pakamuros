<template>
    <v-card outlined>
        <v-card-subtitle class="py-2 d-flex">
            <b>{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <!-- Codigo -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Código"
                        v-model="form.Codigo"
                        hide-details="auto"
                        :error="form.errors.has('Codigo')"
                        :error-messages="form.errors.get('Codigo')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Categoria -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Categoría"
                        v-model="form.Categoria"
                        hide-details="auto"
                        :error="form.errors.has('Categoria')"
                        :error-messages="form.errors.get('Categoria')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Nombre -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Nombre"
                        v-model="form.Nombre"
                        hide-details="auto"
                        :error="form.errors.has('Nombre')"
                        :error-messages="form.errors.get('Nombre')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Direccion -->
                <v-col cols="12">
                    <v-text-field dense outlined
                        label="Dirección"
                        v-model="form.Direccion"
                        hide-details="auto"
                        :error="form.errors.has('Direccion')"
                        :error-messages="form.errors.get('Direccion')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Ruc -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="RUC"
                        v-model="form.Ruc"
                        hide-details="auto"
                        :error="form.errors.has('Ruc')"
                        :error-messages="form.errors.get('Ruc')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>
                <!-- Telefono -->
                <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        label="Teléfono"
                        v-model="form.Telefono"
                        hide-details="auto"
                        :error="form.errors.has('Telefono')"
                        :error-messages="form.errors.get('Telefono')"
                        :readonly="readonly"
                    ></v-text-field>
                </v-col>

                <!-- NombreAnio -->
                <v-col cols="12">
                    <v-textarea dense outlined
                        rows="1"
                        label="Nombre del año"
                        v-model="form.NombreAnio"
                        hide-details="auto"
                        :error="form.errors.has('NombreAnio')"
                        :error-messages="form.errors.get('NombreAnio')"
                        :readonly="readonly"
                    ></v-textarea>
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
            title: 'INFORMACIÓN GENERAL',
            saving: false,
            form: new Form({
                Nombre: null,
                Direccion: null,
                Telefono: null,
                Codigo: null,
                Categoria: null,
                Ruc: null,
                NombreAnio: null,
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
                const {data} = await this.form.put('/common/sistema/general')
                this.$emit('update', data.data)
                this.$toast('success', 'Datos generales guardados!')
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
